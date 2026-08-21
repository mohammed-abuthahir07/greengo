<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Wallet extends Model
{
    protected string $table = 'wallets';

    public function forUser(int $userId): ?array
    {
        return $this->fetch('SELECT * FROM wallets WHERE user_id = ? LIMIT 1', [$userId]);
    }

    public function transactions(int $walletId): array
    {
        return $this->fetchAll(
            'SELECT * FROM wallet_transactions WHERE wallet_id = ? ORDER BY created_at DESC',
            [$walletId]
        );
    }

    /**
     * Immutable ledger credit/debit. Amount is signed: +credit / -debit.
     */
    public function post(int $walletId, string $type, float $amount, ?string $reference = null, ?string $description = null): array
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT * FROM wallets WHERE id = ? FOR UPDATE');
            $stmt->execute([$walletId]);
            $wallet = $stmt->fetch();
            if (!$wallet) {
                throw new \RuntimeException('Wallet not found');
            }

            $newBalance = round((float)$wallet['balance'] + $amount, 2);
            if ($newBalance < 0) {
                throw new \RuntimeException('Insufficient wallet balance');
            }

            $pdo->prepare('UPDATE wallets SET balance = ? WHERE id = ?')->execute([$newBalance, $walletId]);
            $pdo->prepare(
                'INSERT INTO wallet_transactions (wallet_id, type, amount, balance_after, reference, description)
                 VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([
                $walletId,
                $type,
                abs($amount),
                $newBalance,
                $reference,
                $description,
            ]);

            $pdo->commit();
            return ['balance' => $newBalance];
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function totalPaidOut(): float
    {
        $row = $this->fetch(
            "SELECT COALESCE(SUM(amount),0) AS total FROM wallet_transactions WHERE type = 'CREDIT_RECYCLABLE'"
        );
        return (float)($row['total'] ?? 0);
    }
}
