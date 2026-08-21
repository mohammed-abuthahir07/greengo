<?php

namespace App\Models;

use App\Core\Model;

class RateCard extends Model
{
    protected string $table = 'rate_cards';

    public function listDetailed(): array
    {
        return $this->fetchAll(
            'SELECT rc.*, wc.name AS category_name, z.name AS zone_name
             FROM rate_cards rc
             JOIN waste_categories wc ON wc.id = rc.waste_category_id
             LEFT JOIN zones z ON z.id = rc.zone_id
             ORDER BY rc.effective_from DESC, wc.sort_order'
        );
    }

    public function createRate(array $data): int
    {
        return $this->insert(
            'INSERT INTO rate_cards (waste_category_id, zone_id, rate_per_unit, effective_from, created_by, notes)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['waste_category_id'],
                $data['zone_id'] ?: null,
                $data['rate_per_unit'],
                $data['effective_from'],
                $data['created_by'] ?? null,
                $data['notes'] ?? null,
            ]
        );
    }

    public function currentRate(int $categoryId, ?int $zoneId = null): ?float
    {
        $row = $this->fetch(
            'SELECT rate_per_unit FROM rate_cards
             WHERE waste_category_id = ?
               AND (zone_id = ? OR zone_id IS NULL)
               AND effective_from <= CURDATE()
               AND (effective_to IS NULL OR effective_to >= CURDATE())
             ORDER BY (zone_id IS NULL) ASC, effective_from DESC
             LIMIT 1',
            [$categoryId, $zoneId]
        );
        return $row ? (float)$row['rate_per_unit'] : null;
    }
}
