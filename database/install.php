<?php
declare(strict_types=1);

/**
 * Насби базаи додаҳо — Чойхона Саёҳ
 * Иҷро: php database/install.php
 */

require_once __DIR__ . '/../includes/config.php';

echo "=== Насби базаи Чойхона Саёҳ ===\n\n";

$server = dbServer();
if ($server === null) {
    fwrite(STDERR, "ХАТО: Ба MySQL пайваст нашуд. MySQL-ро оғоз кунед ва includes/config.php санҷед.\n");
    exit(1);
}
echo "✓ Пайвастшавӣ ба MySQL\n";

$server->exec(
    'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
);
echo "✓ База: " . DB_NAME . "\n";

$server->exec('USE `' . DB_NAME . '`');

$schema = file_get_contents(__DIR__ . '/schema.sql');
$statements = array_filter(
    array_map('trim', preg_split('/;\s*\n/', $schema)),
    fn(string $s) => $s !== '' && !preg_match('/^(CREATE DATABASE|USE )/i', $s)
);

foreach ($statements as $sql) {
    if ($sql === '') continue;
    $server->exec($sql);
}
echo "✓ Ҷадвалҳо сохта шуданд\n";

// --- Мигратсияҳо (пеш аз seed) ---
$migrationsDir = __DIR__ . '/migrations';
if (is_dir($migrationsDir)) {
    foreach (glob($migrationsDir . '/*.sql') as $file) {
        $sql = file_get_contents($file);
        $parts = array_filter(array_map('trim', preg_split('/;\s*\n/', $sql)), fn($s) => $s !== '' && !preg_match('/^USE /i', $s));
        foreach ($parts as $stmt) {
            try {
                $server->exec($stmt);
            } catch (PDOException $e) {
                $msg = $e->getMessage();
                $ignored = str_contains($msg, 'Duplicate column')
                    || str_contains($msg, 'already exists')
                    || str_contains($msg, "doesn't exist");
                if (!$ignored) {
                    echo "  ! Мигратсия " . basename($file) . ": " . $msg . "\n";
                }
            }
        }
    }
    echo "✓ Мигратсияҳо иҷро шуданд\n";
}

// --- Мигратсияи номҳои ҷадвал (menu_items -> foods, reservations -> bookings) ---
$tables = $server->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
$server->exec('SET FOREIGN_KEY_CHECKS=0');
if (in_array('menu_items', $tables, true)) {
    if (in_array('foods', $tables, true)) {
        $server->exec('DROP TABLE foods');
    }
    $server->exec('RENAME TABLE menu_items TO foods');
    echo "✓ menu_items -> foods\n";
}
if (in_array('reservations', $tables, true)) {
    if (in_array('bookings', $tables, true)) {
        $server->exec('DROP TABLE bookings');
    }
    $server->exec('RENAME TABLE reservations TO bookings');
    echo "✓ reservations -> bookings\n";
}
$server->exec('SET FOREIGN_KEY_CHECKS=1');

// --- Seed categories ---
$menuData = require __DIR__ . '/../data/menu.php';
$menuI18n = require __DIR__ . '/../data/menu_i18n.php';
$catStmt = $server->prepare(
    'INSERT INTO categories (slug, name, name_ru, icon, image, sort_order) VALUES (:slug, :name, :name_ru, :icon, :img, :sort)
     ON DUPLICATE KEY UPDATE name = VALUES(name), name_ru = VALUES(name_ru), icon = VALUES(icon), image = VALUES(image), sort_order = VALUES(sort_order)'
);

$catImages = require __DIR__ . '/../data/category_images.php';
$sort = 1;
$catMap = [];
foreach ($menuData['categories'] as $cat) {
    $imgPath = '/assets/images/categories/' . ($catImages[$cat['id']]['file'] ?? '');
    $catStmt->execute([
        ':slug'    => $cat['id'],
        ':name'    => $cat['name'],
        ':name_ru' => $menuI18n['categories'][$cat['id']] ?? null,
        ':icon'    => $cat['icon'],
        ':img'     => $imgPath,
        ':sort'    => $sort++,
    ]);
}
echo "✓ Категорияҳо: " . count($menuData['categories']) . "\n";

$rows = $server->query('SELECT id, slug FROM categories')->fetchAll();
foreach ($rows as $row) {
    $catMap[$row['slug']] = (int) $row['id'];
}

