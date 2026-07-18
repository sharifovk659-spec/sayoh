<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

csrfToken(true);
initLang();

if (isLoggedIn()) {
    redirect('/admin/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf(true)) {
        $error = __('err_csrf');
    } else {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === '' || $pass === '') {
        $error = __('enter_login');
    } elseif (db() === null) {
        $error = __('db_error');
    } elseif (loginAdmin($user, $pass)) {
        redirect('/admin/dashboard.php');
    } else {
        $error = __('wrong_login');
    }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(__('enter')) ?> — <?= e(__('admin_panel')) ?> | <?= e(SITE_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin/assets/css/admin.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-card__head">
            <span class="login-card__icon">☽</span>
            <h1>Саёҳ Admin</h1>
            <p><?= e(__('admin_login')) ?></p>
        </div>
        <div class="login-lang-switch">
            <a href="<?= e(langUrl('tj')) ?>" class="<?= currentLang() === 'tj' ? 'active' : '' ?>">ТОҶ</a>
            <a href="<?= e(langUrl('ru')) ?>" class="<?= currentLang() === 'ru' ? 'active' : '' ?>">РУС</a>
        </div>
        <?php if ($error): ?>
        <div class="admin-alert admin-alert--error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" class="login-form">
            <?= csrfField(true) ?>
            <div class="form-group">
                <label for="username"><?= e(__('login')) ?></label>
                <input type="text" id="username" name="username" required autofocus autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password"><?= e(__('password')) ?></label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn--gold btn--full"><?= e(__('enter')) ?></button>
        </form>
    </div>
</body>
</html>
