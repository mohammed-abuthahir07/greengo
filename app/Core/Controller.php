<?php

namespace App\Core;

class Controller
{
    protected function view(string $template, array $data = [], ?string $layout = 'layouts/main'): void
    {
        View::render($template, $data, $layout);
    }

    protected function redirect(string $path): void
    {
        $base = rtrim((string)config('app.url'), '/');
        header('Location: ' . $base . $path);
        exit;
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function requireRole(array $roles): array
    {
        $user = Auth::user();
        if (!$user || !in_array($user['role'], $roles, true)) {
            flash('error', 'Please sign in with the correct account.');
            $this->redirect('/login');
        }
        return $user;
    }

    protected function requireLogin(string $next = '/'): array
    {
        $user = Auth::user();
        if (!$user) {
            $_SESSION['after_login'] = $next;
            flash('error', 'Please sign in to view this page.');
            $this->redirect('/login');
        }
        return $user;
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}
