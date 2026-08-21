<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class CollectionService extends Model
{
    protected string $table = 'collection_items';

    /**
     * Complete a pickup: save weights, credit recyclables instantly, accrue non-recyclables.
     */
    public function completePickup(int $pickupId, array $weights, ?string $proofUrl = null): array
    {
        $pdo = Database::pdo();
        $pickupModel = new PickupRequest();
        $rateModel = new RateCard();
        $walletModel = new Wallet();
        $categoryModel = new WasteCategory();

        $pickup = $pickupModel->detail($pickupId);
        if (!$pickup || !in_array($pickup['status'], ['ASSIGNED', 'EN_ROUTE'], true)) {
            throw new \RuntimeException('Pickup is not ready for completion.');
        }

        $categories = [];
        foreach ($categoryModel->active() as $cat) {
            $categories[(int)$cat['id']] = $cat;
        }

        $pdo->beginTransaction();
        try {
            $totalCredit = 0.0;
            $totalNonRecyclable = 0.0;

            foreach ($weights as $categoryId => $weight) {
                $categoryId = (int)$categoryId;
                $weight = (float)$weight;
                if ($weight <= 0 || !isset($categories[$categoryId])) {
                    continue;
                }

                $cat = $categories[$categoryId];
                $rate = $rateModel->currentRate($categoryId, $pickup['zone_id'] ? (int)$pickup['zone_id'] : null);
                if ($rate === null) {
                    throw new \RuntimeException('No active rate for category: ' . $cat['name']);
                }

                $amount = round($weight * $rate, 2);
                $isRecyclable = (int)$cat['is_recyclable'] === 1;

                $pdo->prepare(
                    'INSERT INTO collection_items
                     (pickup_request_id, waste_category_id, weight_kg, rate_per_unit_used, amount, is_recyclable)
                     VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([$pickupId, $categoryId, $weight, $rate, $amount, $isRecyclable ? 1 : 0]);

                if ($isRecyclable) {
                    $totalCredit += $amount;
                } else {
                    $totalNonRecyclable += $amount;
                }
            }

            if ($proofUrl) {
                $pdo->prepare('UPDATE pickup_requests SET proof_photo_url = ? WHERE id = ?')
                    ->execute([$proofUrl, $pickupId]);
            }

            $pdo->prepare("UPDATE pickup_requests SET status = 'COLLECTED', collected_at = NOW() WHERE id = ?")
                ->execute([$pickupId]);

            if ($totalCredit > 0) {
                $wallet = $walletModel->forUser((int)$pickup['customer_id']);
                if (!$wallet) {
                    $pdo->prepare('INSERT INTO wallets (user_id, balance) VALUES (?, 0)')
                        ->execute([(int)$pickup['customer_id']]);
                    $wallet = $walletModel->forUser((int)$pickup['customer_id']);
                }

                // Nested wallet post uses its own transaction — commit outer first then post
                // To keep atomicity, do ledger write here directly.
                $stmt = $pdo->prepare('SELECT * FROM wallets WHERE id = ? FOR UPDATE');
                $stmt->execute([(int)$wallet['id']]);
                $w = $stmt->fetch();
                $newBalance = round((float)$w['balance'] + $totalCredit, 2);
                $pdo->prepare('UPDATE wallets SET balance = ? WHERE id = ?')->execute([$newBalance, $w['id']]);
                $pdo->prepare(
                    'INSERT INTO wallet_transactions (wallet_id, type, amount, balance_after, reference, description)
                     VALUES (?, \'CREDIT_RECYCLABLE\', ?, ?, ?, ?)'
                )->execute([
                    $w['id'],
                    $totalCredit,
                    $newBalance,
                    'PICKUP-' . $pickupId,
                    'Recyclable credit for pickup #' . $pickupId,
                ]);

                $pdo->prepare(
                    'INSERT INTO notifications (user_id, title, body, channel) VALUES (?, ?, ?, \'in-app\')'
                )->execute([
                    (int)$pickup['customer_id'],
                    'Wallet credited',
                    '₹' . number_format($totalCredit, 2) . ' added for pickup #' . $pickupId,
                ]);
            }

            $pdo->commit();
            return [
                'credit' => $totalCredit,
                'non_recyclable_accrual' => $totalNonRecyclable,
            ];
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
