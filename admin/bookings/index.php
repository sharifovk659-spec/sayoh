<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM bookings ORDER BY created_at DESC');
$stmt->execute();
$bookings = $pdo ? $stmt->fetchAll() : [];

$adminPage = 'bookings';
$adminTitle = __('bookings');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-card" style="padding:0;overflow:hidden">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th><th>Ном</th><th>Телефон</th><th>Сана</th><th>Вақт</th><th>Одамон</th><th>Статус</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td>#<?= $b['id'] ?></td>
                <td><?= e($b['name']) ?></td>
                <td><?= e($b['phone']) ?></td>
                <td><?= $b['reservation_date'] ? date('d.m.Y', strtotime($b['reservation_date'])) : '—' ?></td>
                <td><?= $b['reservation_time'] ? substr($b['reservation_time'], 0, 5) : '—' ?></td>
                <td><?= e($b['guests'] ?? '—') ?></td>
                <td><span class="badge badge--<?= e($b['status']) ?>"><?= e(BOOKING_STATUSES[$b['status']] ?? $b['status']) ?></span></td>
                <td><a href="view.php?id=<?= $b['id'] ?>" class="btn btn--sm btn--outline">Кушодан</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
