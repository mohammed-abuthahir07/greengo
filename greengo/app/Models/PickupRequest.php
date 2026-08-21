<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class PickupRequest extends Model
{
    protected string $table = 'pickup_requests';

    public function forCustomer(int $customerId): array
    {
        return $this->fetchAll(
            'SELECT pr.*, a.house_code, a.line1, u.full_name AS collector_name
             FROM pickup_requests pr
             JOIN addresses a ON a.id = pr.address_id
             LEFT JOIN collector_profiles cp ON cp.id = pr.collector_id
             LEFT JOIN users u ON u.id = cp.user_id
             WHERE pr.customer_id = ?
             ORDER BY pr.created_at DESC',
            [$customerId]
        );
    }

    public function detail(int $id): ?array
    {
        return $this->fetch(
            'SELECT pr.*, a.house_code, a.line1, a.city, a.pincode, a.zone_id,
                    c.full_name AS customer_name, c.phone AS customer_phone,
                    col.full_name AS collector_name, col.phone AS collector_phone,
                    cp.vehicle_no, cp.is_on_duty
             FROM pickup_requests pr
             JOIN addresses a ON a.id = pr.address_id
             JOIN users c ON c.id = pr.customer_id
             LEFT JOIN collector_profiles cp ON cp.id = pr.collector_id
             LEFT JOIN users col ON col.id = cp.user_id
             WHERE pr.id = ?',
            [$id]
        );
    }

    public function createRequest(array $data): int
    {
        return $this->insert(
            'INSERT INTO pickup_requests (customer_id, address_id, request_type, scheduled_for, status, notes)
             VALUES (?, ?, ?, ?, \'REQUESTED\', ?)',
            [
                $data['customer_id'],
                $data['address_id'],
                $data['request_type'],
                $data['scheduled_for'] ?? null,
                $data['notes'] ?? null,
            ]
        );
    }

    public function openJobs(?int $zoneId = null): array
    {
        $sql = 'SELECT pr.*, a.house_code, a.line1, a.city, a.zone_id, u.full_name AS customer_name, u.phone AS customer_phone
                FROM pickup_requests pr
                JOIN addresses a ON a.id = pr.address_id
                JOIN users u ON u.id = pr.customer_id
                WHERE pr.status = \'REQUESTED\'';
        $params = [];
        if ($zoneId) {
            $sql .= ' AND a.zone_id = ?';
            $params[] = $zoneId;
        }
        $sql .= ' ORDER BY FIELD(pr.request_type, \'INSTANT\', \'NEXT_DAY\', \'RECURRING\'), pr.created_at';
        return $this->fetchAll($sql, $params);
    }

    public function assignedToCollector(int $collectorProfileId): array
    {
        return $this->fetchAll(
            'SELECT pr.*, a.house_code, a.line1, a.city, u.full_name AS customer_name, u.phone AS customer_phone
             FROM pickup_requests pr
             JOIN addresses a ON a.id = pr.address_id
             JOIN users u ON u.id = pr.customer_id
             WHERE pr.collector_id = ? AND pr.status IN (\'ASSIGNED\',\'EN_ROUTE\')
             ORDER BY pr.scheduled_for IS NULL, pr.scheduled_for, pr.created_at',
            [$collectorProfileId]
        );
    }

    public function accept(int $pickupId, int $collectorProfileId): void
    {
        $this->exec(
            'UPDATE pickup_requests SET collector_id = ?, status = \'ASSIGNED\' WHERE id = ? AND status = \'REQUESTED\'',
            [$collectorProfileId, $pickupId]
        );
    }

    public function markCollected(int $pickupId): void
    {
        $this->exec(
            'UPDATE pickup_requests SET status = \'COLLECTED\', collected_at = NOW() WHERE id = ?',
            [$pickupId]
        );
    }

    public function items(int $pickupId): array
    {
        return $this->fetchAll(
            'SELECT ci.*, wc.name AS category_name, wc.type
             FROM collection_items ci
             JOIN waste_categories wc ON wc.id = ci.waste_category_id
             WHERE ci.pickup_request_id = ?',
            [$pickupId]
        );
    }

    public function stats(): array
    {
        return $this->fetch(
            'SELECT
                COUNT(*) AS total,
                SUM(status = \'COLLECTED\') AS collected,
                SUM(status = \'REQUESTED\') AS requested,
                SUM(status IN (\'ASSIGNED\',\'EN_ROUTE\')) AS active
             FROM pickup_requests'
        ) ?: ['total' => 0, 'collected' => 0, 'requested' => 0, 'active' => 0];
    }
}
