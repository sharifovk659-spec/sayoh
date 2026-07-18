<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$items = [];
if ($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM categories ORDER BY sort_order');
    $stmt->execute();
    $items = $stmt->fetchAll();
}

$adminPage = 'categories';
$adminTitle = __('categories');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-toolbar">
    <span>Ҳамагӣ: <?= count($items) ?></span>
    <a href="edit.php" class="btn btn--gold">+ <?= e(__('add_new')) ?></a>
</div>

<?php if (!$items): ?>
<div class="admin-card">
    <p class="admin-empty"><?= e(__('not_found')) ?></p>
</div>
<?php else: ?>
<div class="admin-cat-grid">
    <?php foreach ($items as $c): ?>
    <?php
        $img = !empty($c['image'])
            ? mediaUrl($c['image'], 'category')
            : categoryImagePath($c['slug']);
    ?>
    <article class="admin-cat-card<?= $c['is_active'] ? '' : ' admin-cat-card--inactive' ?>">
        <div class="admin-cat-card__img">
            <img src="<?= e($img) ?>" alt="<?= e($c['name']) ?>" loading="lazy" width="320" height="200">
            <?php if (!empty($c['icon'])): ?>
            <span class="admin-cat-card__icon"><?= e($c['icon']) ?></span>
            <?php endif; ?>
        </div>
        <div class="admin-cat-card__body">
            <h3 class="admin-cat-card__name"><?= e(localized($c['name'], $c['name_ru'] ?? '')) ?></h3>
            <p class="admin-cat-card__slug"><?= e($c['slug']) ?></p>
            <span class="admin-cat-card__status badge badge--<?= $c['is_active'] ? 'delivered' : 'cancelled' ?>">
                <?= $c['is_active'] ? e(__('active')) : e(__('inactive')) ?>
            </span>
        </div>
        <div class="admin-cat-card__actions">
            <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn--sm btn--outline"><?= e(__('edit')) ?></a>
            <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn--sm btn--danger" onclick="return confirm('Нест кардан?')">×</a>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
