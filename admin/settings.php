<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
requireAuth();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    requireAdminCsrf();
    $keys = [
        'site_name', 'site_tagline', 'site_phone', 'site_email',
        'site_address', 'site_hours', 'delivery_fee',
        'social_instagram', 'social_telegram', 'social_facebook',
    ];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            setSetting($key, trim($_POST[$key]));
        }
    }

    if (!empty($_FILES['site_logo']['name'])) {
        $old = getSetting('site_logo');
        $up = uploadImage($_FILES['site_logo'], 'settings');
        if ($up) {
            deleteUpload($old);
            setSetting('site_logo', $up);
            flash('success', 'Танзимот сабт шуд.');
        } else {
            flash('error', 'Логотип бор нашуд. Формати JPG, PNG, WEBP ё GIF, ҳаҷм то 5MB.');
        }
    } else {
        flash('success', 'Танзимот сабт шуд.');
    }

    redirect('settings.php');
}

$adminPage = 'settings';
$adminTitle = __('settings');
require __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <form method="post" enctype="multipart/form-data">
        <?= csrfField(true) ?>
        <h3 style="margin-bottom:20px">Умумӣ</h3>
        <div class="form-group">
            <label for="site_logo">Логотип</label>
            <input type="file" id="site_logo" name="site_logo" accept="image/*">
            <?php $logo = getSetting('site_logo'); if ($logo): ?>
            <img src="<?= e($logo) ?>" class="form-img-preview" alt="Logo">
            <?php endif; ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="site_name">Номи сайт</label>
                <input type="text" id="site_name" name="site_name" value="<?= e(getSetting('site_name', SITE_NAME)) ?>">
            </div>
            <div class="form-group">
                <label for="site_tagline">Шиор</label>
                <input type="text" id="site_tagline" name="site_tagline" value="<?= e(getSetting('site_tagline', SITE_TAGLINE)) ?>">
            </div>
        </div>

        <h3 style="margin:28px 0 20px">Тамос</h3>
        <div class="form-row">
            <div class="form-group">
                <label for="site_phone">Телефон</label>
                <input type="text" id="site_phone" name="site_phone" value="<?= e(getSetting('site_phone', SITE_PHONE)) ?>">
            </div>
            <div class="form-group">
                <label for="site_email"><?= e(__('email')) ?></label>
                <input type="email" id="site_email" name="site_email" value="<?= e(getSetting('site_email', SITE_EMAIL)) ?>">
            </div>
        </div>
        <div class="form-group">
            <label for="site_address">Суроға</label>
            <input type="text" id="site_address" name="site_address" value="<?= e(getSetting('site_address', SITE_ADDRESS)) ?>">
        </div>
        <div class="form-group">
            <label for="site_hours">Соатҳои корӣ</label>
            <input type="text" id="site_hours" name="site_hours" value="<?= e(getSetting('site_hours', SITE_HOURS)) ?>">
        </div>
        <div class="form-group">
            <label for="delivery_fee">Нархи доставка (сомонӣ)</label>
            <input type="number" id="delivery_fee" name="delivery_fee" value="<?= e(getSetting('delivery_fee', (string) DELIVERY_FEE)) ?>">
        </div>

        <h3 style="margin:28px 0 20px">Шабакаҳои иҷтимоӣ</h3>
        <div class="form-group">
            <label for="social_instagram">Instagram</label>
            <input type="url" id="social_instagram" name="social_instagram" placeholder="https://instagram.com/..." value="<?= e(getSetting('social_instagram')) ?>">
        </div>
        <div class="form-group">
            <label for="social_telegram">Telegram</label>
            <input type="url" id="social_telegram" name="social_telegram" placeholder="https://t.me/..." value="<?= e(getSetting('social_telegram')) ?>">
        </div>
        <div class="form-group">
            <label for="social_facebook">Facebook</label>
            <input type="url" id="social_facebook" name="social_facebook" placeholder="https://facebook.com/..." value="<?= e(getSetting('social_facebook')) ?>">
        </div>

        <button type="submit" class="btn btn--gold">Сабт кардан</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
