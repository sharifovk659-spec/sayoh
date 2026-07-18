<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
if (!$id || !$pdo) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdminCsrf();
    $status = $_POST['status'] ?? 'new';
    if (isset(BOOKING_STATUSES[$status])) {
        $pdo->prepare('UPDATE bookings SET status = :s WHERE id = :id')->execute([':s' => $status, ':id' => $id]);
        flash('success', 'Статус навсозӣ шуд.');
        redirect('view.php?id=' . $id);
    }
}

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id');
$stmt->execute([':id' => $id]);
$b = $stmt->fetch();
if (!$b) { flash('error', 'Брон ёфт нашуд.'); redirect('index.php'); }

$adminPage = 'bookings';
$adminTitle = 'Брон #' . $id;
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="detail-grid">
    <div class="detail-item"><label>Ном</label><span><?= e($b['name']) ?></span></div>
    <div class="detail-item"><label>Телефон</label><span><?= e($b['phone']) ?></span></div>
    <div class="detail-item"><label>Сана</label><span><?= $b['reservation_date'] ? date('d.m.Y', strtotime($b['reservation_date'])) : '—' ?></span></div>
    <div class="detail-item"><label>Вақт</label><span><?= $b['reservation_time'] ? substr($b['reservation_time'], 0, 5) : '—' ?></span></div>
    <div class="detail-item"><label>Одамон</label><span><?= e($b['guests'] ?? '—') ?></span></div>
    <div class="detail-item"><label>Шӯъба</label><span><?= e($b['section'] ?? '—') ?></span></div>
</div>
<?php if ($b['message']): ?><p style="margin-bottom:20px"><strong>Шарҳ:</strong> <?= e($b['message']) ?></p><?php endif; ?>

<div class="admin-card">
    <form method="post">
        <?= csrfField(true) ?>
        <div class="form-group">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <?php foreach (BOOKING_STATUSES as $k => $l): ?>
                <option value="<?= $k ?>"<?= $b['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn--gold">Навсозӣ</button>
        <a href="index.php" class="btn btn--outline">Бозгашт</a>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
