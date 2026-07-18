<?php
declare(strict_types=1);

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    adminSessionStart();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    adminSessionStart();
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('/[^a-z0-9а-яёіїӯҳқғҷӣ]+/u', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}

function detectImageMime(string $path): ?string
{
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $mime = finfo_file($finfo, $path);
            finfo_close($finfo);
            if (is_string($mime) && $mime !== '') {
                return $mime;
            }
        }
    }

    if (function_exists('mime_content_type')) {
        $mime = mime_content_type($path);
        if (is_string($mime) && $mime !== '') {
            return $mime;
        }
    }

    $info = @getimagesize($path);
    if ($info !== false && !empty($info['mime'])) {
        return $info['mime'];
    }

    return null;
}

function uploadImage(array $file, string $subdir): ?string
{
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mime = detectImageMime($file['tmp_name']);

    if ($mime === null || !in_array($mime, $allowed, true)) {
        return null;
    }

    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        default      => 'jpg',
    };

    $dir = UPLOAD_PATH . '/' . $subdir;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    $path = $dir . '/' . $name;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        return null;
    }

    if (detectImageMime($path) === null) {
        unlink($path);
        return null;
    }

    return UPLOAD_URL . '/' . $subdir . '/' . $name;
}

function requireAdminCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verifyCsrf(true)) {
        flash('error', 'Дархости нодуруст. Лутфан саҳифаро нав кунед ва боз такрор кунед.');
        $back = $_SERVER['HTTP_REFERER'] ?? '/admin/dashboard.php';
        redirect($back);
    }
}

function deleteUpload(?string $url): void
{
    if (!$url || !str_starts_with($url, UPLOAD_URL)) {
        return;
    }
    $file = ADMIN_PATH . str_replace('/', DIRECTORY_SEPARATOR, $url);
    if (is_file($file)) {
        unlink($file);
    }
}

function getSetting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $pdo = db();
        if ($pdo) {
            $stmt = $pdo->prepare('SELECT setting_key, setting_value FROM settings');
            $stmt->execute();
            foreach ($stmt->fetchAll() as $row) {
                $cache[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
            }
        }
    }
    return $cache[$key] ?? $default;
}

function setSetting(string $key, string $value): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    return $stmt->execute([':k' => $key, ':v' => $value]);
}

const ORDER_STATUSES = [
    'new'       => 'Нав',
    'accepted'  => 'Қабул шуд',
    'preparing' => 'Тайёр мешавад',
    'on_way'    => 'Дар роҳ',
    'delivered' => 'Расонида шуд',
    'cancelled' => 'Бекор шуд',
];

function orderStatusLabel(string $status): string
{
    $normalized = normalizeOrderStatus($status);
    $key = 'order_status_' . $normalized;
    $label = __($key);
    if ($label !== $key) {
        return $label;
    }
    return ORDER_STATUSES[$status] ?? $status;
}

function normalizeOrderStatus(string $status): string
{
    return $status === 'confirmed' ? 'accepted' : $status;
}

const BOOKING_STATUSES = [
    'new'       => 'Нав',
    'confirmed' => 'Тасдиқ шуд',
    'cancelled' => 'Бекор шуд',
];

function bookingStatusLabel(string $status): string
{
    $key = 'booking_status_' . $status;
    $label = __($key);
    if ($label !== $key) {
        return $label;
    }
    return BOOKING_STATUSES[$status] ?? $status;
}

function galleryCatLabel(string $cat): string
{
    $key = 'gallery_cat_' . $cat;
    $label = __($key);
    if ($label !== $key) {
        return $label;
    }
    return GALLERY_CATS[$cat] ?? $cat;
}

const GALLERY_CATS = [
    'interior' => 'Интерьер',
    'terrace'  => 'Айвон',
    'food'     => 'Хӯрокҳо',
    'drinks'   => 'Нӯшокиҳо',
];
