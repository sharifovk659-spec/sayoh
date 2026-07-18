<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$currentPage = 'favorites';
$pageTitle = __('fav_title') . ' — ' . __('site_name');
$pageDescription = __('fav_subtitle');

$menuCatalog = [];
foreach (getMenuData()['items'] as $item) {
    $menuCatalog[(string) $item['id']] = [
        'id'          => $item['id'],
        'name'        => $item['name'],
        'description' => $item['description'],
        'price'       => $item['price'],
        'rating'      => $item['rating'],
        'weight'      => $item['weight'],
        'image'       => $item['image'],
    ];
}

require __DIR__ . '/includes/header.php';
?>

<div class="favorites-page">
    <div class="container favorites-page__inner">
        <header class="favorites-page__header">
            <div class="favorites-page__title-row">
                <h1 class="favorites-page__title"><?= e(__('fav_title')) ?></h1>
                <span class="favorites-page__count" id="favPageCount" hidden>0</span>
            </div>
            <p class="favorites-page__subtitle"><?= e(__('fav_subtitle')) ?></p>
        </header>

        <div class="favorites-empty" id="favEmpty">
            <div class="favorites-empty__icon" aria-hidden="true">
                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                </svg>
            </div>
            <h2 class="favorites-empty__title"><?= e(__('fav_empty')) ?></h2>
            <p class="favorites-empty__text"><?= e(__('fav_empty_text')) ?></p>
            <a href="/menu.php" class="btn btn--gold"><?= e(__('to_menu')) ?></a>
        </div>

        <div class="favorites-layout" id="favLayout" hidden>
            <div class="favorites-grid" id="favGrid"></div>

            <aside class="favorites-aside">
                <div class="favorites-aside__card">
                    <h2 class="favorites-aside__title"><?= e(__('fav_summary')) ?></h2>
                    <p class="favorites-aside__count"><strong id="favAsideCount">0</strong> <?= e(__('fav_total')) ?></p>
                    <a href="/menu.php" class="btn btn--outline-dark btn--full"><?= e(__('btn_view_menu')) ?></a>
                    <button type="button" class="btn btn--ghost btn--full" id="favClearAll"><?= e(__('fav_clear')) ?></button>
                </div>
                <div class="favorites-tip">
                    <span class="favorites-tip__icon">💡</span>
                    <p><?= e(__('fav_tip')) ?></p>
                </div>
            </aside>
        </div>
    </div>
</div>

<script>
    window.SAYOH_MENU = <?= json_encode($menuCatalog, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
