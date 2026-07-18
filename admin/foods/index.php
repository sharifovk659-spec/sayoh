<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$items = [];
if ($pdo) {
    $stmt = $pdo->prepare(
        'SELECT m.*, c.name AS category_name FROM foods m
         JOIN categories c ON c.id = m.category_id
         ORDER BY m.sort_order, m.id'
    );
    $stmt->execute();
    $items = $stmt->fetchAll();
}

$adminPage = 'foods';
$adminTitle = __('foods');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-toolbar">
    <p class="admin-empty" style="padding:0;text-align:left;margin:0">Ҳамагӣ: <?= count($items) ?> таом</p>
    <a href="edit.php" class="btn btn--gold">+ <?= e(__('add_new')) ?></a>
</div>

<div class="admin-card" style="padding:0;overflow:hidden">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Расм</th>
                    <th>Ном</th>
                    <th>Категория</th>
                    <th>Нарх</th>
                    <th>Грамм</th>
                    <th>Рейтинг</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php if ($item['image']): ?><img src="<?= e($item['image']) ?>" alt=""><?php else: ?>—<?php endif; ?></td>
                    <td><strong><?= e($item['name']) ?></strong></td>
                    <td><?= e($item['category_name']) ?></td>
                    <td><?= $item['price'] ?> с.</td>
                    <td><?= e($item['weight'] ?? '—') ?></td>
                    <td><?= $item['rating'] ?? '—' ?></td>
                    <td><?= $item['is_active'] ? '<span class="badge badge--accepted">' . e(__('active')) . '</span>' : '<span class="badge badge--cancelled">' . e(__('inactive')) . '</span>' ?></td>
                    <td class="admin-actions" style="margin:0">
                        <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn--sm btn--outline">Тағйир</a>
                        <a href="delete.php?id=<?= $item['id'] ?>" class="btn btn--sm btn--danger" onclick="return confirm('Нест кардан?')">×</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
