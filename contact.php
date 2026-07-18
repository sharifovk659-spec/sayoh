<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/contact.php';

$currentPage = 'contact';
$pageTitle = __('contact_title') . ' — ' . __('site_name');
$pageDescription = __('contact_subtitle');

$formSent = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $formError = __('err_csrf');
    } else {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $phone === '') {
        $formError = __('err_name_phone');
    } else {
        $msgId = saveContactMessage($name, $phone, $message);
        if ($msgId) {
            $formSent = true;
        } else {
            $formError = __('err_contact_save');
        }
    }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--short">
    <div class="page-hero__bg">
        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1920&q=80"
             alt="<?= e(__('contact_title')) ?>"
             class="page-hero__img"
             fetchpriority="high">
        <div class="page-hero__overlay"></div>
    </div>
    <div class="container page-hero__content">
        <span class="section__label"><?= e(__('contact_hero_label')) ?></span>
        <h1 class="page-hero__title"><?= e(__('contact_title')) ?></h1>
        <p class="page-hero__desc"><?= e(__('contact_subtitle')) ?></p>
    </div>
</section>

<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-info">
            <h2 class="section__title"><?= e(__('contact_info')) ?></h2>
            <p><?= e(__('contact_intro')) ?></p>

            <div class="contact-cards">
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <h4><?= e(__('address')) ?></h4>
                        <p><?= e(siteSetting('site_address')) ?></p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    </div>
                    <div>
                        <h4><?= e(__('phone')) ?></h4>
                        <?php $contactPhone = siteSetting('site_phone'); ?>
                        <p><a href="tel:<?= preg_replace('/\s+/', '', $contactPhone) ?>"><?= e($contactPhone) ?></a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <h4><?= e(__('work_hours')) ?></h4>
                        <p><?= e(siteSetting('site_hours')) ?></p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <h4><?= e(__('email')) ?></h4>
                        <p><a href="mailto:<?= e(siteSetting('site_email')) ?>"><?= e(siteSetting('site_email')) ?></a></p>
                    </div>
                </div>
            </div>

            <div class="contact-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d10262.5!2d68.787!3d38.5598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzjCsDMzJzM1LjMiTiA2OMKwNDcnMTMuMiJF!5e0!3m2!1sru!2stj!4v1"
                        width="100%"
                        height="280"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="<?= e(__('contact_map_title')) ?>"></iframe>
            </div>
        </div>

        <div class="contact-form-wrap">
            <h2 class="section__title"><?= e(__('contact_send_title')) ?></h2>
            <p class="contact-form-desc"><?= e(__('contact_form_desc')) ?></p>

            <?php if ($formSent): ?>
            <div class="alert alert--success">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <p><?= e(__('contact_thanks')) ?></p>
            </div>
            <?php else: ?>

            <?php if ($formError): ?>
            <div class="alert alert--error"><?= e($formError) ?></div>
            <?php endif; ?>

            <form class="contact-form" method="post" action="/contact.php" novalidate>
                <?= csrfField() ?>
                <div class="form-group">
                    <label for="name"><?= e(__('name')) ?> *</label>
                    <input type="text" id="name" name="name" required placeholder="<?= e(__('full_name')) ?>">
                </div>
                <div class="form-group">
                    <label for="phone"><?= e(__('phone')) ?> *</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+992 90 000 00 00">
                </div>
                <div class="form-group">
                    <label for="message"><?= e(__('message')) ?></label>
                    <textarea id="message" name="message" rows="4" placeholder="<?= e(__('message_ph')) ?>"></textarea>
                </div>
                <button type="submit" class="btn btn--gold btn--full"><?= e(__('send')) ?></button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
