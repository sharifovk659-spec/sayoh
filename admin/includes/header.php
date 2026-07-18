<?php
declare(strict_types=1);
$adminPage = $adminPage ?? 'dashboard';
$adminTitle = $adminTitle ?? __('admin_panel');
csrfToken(true);
initLang();
?>
<!DOCTYPE html>
<html lang="<?= htmlLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($adminTitle) ?> — <?= e(__('admin_panel')) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin/assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-wrap">
    <aside class="admin-sidebar" id="sidebar">
        <a href="/admin/dashboard.php" class="admin-logo">
            <span class="admin-logo__icon">☽</span>
            <span>Саёҳ Admin</span>
        </a>
        <nav class="admin-nav">
            <a href="/admin/dashboard.php" class="admin-nav__link<?= $adminPage === 'dashboard' ? ' active' : '' ?>">📊 <?= e(__('dashboard')) ?></a>
            <a href="/admin/foods/index.php" class="admin-nav__link<?= $adminPage === 'foods' ? ' active' : '' ?>">🍽️ <?= e(__('foods')) ?></a>
            <a href="/admin/categories/index.php" class="admin-nav__link<?= $adminPage === 'categories' ? ' active' : '' ?>">📁 <?= e(__('categories')) ?></a>
            <a href="/admin/orders/index.php" class="admin-nav__link<?= $adminPage === 'orders' ? ' active' : '' ?>">🛒 <?= e(__('orders')) ?></a>
            <a href="/admin/bookings/index.php" class="admin-nav__link<?= $adminPage === 'bookings' ? ' active' : '' ?>">📅 <?= e(__('bookings')) ?></a>
            <a href="/admin/gallery/index.php" class="admin-nav__link<?= $adminPage === 'gallery' ? ' active' : '' ?>">🖼️ <?= e(__('gallery')) ?></a>
            <a href="/admin/settings.php" class="admin-nav__link<?= $adminPage === 'settings' ? ' active' : '' ?>">⚙️ <?= e(__('settings')) ?></a>
        </nav>
        <div class="admin-sidebar__foot">
            <div class="admin-lang-switch">
                <a href="<?= e(langUrl('tj')) ?>" class="<?= currentLang() === 'tj' ? 'active' : '' ?>">ТОҶ</a>
                <a href="<?= e(langUrl('ru')) ?>" class="<?= currentLang() === 'ru' ? 'active' : '' ?>">РУС</a>
            </div>
            <a href="/" target="_blank" class="admin-nav__link">🌐 <?= e(__('site')) ?></a>
            <a href="/admin/logout.php" class="admin-nav__link admin-nav__link--danger">🚪 <?= e(__('logout')) ?></a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="admin-burger" id="adminBurger" aria-label="<?= e(__('menu_toggle')) ?>">☰</button>
            <h1 class="admin-topbar__title"><?= e($adminTitle) ?></h1>
            <span class="admin-topbar__user"><?= e(adminUser()) ?></span>
        </header>
        <div class="admin-content">
            <?php $flash = getFlash(); if ($flash): ?>
            <div class="admin-alert admin-alert--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
