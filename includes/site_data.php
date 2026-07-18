<?php
declare(strict_types=1);

if (defined('SAYOH_SITE_DATA_LOADED')) {
    return;
}
define('SAYOH_SITE_DATA_LOADED', true);

function siteSetting(string $key, ?string $default = null): string
{
    static $settings = null;

    if ($settings === null) {
        $settings = [];
        $pdo = db();
        if ($pdo) {
            try {
                $stmt = $pdo->prepare('SELECT setting_key, setting_value FROM settings');
                $stmt->execute();
                foreach ($stmt->fetchAll() as $row) {
                    $settings[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
                }
            } catch (Throwable) {
                $settings = [];
            }
        }
    }

    $defaults = [
        'site_name'        => SITE_NAME,
        'site_tagline'     => SITE_TAGLINE,
        'site_phone'       => SITE_PHONE,
        'site_email'       => SITE_EMAIL,
        'site_address'     => SITE_ADDRESS,
        'site_hours'       => SITE_HOURS,
        'delivery_fee'     => (string) DELIVERY_FEE,
        'site_logo'        => '',
        'social_instagram' => 'https://instagram.com',
        'social_telegram'  => 'https://t.me',
        'social_facebook'  => 'https://facebook.com',
    ];

    if ($default === null) {
        $default = $defaults[$key] ?? '';
    }

    $value = $settings[$key] ?? $default;
    return $value !== '' ? $value : $default;
}

function siteDeliveryFee(): float
{
    return (float) siteSetting('delivery_fee', (string) DELIVERY_FEE);
}

function categoryImagePath(string $slug): string
{
    static $map = null;
    if ($map === null) {
        $map = require __DIR__ . '/../data/category_images.php';
    }
    $info = $map[$slug] ?? null;
    if ($info === null) {
        return asset('images/placeholder-category.svg');
    }
    $local = __DIR__ . '/../assets/images/categories/' . $info['file'];
    if (is_file($local) && filesize($local) > 1000) {
        return '/assets/images/categories/' . $info['file'];
    }
    return $info['url'];
}

function mediaUrl(?string $url, string $type = 'food'): string
{
    if ($url !== null && $url !== '') {
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }
        return '/' . ltrim($url, '/');
    }

    return match ($type) {
        'category' => asset('images/placeholder-category.svg'),
        'gallery'  => asset('images/placeholder-gallery.svg'),
        default    => asset('images/placeholder-food.svg'),
    };
}

function applyMenuI18n(array $menu): array
{
    ensureLang();
    $i18n = require __DIR__ . '/../data/menu_i18n.php';

    foreach ($menu['categories'] as &$cat) {
        $ru = $i18n['categories'][$cat['id']] ?? '';
        $cat['name'] = localized($cat['name'], $ru);
    }
    unset($cat);

    foreach ($menu['items'] as &$item) {
        $ru = $i18n['items'][$item['id']] ?? [];
        $item['name'] = localized($item['name'], $ru['name'] ?? '');
        $item['description'] = localized($item['description'] ?? '', $ru['description'] ?? '');
        if (!empty($item['badge'])) {
            $item['badge'] = localized($item['badge'], $ru['badge'] ?? '');
        }
    }
    unset($item);

    return $menu;
}

function getMenuData(): array
{
    ensureLang();
    $pdo = db();
    if ($pdo === null) {
        return applyMenuI18n(require __DIR__ . '/../data/menu.php');
    }

    try {
        $stmt = $pdo->prepare(
            'SELECT slug, name, name_ru, icon FROM categories WHERE is_active = 1 ORDER BY sort_order, id'
        );
        $stmt->execute();
        $catRows = $stmt->fetchAll();

        $stmt = $pdo->prepare(
            'SELECT m.id, c.slug AS category, m.name, m.name_ru, m.description, m.description_ru,
                    m.price, m.rating, m.weight, m.image, m.is_featured AS featured, m.badge, m.badge_ru
             FROM foods m
             JOIN categories c ON c.id = m.category_id
             WHERE m.is_active = 1
             ORDER BY m.sort_order, m.id'
        );
        $stmt->execute();
        $itemRows = $stmt->fetchAll();

        if ($catRows === [] && $itemRows === []) {
            return applyMenuI18n(require __DIR__ . '/../data/menu.php');
        }

        $categories = [];
        foreach ($catRows as $row) {
            $categories[] = [
                'id'   => $row['slug'],
                'name' => localized($row['name'], $row['name_ru'] ?? ''),
                'icon' => $row['icon'] ?? '🍽️',
            ];
        }

        $items = [];
        foreach ($itemRows as $row) {
            $badge = $row['badge'] ?? null;
            if ($badge !== null && $badge !== '') {
                $badge = localized($badge, $row['badge_ru'] ?? '');
            }
            $items[] = [
                'id'          => (int) $row['id'],
                'category'    => $row['category'],
                'name'        => localized($row['name'], $row['name_ru'] ?? ''),
                'description' => localized($row['description'] ?? '', $row['description_ru'] ?? ''),
                'price'       => (float) $row['price'],
                'rating'      => $row['rating'] !== null ? (float) $row['rating'] : null,
                'weight'      => $row['weight'] ?? '',
                'image'       => mediaUrl($row['image']),
                'featured'    => (bool) $row['featured'],
                'badge'       => $badge,
            ];
        }

        return ['categories' => $categories, 'items' => $items];
    } catch (Throwable) {
        return applyMenuI18n(require __DIR__ . '/../data/menu.php');
    }
}

