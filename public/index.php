<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file = BASE_PATH . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/app/Helpers/functions.php';

$config = require BASE_PATH . '/config/config.php';

if (($config['app']['url'] ?? 'auto') === 'auto' || ($config['app']['url'] ?? '') === '') {
    $config['app']['url'] = detect_base_url();
}

try {
    $app = new App\Core\App($config);
    $app->run();
} catch (Throwable $e) {
    http_response_code(500);
    $hasLocal = is_file(BASE_PATH . '/config/config.local.php');
    $db = $config['db'] ?? [];
    $dbSummary = sprintf(
        'host=%s; db=%s; user=%s; config.local.php=%s',
        (string)($db['host'] ?? ''),
        (string)($db['name'] ?? ''),
        (string)($db['user'] ?? ''),
        $hasLocal ? 'found' : 'MISSING'
    );

    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>GreenLoop setup error</title>';
    echo '<style>body{font-family:Segoe UI,sans-serif;background:#f4f7f2;color:#1f2a24;margin:0;padding:2rem}';
    echo '.box{max-width:42rem;margin:2rem auto;background:#fff;border:1px solid #d5e0d8;border-radius:12px;padding:1.5rem 1.75rem}';
    echo 'h1{margin:0 0 .75rem;font-size:1.35rem}p,li{line-height:1.55}code,pre{background:#eef3ef;padding:.15rem .4rem;border-radius:4px}';
    echo 'pre{display:block;padding:.75rem;overflow:auto;white-space:pre-wrap}ol{padding-left:1.2rem}</style></head><body>';
    echo '<div class="box"><h1>Database connection failed</h1>';
    echo '<p><strong>Error:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<pre>' . htmlspecialchars($dbSummary, ENT_QUOTES, 'UTF-8') . '</pre>';
    echo '<p><strong>Fix on Hostinger:</strong></p><ol>';
    echo '<li>hPanel → <strong>Databases</strong> → create MySQL database + user (remember the password).</li>';
    echo '<li>phpMyAdmin → select <em>your</em> database → Import <code>database/schema.sql</code>, then <code>database/seed.sql</code>.</li>';
    echo '<li>File Manager → copy <code>config/config.local.php.example</code> to <code>config/config.local.php</code>.</li>';
    echo '<li>Edit <code>config.local.php</code> with the exact Hostinger database name, user, and password (host is usually <code>localhost</code>).</li>';
    echo '</ol>';
    echo '<p>Do not leave placeholders like <code>YOUR_DATABASE_NAME</code>.</p></div></body></html>';
}
