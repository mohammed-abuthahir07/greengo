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
