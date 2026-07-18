<?php
declare(strict_types=1);

if (defined('SAYOH_LANG_LOADED')) {
    return;
}
define('SAYOH_LANG_LOADED', true);

function initLang(): void
{
    $allowed = ['tj', 'ru'];

    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        $_SESSION['lang'] = $_GET['lang'];
        if (!headers_sent()) {
            setcookie('sayoh_lang', $_GET['lang'], [
                'expires'  => time() + 86400 * 365,
                'path'     => '/',
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }
    }

    if (empty($_SESSION['lang'])) {
        $_SESSION['lang'] = $_COOKIE['sayoh_lang'] ?? 'tj';
    }

    if (!in_array($_SESSION['lang'], $allowed, true)) {
        $_SESSION['lang'] = 'tj';
    }
}

function currentLang(): string
{
    $allowed = ['tj', 'ru'];
    if (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], $allowed, true)) {
        return $_SESSION['lang'];
    }
    $cookie = $_COOKIE['sayoh_lang'] ?? 'tj';
    return in_array($cookie, $allowed, true) ? $cookie : 'tj';
}

function ensureLang(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    if (session_status() === PHP_SESSION_NONE) {
        publicSessionStart();
    }
    initLang();
    $done = true;
}

/** Матни ду забонаро бар мегардонад */
function localized(?string $tj, ?string $ru): string
{
    $ru = trim((string) $ru);
    if (currentLang() === 'ru' && $ru !== '') {
        return $ru;
    }
    return (string) $tj;
}

function __(string $key, ...$replacements): string
{
    static $cache = [];
    $lang = currentLang();

    if (!isset($cache[$lang])) {
        $file = dirname(__DIR__) . '/lang/' . $lang . '.php';
        $cache[$lang] = is_file($file) ? require $file : require dirname(__DIR__) . '/lang/tj.php';
    }
    if (!isset($cache['tj'])) {
        $cache['tj'] = require dirname(__DIR__) . '/lang/tj.php';
    }

    $text = $cache[$lang][$key] ?? $cache['tj'][$key] ?? $key;

    foreach ($replacements as $i => $val) {
        $text = str_replace('{' . $i . '}', (string) $val, $text);
    }

    return $text;
}

function langUrl(string $lang): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($uri);
    $path = $parts['path'] ?? '/';
    parse_str($parts['query'] ?? '', $query);
    $query['lang'] = $lang;
    $qs = http_build_query($query);
    return $path . ($qs !== '' ? '?' . $qs : '');
}

function htmlLang(): string
{
    return currentLang() === 'ru' ? 'ru' : 'tg';
}

function i18nJs(): array
{
    $keys = [
        'somoni', 'increase', 'decrease', 'remove', 'to_cart', 'fav_added',
        'fav_clear_confirm', 'dish', 'slide',
    ];
    $out = [];
    foreach ($keys as $key) {
        $out[$key] = __('js_' . $key);
    }
    return $out;
}
