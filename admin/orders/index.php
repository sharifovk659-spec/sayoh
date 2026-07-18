<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$orders = [];
if ($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM orders ORDER BY created_at DESC');
    $stmt->execute();
    $orders = $stmt->fetchAll();
}

$adminPage = 'orders';
$adminTitle = __('orders');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-card" style="padding:0;overflow:hidden">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Мизоҷ</th>
                <th>Телефон</th>
                <th>Суроға</th>
                <th>Ҷамъ</th>
                <th>Статус</th>
                <th>Сана</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td><?= e($o['name']) ?></td>
                <td><?= e($o['phone']) ?></td>
                <td><?= e(mb_strlen($o['address']) > 40 ? mb_substr($o['address'], 0, 40) . '…' : $o['address']) ?></td>
                <td><?= $o['total'] ?> с.</td>
                <td><span class="badge badge--<?= e(normalizeOrderStatus($o['status'])) ?>"><?= e(orderStatusLabel($o['status'])) ?></span></td>
                <td><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
                <td><a href="view.php?id=<?= $o['id'] ?>" class="btn btn--sm btn--outline">Кушодан</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
