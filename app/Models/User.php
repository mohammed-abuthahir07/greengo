<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByPhone(string $phone): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE phone = ? LIMIT 1', [$phone]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
    }

    public function fetchByReferral(string $code): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE referral_code = ? LIMIT 1', [$code]);
    }

    public function touchLogin(int $id): void
    {
        $this->exec('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$id]);
    }

    public function createCustomer(array $data): int
    {
        $code = strtoupper(substr(preg_replace('/\s+/', '', $data['full_name']), 0, 4)) . random_int(10, 99);
        $id = $this->insert(
            'INSERT INTO users (role, full_name, phone, email, password_hash, language, referral_code, referred_by_id)
             VALUES (\'CUSTOMER\', ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['full_name'],
                $data['phone'],
                $data['email'] ?: null,
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['language'] ?? 'en',
                $code,
                $data['referred_by_id'] ?? null,
            ]
        );

        $this->exec('INSERT INTO wallets (user_id, balance) VALUES (?, 0)', [$id]);
        return $id;
    }

    public function createCollector(array $data): int
    {
        $slug = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $data['full_name']) . 'XX', 0, 2));
        $code = 'COLL' . $slug . random_int(10, 99);
        $id = $this->insert(
            'INSERT INTO users (role, full_name, phone, email, password_hash, language, referral_code)
             VALUES (\'COLLECTOR\', ?, ?, ?, ?, \'en\', ?)',
            [
                $data['full_name'],
                $data['phone'],
                $data['email'] ?: null,
                password_hash($data['password'], PASSWORD_BCRYPT),
                $code,
            ]
        );
        $this->exec(
            'INSERT INTO collector_profiles (user_id, zone_id, vehicle_type, vehicle_no, is_on_duty, rating_avg)
             VALUES (?, ?, ?, ?, 0, 5.00)',
            [
                $id,
                $data['zone_id'] ?: null,
                $data['vehicle_type'] ?: null,
                $data['vehicle_no'] ?: null,
            ]
        );
        return $id;
    }

    public function updateProfile(int $id, array $data): void
    {
        $this->exec(
            'UPDATE users SET full_name = ?, email = ?, language = ?, wallet_offset_opt_in = ? WHERE id = ?',
            [
                $data['full_name'],
                $data['email'] ?: null,
                $data['language'],
                !empty($data['wallet_offset_opt_in']) ? 1 : 0,
                $id,
            ]
        );
    }

    public function listByRole(?string $role = null): array
    {
        if ($role) {
            return $this->fetchAll('SELECT * FROM users WHERE role = ? ORDER BY created_at DESC', [$role]);
        }
        return $this->fetchAll('SELECT * FROM users ORDER BY created_at DESC');
    }

    public function toggleActive(int $id): void
    {
        $this->exec('UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?', [$id]);
    }

    public function countByRole(): array
    {
        return $this->fetchAll('SELECT role, COUNT(*) AS total FROM users GROUP BY role');
    }
}
