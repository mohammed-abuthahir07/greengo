<?php

namespace App\Core;

final class App
{
    private array $config;
    private Router $router;

    public function __construct(array $config)
    {
        $this->config = $config;
        date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Kolkata');
        $this->startSession();

        try {
            Database::connection($config['db']);
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                'Database connection failed: ' . $e->getMessage()
                . '. Update config/config.local.php with your Hostinger MySQL host, name, user, and password.',
                0,
                $e
            );
        }

        $this->router = new Router();
    }

    public function config(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->config;
        }
        $segments = explode('.', $key);
        $value = $this->config;
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }

    public function run(): void
    {
        $router = $this->router;
        require BASE_PATH . '/config/routes.php';
        $this->router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'] ?? '/');
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name($this->config['session']['name'] ?? 'greenloop_sess');
        session_start();
    }
}
