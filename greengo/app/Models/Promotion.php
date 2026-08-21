<?php

namespace App\Models;

use App\Core\Model;

class Promotion extends Model
{
    protected string $table = 'promotions';

    public function active(): array
    {
        return $this->fetchAll(
            'SELECT * FROM promotions
             WHERE is_active = 1 AND starts_at <= NOW() AND ends_at >= NOW()
             ORDER BY starts_at DESC'
        );
    }

    public function createPromo(array $data): int
    {
        return $this->insert(
            'INSERT INTO promotions (title, description, type, value, starts_at, ends_at, target_zone_id, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)',
            [
                $data['title'],
                $data['description'],
                $data['type'],
                $data['value'],
                $data['starts_at'],
                $data['ends_at'],
                $data['target_zone_id'] ?: null,
            ]
        );
    }
}
