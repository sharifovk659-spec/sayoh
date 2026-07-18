<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
requireAuth();

$pdo = db();
$stats = [
    'orders'   => 0,
    'bookings' => 0,
    'foods'    => 0,
];
$recentOrders = [];

if ($pdo) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders');
    $stmt->execute();
    $stats['orders'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM bookings');
    $stmt->execute();
    $stats['bookings'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM foods');
    $stmt->execute();
    $stats['foods'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare(
        'SELECT id, name, phone, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 8'
    );
    $stmt->execute();
    $recentOrders = $stmt->fetchAll();
}

$adminPage = 'dashboard';
$adminTitle = __('dashboard');
require __DIR__ . '/includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-card__label"><?= e(__('orders')) ?></span>
        <span class="stat-card__value"><?= $stats['orders'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-card__label"><?= e(__('bookings')) ?></span>
        <span class="stat-card__value"><?= $stats['bookings'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-card__label"><?= e(__('foods')) ?></span>
        <span class="stat-card__value"><?= $stats['foods'] ?></span>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card__head">
        <h2><?= e(__('recent_orders')) ?></h2>
        <a href="/admin/orders/index.php" class="btn btn--sm"><?= e(__('all')) ?></a>
    </div>
    <?php if (!$recentOrders): ?>
    <p class="admin-empty"><?= e(__('no_orders')) ?></p>
    <?php else: ?>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th><?= e(__('customer')) ?></th>
                    <th><?= e(__('phone')) ?></th>
                    <th><?= e(__('total')) ?></th>
                    <th><?= e(__('status')) ?></th>
                    <th><?= e(__('date')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><a href="/admin/orders/view.php?id=<?= $o['id'] ?>">#<?= $o['id'] ?></a></td>
                    <td><?= e($o['name']) ?></td>
                    <td><?= e($o['phone']) ?></td>
                    <td><?= $o['total'] ?> с.</td>
                    <td><span class="badge badge--<?= e(normalizeOrderStatus($o['status'])) ?>"><?= e(orderStatusLabel($o['status'])) ?></span></td>
                    <td><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
