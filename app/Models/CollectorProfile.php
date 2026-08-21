<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class CollectorProfile extends Model
{
    protected string $table = 'collector_profiles';

    public function byUserId(int $userId): ?array
    {
        return $this->fetch(
            'SELECT cp.*, z.name AS zone_name, u.full_name, u.phone
             FROM collector_profiles cp
             JOIN users u ON u.id = cp.user_id
             LEFT JOIN zones z ON z.id = cp.zone_id
             WHERE cp.user_id = ?',
            [$userId]
        );
    }

    public function publicDirectory(): array
    {
        return $this->fetchAll(
            "SELECT u.full_name, u.created_at,
                    cp.vehicle_type, cp.is_on_duty, cp.rating_avg,
                    z.name AS zone_name, z.city AS zone_city
             FROM users u
             LEFT JOIN collector_profiles cp ON cp.user_id = u.id
             LEFT JOIN zones z ON z.id = cp.zone_id
             WHERE u.role = 'COLLECTOR' AND u.is_active = 1
             ORDER BY cp.is_on_duty DESC, u.full_name ASC"
        );
    }

    public function publicStats(): array
    {
        $row = $this->fetch(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN cp.is_on_duty = 1 THEN 1 ELSE 0 END), 0) AS on_duty,
                    COUNT(DISTINCT cp.zone_id) AS zones
             FROM users u
             LEFT JOIN collector_profiles cp ON cp.user_id = u.id
             WHERE u.role = 'COLLECTOR' AND u.is_active = 1"
        );
        return [
            'total' => (int)($row['total'] ?? 0),
            'on_duty' => (int)($row['on_duty'] ?? 0),
            'zones' => (int)($row['zones'] ?? 0),
        ];
    }

    public function toggleDuty(int $profileId): void
    {
        $this->exec('UPDATE collector_profiles SET is_on_duty = IF(is_on_duty = 1, 0, 1) WHERE id = ?', [$profileId]);
    }

    public function completedCount(int $profileId): int
    {
        $row = $this->fetch(
            "SELECT COUNT(*) AS c FROM pickup_requests WHERE collector_id = ? AND status = 'COLLECTED'",
            [$profileId]
        );
        return (int)($row['c'] ?? 0);
    }

    public function earningsSummary(int $profileId): array
    {
        $row = $this->fetch(
            "SELECT COUNT(*) AS jobs,
                    COALESCE(SUM(CASE WHEN ci.is_recyclable = 1 THEN ci.weight_kg ELSE 0 END),0) AS recyclable_kg,
                    COALESCE(SUM(CASE WHEN ci.is_recyclable = 1 THEN ci.amount ELSE 0 END),0) AS credited
             FROM pickup_requests pr
             LEFT JOIN collection_items ci ON ci.pickup_request_id = pr.id
             WHERE pr.collector_id = ? AND pr.status = 'COLLECTED'",
            [$profileId]
        );
        return $row ?: ['jobs' => 0, 'recyclable_kg' => 0, 'credited' => 0];
    }
}
