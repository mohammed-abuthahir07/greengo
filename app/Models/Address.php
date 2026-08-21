<?php

namespace App\Models;

use App\Core\Model;

class Address extends Model
{
    protected string $table = 'addresses';

    public function forUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT a.*, z.name AS zone_name
             FROM addresses a
             LEFT JOIN zones z ON z.id = a.zone_id
             WHERE a.user_id = ?
             ORDER BY a.is_default DESC, a.id DESC',
            [$userId]
        );
    }

    public function defaultForUser(int $userId): ?array
    {
        return $this->fetch(
            'SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC LIMIT 1',
            [$userId]
        );
    }

    public function createAddress(array $data): int
    {
        $house = 'GL-' . strtoupper(substr($data['city'], 0, 3)) . '-' . random_int(1000, 9999);
        return $this->insert(
            'INSERT INTO addresses (user_id, house_code, line1, city, state, pincode, zone_id, is_default)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)',
            [
                $data['user_id'],
                $house,
                $data['line1'],
                $data['city'],
                $data['state'] ?? 'Tamil Nadu',
                $data['pincode'],
                $data['zone_id'] ?: null,
            ]
        );
    }
}
