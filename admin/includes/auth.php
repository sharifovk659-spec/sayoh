<?php
declare(strict_types=1);

function adminSessionStart(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/admin',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_name('sayoh_admin');
    session_start();
}

function isLoggedIn(): bool
{
    adminSessionStart();
    return !empty($_SESSION['admin_id']);
}

function requireAuth(): void
{
    if (!isLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function loginAdmin(string $username, string $password): bool
{
    $pdo = db();
    if ($pdo === null) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        return false;
    }

    adminSessionStart();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_user'] = $admin['username'];
    return true;
}

function logoutAdmin(): void
{
    adminSessionStart();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function adminUser(): string
{
    adminSessionStart();
    return $_SESSION['admin_user'] ?? '';
}
