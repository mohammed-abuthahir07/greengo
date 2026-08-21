<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Invoice extends Model
{
    protected string $table = 'invoices';

    public function forCustomer(int $customerId): array
    {
        return $this->fetchAll(
            'SELECT * FROM invoices WHERE customer_id = ? ORDER BY billing_month DESC',
            [$customerId]
        );
    }

    public function forMonth(string $month): array
    {
        $rows = $this->fetchAll(
            'SELECT i.*, u.full_name, u.phone, u.email
             FROM invoices i
             JOIN users u ON u.id = i.customer_id
             WHERE i.billing_month = ?
             ORDER BY u.full_name ASC',
            [$month]
        );
        foreach ($rows as &$row) {
            $row = $this->hydrate($row);
        }
        unset($row);
        return $rows;
    }

    public function detailed(int $id): ?array
    {
        $row = $this->fetch(
            'SELECT i.*, u.full_name, u.phone, u.email
             FROM invoices i
             JOIN users u ON u.id = i.customer_id
             WHERE i.id = ?',
            [$id]
        );
        return $row ? $this->hydrate($row) : null;
    }

    private function hydrate(array $row): array
    {
        $row['address'] = (new Address())->defaultForUser((int)$row['customer_id']);
        $row['items'] = $this->wetItems((int)$row['customer_id'], (string)$row['billing_month']);
        return $row;
    }

    public function wetItems(int $customerId, string $month): array
    {
        return $this->fetchAll(
            "SELECT wc.name,
                    SUM(ci.weight_kg) AS kg,
                    ci.rate_per_unit_used AS rate,
                    SUM(ci.amount) AS amount
             FROM collection_items ci
             JOIN pickup_requests pr ON pr.id = ci.pickup_request_id
             JOIN waste_categories wc ON wc.id = ci.waste_category_id
             WHERE pr.customer_id = ?
               AND pr.status = 'COLLECTED'
               AND ci.is_recyclable = 0
               AND DATE_FORMAT(pr.collected_at, '%Y-%m') = ?
             GROUP BY wc.id, wc.name, wc.sort_order, ci.rate_per_unit_used
             ORDER BY wc.sort_order, wc.name",
            [$customerId, $month]
        );
    }

    public function currentAccrual(int $customerId, ?string $month = null): array
    {
        $month = $month ?: date('Y-m');
        $row = $this->fetch(
            "SELECT COALESCE(SUM(ci.weight_kg),0) AS total_weight,
                    COALESCE(SUM(ci.amount),0) AS total_amount
             FROM collection_items ci
             JOIN pickup_requests pr ON pr.id = ci.pickup_request_id
             WHERE pr.customer_id = ?
               AND pr.status = 'COLLECTED'
               AND ci.is_recyclable = 0
               AND DATE_FORMAT(pr.collected_at, '%Y-%m') = ?",
            [$customerId, $month]
        );
        return $row ?: ['total_weight' => 0, 'total_amount' => 0];
    }

    /**
     * Monthly billing for non-recyclable waste with optional wallet offset.
     */
    public function runMonthlyBilling(string $billingMonth): array
    {
        $pdo = Database::pdo();
        $customers = $pdo->query(
            "SELECT DISTINCT pr.customer_id
             FROM pickup_requests pr
             JOIN collection_items ci ON ci.pickup_request_id = pr.id
             WHERE pr.status = 'COLLECTED'
               AND ci.is_recyclable = 0
               AND DATE_FORMAT(pr.collected_at, '%Y-%m') = " . $pdo->quote($billingMonth)
        )->fetchAll();

        $created = 0;
        $walletModel = new Wallet();

        foreach ($customers as $c) {
            $customerId = (int)$c['customer_id'];
            $exists = $this->fetch(
                'SELECT id FROM invoices WHERE customer_id = ? AND billing_month = ?',
                [$customerId, $billingMonth]
            );
            if ($exists) {
                continue;
            }

            $accrual = $this->currentAccrual($customerId, $billingMonth);
            $totalAmount = round((float)$accrual['total_amount'], 2);
            if ($totalAmount <= 0) {
                continue;
            }

            $user = (new User())->find($customerId);
            $walletOffset = 0.0;
            $wallet = $walletModel->forUser($customerId);

            if ($user && (int)$user['wallet_offset_opt_in'] === 1 && $wallet && (float)$wallet['balance'] > 0) {
                $walletOffset = min((float)$wallet['balance'], $totalAmount);
            }

            $net = round($totalAmount - $walletOffset, 2);
            $invoiceId = $this->insert(
                'INSERT INTO invoices (customer_id, billing_month, total_weight_kg, total_amount, wallet_offset, net_payable, status, line_items_json)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $customerId,
                    $billingMonth,
                    $accrual['total_weight'],
                    $totalAmount,
                    $walletOffset,
                    $net,
                    $net <= 0 ? 'PAID' : 'PENDING',
                    json_encode(['source' => 'monthly_billing', 'month' => $billingMonth]),
                ]
            );

            if ($walletOffset > 0 && $wallet) {
                $walletModel->post(
                    (int)$wallet['id'],
                    'DEBIT_BILL_OFFSET',
                    -$walletOffset,
                    'INV-' . $invoiceId,
                    'Offset against bill ' . $billingMonth
                );
            }

            $pdo->prepare(
                'INSERT INTO notifications (user_id, title, body, channel) VALUES (?, ?, ?, \'in-app\')'
            )->execute([
                $customerId,
                'Monthly bill ready',
                'Your non-recyclable bill for ' . $billingMonth . ' is ' . money($net) . '.',
            ]);

            $created++;
        }

        return ['created' => $created, 'month' => $billingMonth];
    }
}
