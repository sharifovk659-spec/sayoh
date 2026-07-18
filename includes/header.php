<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

csrfToken(false);
initLang();

$currentPage = $currentPage ?? 'home';
$pageTitle = $pageTitle ?? siteSetting('site_name');
$pageDescription = $pageDescription ?? __('meta_default_desc');
$pageKeywords = $pageKeywords ?? __('meta_keywords');

$navItems = [
    'home'    => ['href' => '/',              'label' => __('nav_home')],
    'menu'    => ['href' => '/menu.php',      'label' => __('nav_menu')],
    'gallery' => ['href' => '/gallery.php',   'label' => __('nav_gallery')],
    'booking' => ['href' => '/booking.php',   'label' => __('nav_booking')],
    'contact' => ['href' => '/contact.php',   'label' => __('nav_contact')],
];

$ogLocale = currentLang() === 'ru' ? 'ru_RU' : 'tg_TJ';
?>
<!DOCTYPE html>
<html lang="<?= htmlLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="keywords" content="<?= e($pageKeywords) ?>">
    <meta name="author" content="<?= e(siteSetting('site_name')) ?>">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= e($ogLocale) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= asset('images/favicon.svg') ?>">
</head>
<body class="page-<?= e($currentPage) ?>">

<div class="site-shell">

<header class="header<?= $currentPage !== 'home' ? ' header--solid' : '' ?>" id="header">
    <div class="container header__inner">
        <?php $siteLogo = siteSetting('site_logo'); ?>
        <a href="/" class="logo<?= $siteLogo ? ' logo--image' : '' ?>" aria-label="<?= e(siteSetting('site_name')) ?>">
            <?php if ($siteLogo): ?>
            <img src="<?= e(mediaUrl($siteLogo)) ?>" alt="<?= e(siteSetting('site_name')) ?>" class="logo__img" height="48">
            <?php else: ?>
            <span class="logo__icon">☽</span>
            <span class="logo__text">
                <span class="logo__name">Саёҳ</span>
                <span class="logo__tagline"><?= currentLang() === 'ru' ? 'Чайхана' : 'Чойхона' ?></span>
            </span>
            <?php endif; ?>
        </a>

        <nav class="nav" id="nav" aria-label="<?= e(__('nav_main')) ?>">
            <ul class="nav__list">
                <?php foreach ($navItems as $key => $item): ?>
                <li>
                    <a href="<?= e($item['href']) ?>"
                       class="nav__link<?= $currentPage === $key ? ' nav__link--active' : '' ?>">
                        <?= e($item['label']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header__actions">
            <div class="lang-switcher" role="group" aria-label="<?= e(__('lang_switch')) ?>">
                <a href="<?= e(langUrl('tj')) ?>" class="lang-switcher__btn<?= currentLang() === 'tj' ? ' lang-switcher__btn--active' : '' ?>" hreflang="tg">ТОҶ</a>
                <a href="<?= e(langUrl('ru')) ?>" class="lang-switcher__btn<?= currentLang() === 'ru' ? ' lang-switcher__btn--active' : '' ?>" hreflang="ru">РУС</a>
            </div>

            <a href="/favorites.php" class="header__icon-btn" aria-label="<?= e(__('favorites')) ?>" id="favBtn">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                </svg>
                <span class="header__badge" id="favBadge" hidden>0</span>
            </a>

            <a href="/cart.php" class="header__icon-btn" aria-label="<?= e(__('cart')) ?>" id="cartBtn">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
                <span class="header__badge" id="cartBadge" hidden>0</span>
            </a>

            <button class="burger" id="burger" type="button" aria-label="<?= e(__('menu_toggle')) ?>" aria-expanded="false" aria-controls="nav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
    <div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>
</header>

<main class="main">