// --- Seed menu items ---
$itemStmt = $server->prepare(
    'INSERT INTO foods (id, category_id, name, name_ru, description, description_ru, price, rating, weight, image, is_featured, badge, badge_ru, sort_order)
     VALUES (:id, :cat, :name, :name_ru, :desc, :desc_ru, :price, :rating, :weight, :image, :feat, :badge, :badge_ru, :sort)
     ON DUPLICATE KEY UPDATE
        category_id = VALUES(category_id), name = VALUES(name), name_ru = VALUES(name_ru),
        description = VALUES(description), description_ru = VALUES(description_ru),
        price = VALUES(price), rating = VALUES(rating), weight = VALUES(weight),
        image = VALUES(image), is_featured = VALUES(is_featured), badge = VALUES(badge),
        badge_ru = VALUES(badge_ru)'
);

foreach ($menuData['items'] as $item) {
    $catId = $catMap[$item['category']] ?? null;
    if (!$catId) {
        echo "  ! Категория ёфт нашуд: {$item['category']}\n";
        continue;
    }
    $ru = $menuI18n['items'][$item['id']] ?? [];
    $itemStmt->execute([
        ':id'      => $item['id'],
        ':cat'     => $catId,
        ':name'    => $item['name'],
        ':name_ru' => $ru['name'] ?? null,
        ':desc'    => $item['description'],
        ':desc_ru' => $ru['description'] ?? null,
        ':price'   => $item['price'],
        ':rating'  => $item['rating'] ?? null,
        ':weight'  => $item['weight'] ?? null,
        ':image'   => $item['image'],
        ':feat'    => $item['featured'] ? 1 : 0,
        ':badge'   => $item['badge'],
        ':badge_ru'=> $ru['badge'] ?? null,
        ':sort'    => $item['id'],
    ]);
}
echo "✓ Таомҳо: " . count($menuData['items']) . "\n";

// --- Seed settings ---
$settings = [
    'site_name'         => SITE_NAME,
    'site_tagline'      => SITE_TAGLINE,
    'site_phone'        => SITE_PHONE,
    'site_email'        => SITE_EMAIL,
    'site_address'      => SITE_ADDRESS,
    'site_hours'        => SITE_HOURS,
    'delivery_fee'      => (string) DELIVERY_FEE,
    'social_instagram'  => 'https://instagram.com/choykhona_sayoh',
    'social_telegram'   => 'https://t.me/choykhona_sayoh',
    'social_facebook'   => 'https://facebook.com/choykhona.sayoh',
];
$setStmt = $server->prepare(
    'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
);
foreach ($settings as $k => $v) {
    $setStmt->execute([':k' => $k, ':v' => $v]);
}
echo "✓ Танзимот сабт шуд\n";

// --- Seed gallery ---
$galleryData = require __DIR__ . '/../data/gallery.php';
$galStmt = $server->prepare(
    'INSERT INTO gallery (image, alt_text, category, is_large, sort_order)
     VALUES (:img, :alt, :cat, :large, :sort)'
);
$server->exec('DELETE FROM gallery');
$gi = 1;
foreach ($galleryData['images'] as $img) {
    $galStmt->execute([
        ':img'   => $img['src'],
        ':alt'   => $img['alt'],
        ':cat'   => $img['category'],
        ':large' => 0,
        ':sort'  => $gi++,
    ]);
}
echo "✓ Галерея: " . count($galleryData['images']) . "\n";

// --- Seed admin user ---
$adminPass = password_hash('admin123', PASSWORD_DEFAULT);
$server->prepare(
    'INSERT INTO admins (username, password_hash) VALUES (:u, :p)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)'
)->execute([':u' => 'admin', ':p' => $adminPass]);
echo "✓ Админ: admin / admin123\n";

// --- Test connection via db() ---
$pdo = db();
if ($pdo === null) {
    fwrite(STDERR, "ХАТО: db() баъд аз насб кор намекунад.\n");
    exit(1);
}

$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
echo "\n✓ Ҳама чиз омода аст!\n";
echo "  Ҷадвалҳо: " . implode(', ', $tables) . "\n";
echo "  Фармоиш: checkout.php\n";
echo "  Брон: booking.php\n";
echo "  Админ: /admin/login.php (admin / admin123)\n\n";
