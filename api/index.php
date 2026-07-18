<?php
/**
 * Vercel front controller — маршрутизатсияи саҳифаҳои PHP
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = is_string($uri) ? rawurldecode($uri) : '/';
$uri = '/' . ltrim($uri, '/');

if ($uri === '/') {
    require $root . '/index.php';
    return;
}

// Блок кардани файлҳои ҳассос
$blocked = ['/includes/', '/data/', '/database/', '/lang/', '/api/', '/.git', '/vendor/'];
foreach ($blocked as $prefix) {
    if (str_starts_with($uri, $prefix) || $uri === rtrim($prefix, '/')) {
        http_response_code(404);
        echo '404';
        return;
    }
}

$candidate = $root . $uri;

if (is_file($candidate) && str_ends_with(strtolower($candidate), '.php')) {
    require $candidate;
    return;
}

if (is_dir($candidate)) {
    $index = rtrim($candidate, '/\\') . '/index.php';
    if (is_file($index)) {
        require $index;
        return;
    }
}

$withPhp = $candidate . '.php';
if (is_file($withPhp)) {
    require $withPhp;
    return;
}

http_response_code(404);
echo '404 Not Found';