function getHomeData(): array
{
    ensureLang();
    $menu = getMenuData();
    $pdo = db();

    if ($pdo === null) {
        $home = require __DIR__ . '/../data/home.php';
        return applyHomeI18n($home, $menu);
    }

    try {
        $featured = [];
        foreach ($menu['items'] as $item) {
            if (!empty($item['featured'])) {
                $featured[] = [
                    'id'          => $item['id'],
                    'name'        => $item['name'],
                    'description' => $item['description'],
                    'price'       => $item['price'],
                    'image'       => $item['image'],
                ];
            }
        }

        if (count($featured) < 3) {
            $used = array_column($featured, 'id');
            foreach ($menu['items'] as $item) {
                if (count($featured) >= 3) {
                    break;
                }
                if (!in_array($item['id'], $used, true)) {
                    $featured[] = [
                        'id'          => $item['id'],
                        'name'        => $item['name'],
                        'description' => $item['description'],
                        'price'       => $item['price'],
                        'image'       => $item['image'],
                    ];
                    $used[] = $item['id'];
                }
            }
        }
        $featured = array_slice($featured, 0, 3);

        $stmt = $pdo->prepare(
            'SELECT slug, name, name_ru, image FROM categories WHERE is_active = 1 ORDER BY sort_order, id'
        );
        $stmt->execute();
        $catRows = $stmt->fetchAll();

        $categories = [];
        foreach ($catRows as $row) {
            $categories[] = [
                'id'    => $row['slug'],
                'name'  => localized($row['name'], $row['name_ru'] ?? ''),
                'image' => $row['image'] ? mediaUrl($row['image'], 'category') : categoryImagePath($row['slug']),
                'href'  => '/menu.php?cat=' . rawurlencode($row['slug']),
            ];
        }

        if ($featured === [] && $categories === []) {
            $home = require __DIR__ . '/../data/home.php';
            return applyHomeI18n($home, $menu);
        }

        return ['featured' => $featured, 'categories' => $categories];
    } catch (Throwable) {
        $home = require __DIR__ . '/../data/home.php';
        return applyHomeI18n($home, $menu);
    }
}

function applyHomeI18n(array $home, array $menu): array
{
    $byId = [];
    foreach ($menu['items'] as $item) {
        $byId[$item['id']] = $item;
    }
    foreach ($home['featured'] as &$dish) {
        if (isset($byId[$dish['id']])) {
            $dish['name'] = $byId[$dish['id']]['name'];
            $dish['description'] = $byId[$dish['id']]['description'];
        }
    }
    unset($dish);

    $catById = [];
    foreach ($menu['categories'] as $cat) {
        $catById[$cat['id']] = $cat['name'];
    }
    foreach ($home['categories'] as &$cat) {
        if (isset($catById[$cat['id']])) {
            $cat['name'] = $catById[$cat['id']];
        }
    }
    unset($cat);

    return $home;
}

function getGalleryData(): array
{
    ensureLang();
    $pdo = db();
    if ($pdo === null) {
        return applyGalleryI18n(require __DIR__ . '/../data/gallery.php');
    }

    try {
        $stmt = $pdo->prepare(
            'SELECT image, alt_text, alt_text_ru, category FROM gallery WHERE is_active = 1 ORDER BY sort_order, id'
        );
        $stmt->execute();
        $rows = $stmt->fetchAll();

        if ($rows === []) {
            return applyGalleryI18n(require __DIR__ . '/../data/gallery.php');
        }

        $i18n = require __DIR__ . '/../data/menu_i18n.php';
        $categoryMap = $i18n['gallery_cats'] ?? [];

        $usedCats = [];
        $images = [];
        foreach ($rows as $row) {
            $cat = $row['category'] ?: 'interior';
            $tjName = GALLERY_CAT_TJ[$cat] ?? $cat;
            $usedCats[$cat] = localized($tjName, $categoryMap[$cat] ?? '');
            $images[] = [
                'src'      => mediaUrl($row['image'], 'gallery'),
                'alt'      => localized($row['alt_text'] ?? '', $row['alt_text_ru'] ?? ''),
                'category' => $cat,
            ];
        }

        $categories = [];
        foreach ($usedCats as $id => $name) {
            $categories[] = ['id' => $id, 'name' => $name];
        }

        if ($categories === []) {
            $categories = [
                ['id' => 'interior', 'name' => localized('Интерьер', $categoryMap['interior'] ?? '')],
                ['id' => 'terrace',  'name' => localized('Айвон', $categoryMap['terrace'] ?? '')],
                ['id' => 'food',     'name' => localized('Хӯрокҳо', $categoryMap['food'] ?? '')],
                ['id' => 'drinks',   'name' => localized('Нӯшокиҳо', $categoryMap['drinks'] ?? '')],
            ];
        }

        return ['categories' => $categories, 'images' => $images];
    } catch (Throwable) {
        return applyGalleryI18n(require __DIR__ . '/../data/gallery.php');
    }
}

const GALLERY_CAT_TJ = [
    'interior' => 'Интерьер',
    'terrace'  => 'Айвон',
    'food'     => 'Хӯрокҳо',
    'drinks'   => 'Нӯшокиҳо',
];

function applyGalleryI18n(array $data): array
{
    $i18n = require __DIR__ . '/../data/menu_i18n.php';
    $categoryMap = $i18n['gallery_cats'] ?? [];

    if (!empty($data['categories'])) {
        foreach ($data['categories'] as &$cat) {
            $tj = GALLERY_CAT_TJ[$cat['id']] ?? $cat['name'];
            $cat['name'] = localized($tj, $categoryMap[$cat['id']] ?? '');
        }
        unset($cat);
    }

    return $data;
}
