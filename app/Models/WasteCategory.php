<?php

namespace App\Models;

use App\Core\Model;

class WasteCategory extends Model
{
    protected string $table = 'waste_categories';

    public function active(): array
    {
        return $this->fetchAll(
            'SELECT * FROM waste_categories WHERE is_active = 1 ORDER BY sort_order, name'
        );
    }

    public function withCurrentRates(?int $zoneId = null): array
    {
        $sql = 'SELECT wc.*,
            (
              SELECT rc.rate_per_unit
              FROM rate_cards rc
              WHERE rc.waste_category_id = wc.id
                AND (rc.zone_id = ? OR rc.zone_id IS NULL)
                AND rc.effective_from <= CURDATE()
                AND (rc.effective_to IS NULL OR rc.effective_to >= CURDATE())
              ORDER BY (rc.zone_id IS NULL) ASC, rc.effective_from DESC
              LIMIT 1
            ) AS current_rate
            FROM waste_categories wc
            WHERE wc.is_active = 1
            ORDER BY wc.sort_order';

        return $this->fetchAll($sql, [$zoneId]);
    }
}
