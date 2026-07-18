<?php
declare(strict_types=1);

if (defined('SAYOH_CSRF_LOADED')) {
    return;
}
define('SAYOH_CSRF_LOADED', true);

function publicSessionStart(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('sayoh_public');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function csrfBoot(bool $admin = false): void
{
    if ($admin) {
        if (!function_exists('adminSessionStart')) {
            require_once dirname(__DIR__) . '/admin/includes/auth.php';
        }
        adminSessionStart();
        return;
    }
    publicSessionStart();
}

function csrfToken(bool $admin = false): string
{
    csrfBoot($admin);
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(bool $admin = false): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken($admin)) . '">';
}

function verifyCsrf(bool $admin = false): bool
{
    csrfBoot($admin);
    $sent = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';
    return is_string($sent) && $sent !== '' && is_string($stored) && hash_equals($stored, $sent);
}

function requireCsrf(bool $admin = false): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verifyCsrf($admin)) {
        http_response_code(403);
        exit('Дархости нодуруст (CSRF).');
    }
}
