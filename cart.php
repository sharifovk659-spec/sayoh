<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$currentPage = 'cart';
$pageTitle = __('cart_title') . ' — ' . __('site_name');
$pageDescription = __('cart_subtitle');

require __DIR__ . '/includes/header.php';
?>

<div class="cart-page">
    <div class="container cart-page__inner">
        <header class="cart-page__header">
            <h1 class="cart-page__title"><?= e(__('cart_title')) ?></h1>
            <p class="cart-page__subtitle"><?= e(__('cart_subtitle')) ?></p>
        </header>

        <div class="cart-empty" id="cartEmpty">
            <div class="empty-state__icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            </div>
            <h2 class="empty-state__title"><?= e(__('cart_empty')) ?></h2>
            <p class="empty-state__text"><?= e(__('cart_empty_text')) ?></p>
            <a href="/menu.php" class="btn btn--gold"><?= e(__('to_menu')) ?></a>
        </div>

        <div class="cart-layout" id="cartLayout" hidden>
            <div class="cart-list" id="cartList"></div>

            <aside class="cart-summary">
                <h2 class="cart-summary__title"><?= e(__('summary')) ?></h2>
                <div class="cart-summary__rows">
                    <div class="cart-summary__row">
                        <span><?= e(__('subtotal')) ?></span>
                        <span id="cartSubtotal">0 <?= e(__('somoni')) ?></span>
                    </div>
                    <div class="cart-summary__row">
                        <span><?= e(__('delivery')) ?></span>
                        <span id="cartDelivery"><?= siteDeliveryFee() ?> <?= e(__('somoni')) ?></span>
                    </div>
                    <div class="cart-summary__row cart-summary__row--total">
                        <span><?= e(__('total_with_del')) ?></span>
                        <span id="cartTotal">0 <?= e(__('somoni')) ?></span>
                    </div>
                </div>
                <a href="/checkout.php" class="btn btn--gold btn--full" id="cartOrderBtn"><?= e(__('place_order')) ?></a>
                <a href="/menu.php" class="btn btn--outline-dark btn--full cart-summary__continue"><?= e(__('continue_shop')) ?></a>
            </aside>
        </div>

        <div class="cart-benefits">
            <div class="cart-benefit">
                <span class="cart-benefit__icon">🍽️</span>
                <span class="cart-benefit__text"><?= e(__('best_taste')) ?></span>
            </div>
            <div class="cart-benefit">
                <span class="cart-benefit__icon">🌿</span>
                <span class="cart-benefit__text"><?= e(__('fresh_products')) ?></span>
            </div>
            <div class="cart-benefit">
                <span class="cart-benefit__icon">🚀</span>
                <span class="cart-benefit__text"><?= e(__('fast_delivery')) ?></span>
            </div>
            <div class="cart-benefit">
                <span class="cart-benefit__icon">✅</span>
                <span class="cart-benefit__text"><?= e(__('quality_100')) ?></span>
            </div>
        </div>
    </div>
</div>

<script>
    window.SAYOH_DELIVERY = <?= siteDeliveryFee() ?>;
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
