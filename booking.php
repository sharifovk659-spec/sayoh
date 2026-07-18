<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/booking.php';

$currentPage = 'booking';
$pageTitle = __('booking_title') . ' — ' . __('site_name');
$pageDescription = __('booking_subtitle');

$formSent = false;
$formError = '';
$bookingId = null;

$sections = [
    'main'    => __('section_main'),
    'terrace' => __('section_terrace'),
    'vip'     => __('section_vip'),
    'family'  => __('section_family'),
];

$guestOptions = [
    '1-2'   => __('guests_1_2'),
    '3-4'   => __('guests_3_4'),
    '5-8'   => __('guests_5_8'),
    '9-15'  => __('guests_9_15'),
    '16+'   => __('guests_16'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $formError = __('err_csrf');
    } else {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $guests = trim($_POST['guests'] ?? '');
    $section = trim($_POST['section'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($name === '' || $phone === '') {
        $formError = __('err_name_phone');
    } elseif ($date === '' || $time === '') {
        $formError = __('err_booking_date');
    } elseif ($guests === '') {
        $formError = __('err_guests');
    } else {
        $bookingId = saveReservation([
            'name'    => $name,
            'phone'   => $phone,
            'date'    => $date,
            'time'    => $time,
            'guests'  => $guests,
            'section' => $sections[$section] ?? $section,
            'comment' => $comment,
        ]);

        if ($bookingId) {
            $formSent = true;
        } else {
            $formError = __('booking_err_phone');
        }
    }
    }
}

$old = [
    'name'    => e($_POST['name'] ?? ''),
    'phone'   => e($_POST['phone'] ?? ''),
    'date'    => e($_POST['date'] ?? ''),
    'time'    => e($_POST['time'] ?? ''),
    'guests'  => e($_POST['guests'] ?? ''),
    'section' => e($_POST['section'] ?? ''),
    'comment' => e($_POST['comment'] ?? ''),
];

require __DIR__ . '/includes/header.php';
?>

<div class="booking-page">
    <div class="container booking-page__inner">
        <header class="booking-page__header">
            <h1 class="booking-page__title"><?= e(__('booking_title')) ?></h1>
            <p class="booking-page__subtitle"><?= e(__('booking_subtitle')) ?></p>
        </header>

        <div class="booking-layout">
            <div class="booking-form-panel">
                <?php if ($formSent && $bookingId): ?>
                <div class="booking-success">
                    <div class="booking-success__icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h2 class="booking-success__title"><?= e(__('booking_success')) ?></h2>
                    <p class="booking-success__text"><?= e(__('booking_number')) ?>: <strong>#<?= $bookingId ?></strong></p>
                    <p class="booking-success__desc"><?= e(__('booking_confirm')) ?></p>
                    <a href="/" class="btn btn--gold"><?= e(__('to_home')) ?></a>
                </div>
                <?php else: ?>

                <?php if ($formError): ?>
                <div class="alert alert--error"><?= e($formError) ?></div>
                <?php endif; ?>

                <form class="booking-form" id="bookingForm" method="post" action="/booking.php" novalidate>
                    <?= csrfField() ?>
                    <div class="form-group">
                        <label for="name"><?= e(__('name')) ?> *</label>
                        <input type="text" id="name" name="name" required placeholder="<?= e(__('full_name')) ?>" value="<?= $old['name'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone"><?= e(__('phone')) ?> *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="+992 90 000 00 00" value="<?= $old['phone'] ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date"><?= e(__('date')) ?> *</label>
                            <input type="date" id="date" name="date" required value="<?= $old['date'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="time"><?= e(__('time')) ?> *</label>
                            <input type="time" id="time" name="time" required value="<?= $old['time'] ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="guests"><?= e(__('guests')) ?> *</label>
                            <select id="guests" name="guests" required>
                                <option value=""><?= e(__('select')) ?></option>
                                <?php foreach ($guestOptions as $val => $label): ?>
                                <option value="<?= e($val) ?>"<?= $old['guests'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="section"><?= e(__('section')) ?></label>
                            <select id="section" name="section">
                                <option value=""><?= e(__('select')) ?></option>
                                <?php foreach ($sections as $key => $label): ?>
                                <option value="<?= e($key) ?>"<?= $old['section'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="comment"><?= e(__('comment')) ?></label>
                        <textarea id="comment" name="comment" rows="4" placeholder="<?= e(__('booking_note_ph')) ?>"><?= $old['comment'] ?></textarea>
                    </div>
                    <button type="submit" class="btn btn--gold btn--full btn--lg"><?= e(__('btn_book_table')) ?></button>
                </form>
                <?php endif; ?>
            </div>

            <div class="booking-visual">
                <div class="booking-visual__image">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=900&q=80"
                         alt="<?= e(__('site_name')) ?>"
                         width="600"
                         height="750"
                         loading="lazy">
                </div>
                <div class="booking-visual__card">
                    <span class="booking-visual__label"><?= e(__('site_name')) ?></span>
                    <p class="booking-visual__text"><?= e(__('booking_info')) ?></p>
                    <ul class="booking-visual__list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <?= e(__('booking_hours')) ?>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <?= e(__('booking_call')) ?>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <?= e(siteSetting('site_address')) ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
