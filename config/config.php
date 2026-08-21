<?php
/**
 * GreenLoop application configuration
 *
 * For Hostinger (or any remote host), copy config.local.php.example to
 * config.local.php and fill in the MySQL credentials from hPanel.
 * Leave app.url as "auto" so /demo/public is detected correctly.
 */
$config = [
    'app' => [
        'name' => 'GreenLoop',
        'env' => 'local',
        'url' => 'auto',
        'timezone' => 'Asia/Kolkata',
        'debug' => true,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3307',
        'name' => 'greenloop',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'greenloop_sess',
        'lifetime' => 7200,
    ],
    'auth' => [
        'demo_otp' => '123456',
    ],
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $override = require $local;
    if (is_array($override)) {
        $config = array_replace_recursive($config, $override);
    }
}

return $config;
