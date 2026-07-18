<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/order.php';

$currentPage = 'checkout';
$pageTitle = __('checkout_title') . ' — ' . __('site_name');
$pageDescription = __('checkout_subtitle');

$formError = '';
$orderId = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $formError = __('err_csrf');
    } else {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $payment = $_POST['payment'] ?? 'cash';
    $cartJson = $_POST['cart_data'] ?? '[]';

    $cart = json_decode($cartJson, true);

    if ($name === '' || $phone === '' || $address === '') {
        $formError = __('err_checkout');
    } elseif (!is_array($cart) || $cart === []) {
        $formError = __('err_cart_empty');
    } else {
        $items = [];
        foreach ($cart as $row) {
            if (empty($row['name']) || !isset($row['price'])) {
                continue;
            }
            $items[] = [
                'id'    => $row['id'] ?? 0,
                'name'  => (string) $row['name'],
                'price' => (float) $row['price'],
                'qty'   => max(1, (int) ($row['qty'] ?? 1)),
            ];
        }

        if ($items === []) {
            $formError = __('err_cart_invalid');
        } else {
            $orderId = saveOrder([
                'name'    => $name,
                'phone'   => $phone,
                'address' => $address,
                'comment' => $comment,
                'payment' => $payment,
            ], $items, siteDeliveryFee());

            if ($orderId) {
                header('Location: /checkout.php?success=1&order_id=' . $orderId);
                exit;
            }
            $formError = __('err_save');
        }
    }
    }
}

if (isset($_GET['success']) && isset($_GET['order_id'])) {
    $success = true;
    $orderId = (int) $_GET['order_id'];
}

require __DIR__ . '/includes/header.php';
?>

<div class="checkout-page">
    <div class="container checkout-page__inner">

        <?php if ($success && $orderId): ?>
        <div class="checkout-success" id="checkoutSuccess">
            <div class="checkout-success__icon">
                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <h1 class="checkout-success__title"><?= e(__('order_success')) ?></h1>
            <p class="checkout-success__text"><?= e(__('order_number')) ?>: <strong>#<?= $orderId ?></strong></p>
            <p class="checkout-success__desc"><?= e(__('order_thanks')) ?></p>
            <div class="checkout-success__actions">
                <a href="/" class="btn btn--gold"><?= e(__('to_home')) ?></a>
                <a href="/menu.php" class="btn btn--outline-dark"><?= e(__('to_menu')) ?></a>
            </div>
        </div>

        <?php else: ?>

        <header class="checkout-page__header">
            <h1 class="checkout-page__title"><?= e(__('checkout_title')) ?></h1>
            <p class="checkout-page__subtitle"><?= e(__('checkout_subtitle')) ?></p>
        </header>

        <?php if ($formError): ?>
        <div class="alert alert--error checkout-page__alert"><?= e($formError) ?></div>
        <?php endif; ?>

        <div class="checkout-layout" id="checkoutLayout">
            <form class="checkout-form" id="checkoutForm" method="post" action="/checkout.php" novalidate>
                <?= csrfField() ?>
                <h2 class="checkout-form__heading"><?= e(__('delivery_info')) ?></h2>

                <div class="form-group">
                    <label for="name"><?= e(__('name')) ?> *</label>
                    <input type="text" id="name" name="name" required placeholder="<?= e(__('full_name')) ?>"
                           value="<?= e($_POST['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="phone"><?= e(__('phone')) ?> *</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+992 90 000 00 00"
                           value="<?= e($_POST['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="address"><?= e(__('address')) ?> *</label>
                    <textarea id="address" name="address" rows="2" required placeholder="<?= e(__('delivery_address')) ?>"><?= e($_POST['address'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="comment"><?= e(__('comment')) ?></label>
                    <textarea id="comment" name="comment" rows="3" placeholder="<?= e(__('optional_note')) ?>"><?= e($_POST['comment'] ?? '') ?></textarea>
                </div>

                <h2 class="checkout-form__heading"><?= e(__('payment_method')) ?></h2>
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment" value="cash" checked>
                        <span class="payment-option__box">
                            <span class="payment-option__icon">💵</span>
                            <span class="payment-option__text">
                                <strong><?= e(__('pay_cash')) ?></strong>
                                <small><?= e(__('pay_cash_sub')) ?></small>
                            </span>
                        </span>
                    </label>
                    <label class="payment-option payment-option--disabled">
                        <input type="radio" name="payment" value="card" disabled>
                        <span class="payment-option__box">
                            <span class="payment-option__icon">💳</span>
                            <span class="payment-option__text">
                                <strong><?= e(__('pay_card')) ?></strong>
                                <small><?= e(__('pay_card_sub')) ?></small>
                            </span>
                        </span>
                    </label>
                </div>

                <input type="hidden" name="cart_data" id="cartData" value="">

                <button type="submit" class="btn btn--gold btn--full btn--lg checkout-form__submit">
                    <?= e(__('confirm_order')) ?>
                </button>
            </form>

            <aside class="checkout-summary" id="checkoutSummary">
                <h2 class="checkout-summary__title"><?= e(__('order_summary')) ?></h2>
                <div class="checkout-summary__items" id="checkoutItems"></div>
                <div class="checkout-summary__rows">
                    <div class="checkout-summary__row">
                        <span><?= e(__('subtotal')) ?></span>
                        <span id="checkoutSubtotal">0 <?= e(__('somoni')) ?></span>
                    </div>
                    <div class="checkout-summary__row">
                        <span><?= e(__('delivery')) ?></span>
                        <span><?= siteDeliveryFee() ?> <?= e(__('somoni')) ?></span>
                    </div>
                    <div class="checkout-summary__row checkout-summary__row--total">
                        <span><?= e(__('total')) ?></span>
                        <span id="checkoutTotal">0 <?= e(__('somoni')) ?></span>
                    </div>
                </div>
            </aside>
        </div>

        <div class="checkout-empty" id="checkoutEmpty" hidden>
            <div class="empty-state__icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            </div>
            <h2 class="empty-state__title"><?= e(__('cart_empty')) ?></h2>
            <p class="empty-state__text"><?= e(__('checkout_empty_text')) ?></p>
            <a href="/menu.php" class="btn btn--gold"><?= e(__('to_menu')) ?></a>
        </div>

        <?php endif; ?>
    </div>
</div>

<script>
    window.SAYOH_DELIVERY = <?= siteDeliveryFee() ?>;
    window.SAYOH_CHECKOUT_SUCCESS = <?= $success ? 'true' : 'false' ?>;
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
