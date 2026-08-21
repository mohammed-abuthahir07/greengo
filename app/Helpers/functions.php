<?php

function config(string $key, $default = null)
{
    global $app;
    return $app->config($key, $default);
}

/**
 * Detect the web base path for links/routing.
 * Supports both /demo/public and rewritten /demo URLs.
 */
function detect_base_url(): string
{
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptDir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    if ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') {
        $scriptDir = '';
    }

    $uri = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

    // Direct access via .../public/...
    if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
        return $scriptDir;
    }

    // Root .htaccess rewrote /demo/... -> /demo/public/index.php
    if ($scriptDir !== '' && str_ends_with($scriptDir, '/public')) {
        $parent = substr($scriptDir, 0, -strlen('/public'));
        if ($parent === '' || $uri === $parent || str_starts_with($uri, $parent . '/')) {
            return $parent;
        }
    }

    return $scriptDir;
}

function url(string $path = ''): string
{
    $base = rtrim((string)config('app.url'), '/');
    $path = '/' . ltrim($path, '/');
    if ($path === '/') {
        return $base . '/';
    }
    return $base . $path;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '₹' . number_format((float)$amount, 2);
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function human_label(string $value): string
{
    static $map = [
        'REQUESTED' => 'Requested',
        'ASSIGNED' => 'Assigned',
        'EN_ROUTE' => 'En route',
        'COLLECTED' => 'Collected',
        'CANCELLED' => 'Cancelled',
        'DISPUTED' => 'Disputed',
        'PENDING' => 'Pending',
        'PAID' => 'Paid',
        'OPEN' => 'Open',
        'RESOLVED' => 'Resolved',
        'REJECTED' => 'Rejected',
        'IN_REVIEW' => 'In review',
        'INSTANT' => 'Instant',
        'NEXT_DAY' => 'Next day',
        'RECURRING' => 'Recurring',
        'CREDIT_RECYCLABLE' => 'Recyclable credit',
        'DEBIT_BILL_OFFSET' => 'Bill offset',
        'WALLET_BONUS_PERCENT' => 'Wallet bonus',
        'FLAT_BONUS' => 'Flat bonus',
        'BILL_DISCOUNT_PERCENT' => 'Bill discount',
        'REFERRAL' => 'Referral',
        'CUSTOMER' => 'Customer',
        'COLLECTOR' => 'Collector',
        'ADMIN' => 'Admin',
        'SUPER_ADMIN' => 'Super admin',
        'FLEET_ADMIN' => 'Fleet admin',
    ];
    if (isset($map[$value])) {
        return $map[$value];
    }
    return ucwords(strtolower(str_replace('_', ' ', $value)));
}

function status_badge(string $status): string
{
    $map = [
        'REQUESTED' => 'badge-amber',
        'ASSIGNED' => 'badge-denim',
        'EN_ROUTE' => 'badge-denim',
        'COLLECTED' => 'badge-pine',
        'CANCELLED' => 'badge-muted',
        'DISPUTED' => 'badge-copper',
        'PENDING' => 'badge-amber',
        'PAID' => 'badge-pine',
        'OPEN' => 'badge-copper',
        'RESOLVED' => 'badge-pine',
        'REJECTED' => 'badge-muted',
        'IN_REVIEW' => 'badge-amber',
    ];
    $class = $map[$status] ?? 'badge-muted';
    return '<span class="badge ' . $class . '">' . e(human_label($status)) . '</span>';
}

function role_home(string $role): string
{
    return match ($role) {
        'CUSTOMER' => '/app',
        'COLLECTOR' => '/collector',
        'FLEET_ADMIN', 'ADMIN', 'SUPER_ADMIN' => '/admin',
        default => '/',
    };
}
