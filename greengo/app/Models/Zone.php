<?php

namespace App\Models;

use App\Core\Model;

class Zone extends Model
{
    protected string $table = 'zones';

    public function active(): array
    {
        return $this->fetchAll('SELECT * FROM zones WHERE is_active = 1 ORDER BY name');
    }

    public function createZone(array $data): int
    {
        return $this->insert(
            'INSERT INTO zones (name, city, state, meta_json) VALUES (?, ?, ?, ?)',
            [
                $data['name'],
                $data['city'],
                $data['state'] ?? 'Tamil Nadu',
                isset($data['meta_json']) ? json_encode($data['meta_json']) : null,
            ]
        );
    }
}
