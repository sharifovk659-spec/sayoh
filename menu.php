<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$currentPage = 'menu';
$pageTitle = __('menu_title') . ' — ' . __('site_name');
$pageDescription = __('menu_subtitle');

$menuData = getMenuData();
$categories = $menuData['categories'];
$items = $menuData['items'];
$activeCategory = preg_replace('/[^a-z_]/', '', $_GET['cat'] ?? 'all') ?: 'all';

require __DIR__ . '/includes/header.php';
?>

<div class="menu-page">
    <div class="container menu-page__inner">
        <header class="menu-page__header">
            <h1 class="menu-page__title"><?= e(__('menu_title')) ?></h1>
            <p class="menu-page__subtitle"><?= e(__('menu_subtitle')) ?></p>
        </header>

        <div class="menu-toolbar">
            <div class="menu-toolbar__search-wrap">
                <svg class="menu-toolbar__search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="search"
                       id="menuSearch"
                       class="menu-toolbar__search"
                       placeholder="<?= e(__('search')) ?>"
                       autocomplete="off"
                       aria-label="<?= e(__('search')) ?>">
            </div>
            <button type="button" class="menu-toolbar__filter-btn" id="filterToggle" aria-expanded="false" aria-controls="menuCategories">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="10" y1="18" x2="14" y2="18"/>
                </svg>
                <?= e(__('filter')) ?>
            </button>
        </div>

        <div class="menu-categories" id="menuCategories">
            <div class="menu-categories__pills" id="menuFilter" data-active="<?= e($activeCategory) ?>">
                <button type="button"
                        class="menu-pill<?= $activeCategory === 'all' ? ' menu-pill--active' : '' ?>"
                        data-category="all"><?= e(__('all')) ?></button>
                <?php foreach ($categories as $cat): ?>
                <button type="button"
                        class="menu-pill<?= $activeCategory === $cat['id'] ? ' menu-pill--active' : '' ?>"
                        data-category="<?= e($cat['id']) ?>">
                    <?= e($cat['name']) ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <p class="menu-empty" id="menuEmpty" hidden><?= e(__('not_found')) ?></p>

        <div class="menu-grid" id="menuGrid">
            <?php foreach ($items as $item):
                $searchText = mb_strtolower($item['name'] . ' ' . $item['description'], 'UTF-8');
            ?>
            <article class="menu-item"
                     data-id="<?= $item['id'] ?>"
                     data-category="<?= e($item['category']) ?>"
                     data-search="<?= e($searchText) ?>">
                <div class="menu-item__image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%23f5f0e8' width='400' height='300'/%3E%3C/svg%3E"
                         data-src="<?= e($item['image']) ?>"
                         alt="<?= e($item['name']) ?>"
                         class="lazy"
                         width="400"
                         height="300"
                         loading="lazy">
                    <?php if (!empty($item['badge'])): ?>
                    <span class="menu-item__badge"><?= e($item['badge']) ?></span>
                    <?php endif; ?>
                    <button type="button"
                            class="menu-item__fav js-fav-btn"
                            aria-label="<?= e(__('add_to_fav')) ?>"
                            data-id="<?= $item['id'] ?>"
                            data-name="<?= e($item['name']) ?>"
                            data-price="<?= $item['price'] ?>"
                            data-image="<?= e($item['image']) ?>"
                            data-rating="<?= $item['rating'] ?? '' ?>"
                            data-weight="<?= e($item['weight'] ?? '') ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    </button>
                </div>
                <div class="menu-item__body">
                    <h3 class="menu-item__name"><?= e($item['name']) ?></h3>
                    <div class="menu-item__meta">
                        <span class="menu-item__rating">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <?= $item['rating'] ?>
                        </span>
                        <span class="menu-item__weight"><?= e($item['weight']) ?></span>
                    </div>
                    <div class="menu-item__footer">
                        <span class="menu-item__price"><?= $item['price'] ?> <small><?= e(__('somoni')) ?></small></span>
                        <button type="button"
                                class="menu-item__cart js-cart-btn"
                                data-id="<?= $item['id'] ?>"
                                data-name="<?= e($item['name']) ?>"
                                data-price="<?= $item['price'] ?>"
                                data-image="<?= e($item['image']) ?>">
                            <?= e(__('to_cart')) ?>
                        </button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
