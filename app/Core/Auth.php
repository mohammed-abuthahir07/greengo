<?php

namespace App\Core;

use App\Models\User;

final class Auth
{
    public static function attempt(string $phone, string $password): bool
    {
        $user = (new User())->findByPhone($phone);
        if (!$user || !(int)$user['is_active']) {
            return false;
        }
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        self::login($user);
        return true;
    }

    public static function login(array $user): void
    {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_role'] = $user['role'];
        (new User())->touchLogin((int)$user['id']);
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_role']);
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function user(): ?array
    {
        $id = self::id();
        if (!$id) {
            return null;
        }
        return (new User())->find($id);
    }

    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }
}
