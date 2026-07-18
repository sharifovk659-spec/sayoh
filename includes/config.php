<?php
declare(strict_types=1);

if (defined('SAYOH_CONFIG_LOADED')) {
    return;
}
define('SAYOH_CONFIG_LOADED', true);

define('SITE_NAME', 'Чойхона Саёҳ');
define('SITE_TAGLINE', 'Таъми аслии Тоҷикистон');
define('SITE_URL', getenv('SITE_URL') ?: 'http://localhost');
define('SITE_PHONE', '+992 90 123 45 67');
define('SITE_EMAIL', 'info@choykhona-sayoh.tj');
define('SITE_ADDRESS', 'ш. Душанбе, кӯчаи Рудакӣ, 42');
define('SITE_HOURS', 'Ҳар рӯз: 10:00 – 23:00');
define('DELIVERY_FEE', 15);

// Database — env (production) ё default (local)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'choykhona_sayoh');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

if (!function_exists('db')) {
    function db(): ?PDO
    {
        static $pdo = null;
        static $failed = false;

        if ($failed) {
            return null;
        }
        if ($pdo !== null) {
            return $pdo;
        }

        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException) {
            $failed = true;
            return null;
        }

        return $pdo;
    }
}

/** Пайвастшавӣ бе интихоби база — барои насб */
if (!function_exists('dbServer')) {
    function dbServer(): ?PDO
    {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
            return new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException) {
            return null;
        }
    }
}

if (!function_exists('dbOk')) {
    function dbOk(): bool
    {
        return db() !== null;
    }
}

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/assets/' . ltrim($path, '/');
    }
}

require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/site_data.php';
require_once __DIR__ . '/csrf.php';
