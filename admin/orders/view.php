<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
if (!$id || !$pdo) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdminCsrf();
    $status = $_POST['status'] ?? 'new';
    if (isset(ORDER_STATUSES[$status])) {
        $pdo->prepare('UPDATE orders SET status = :s WHERE id = :id')->execute([':s' => $status, ':id' => $id]);
        flash('success', 'Статус навсозӣ шуд.');
        redirect('view.php?id=' . $id);
    }
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
$stmt->execute([':id' => $id]);
$order = $stmt->fetch();
if (!$order) {
    flash('error', 'Фармоиш ёфт нашуд.');
    redirect('index.php');
}

$items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = :id');
$items->execute([':id' => $id]);
$items = $items->fetchAll();

$adminPage = 'orders';
$adminTitle = 'Фармоиш #' . $id;
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="detail-grid">
    <div class="detail-item"><label>Мизоҷ</label><span><?= e($order['name']) ?></span></div>
    <div class="detail-item"><label>Телефон</label><span><?= e($order['phone']) ?></span></div>
    <div class="detail-item"><label>Суроға</label><span><?= e($order['address']) ?></span></div>
    <div class="detail-item"><label>Пардохт</label><span><?= $order['payment_method'] === 'cash' ? 'Нақд' : 'Корт' ?></span></div>
    <div class="detail-item"><label>Ҷамъ</label><span><?= $order['total'] ?> сомонӣ</span></div>
    <div class="detail-item"><label>Сана</label><span><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></span></div>
</div>

<?php if ($order['comment']): ?>
<p style="margin-bottom:20px"><strong>Шарҳ:</strong> <?= e($order['comment']) ?></p>
<?php endif; ?>

<div class="admin-card">
    <h3 style="margin-bottom:16px">Маҳсулотҳо</h3>
    <table class="admin-table">
        <thead><tr><th>Таом</th><th>Миқдор</th><th>Нарх</th><th>Ҷамъ</th></tr></thead>
        <tbody>
            <?php foreach ($items as $i): ?>
            <tr>
                <td><?= e($i['name']) ?></td>
                <td><?= $i['qty'] ?></td>
                <td><?= $i['price'] ?> с.</td>
                <td><?= $i['price'] * $i['qty'] ?> с.</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3">Ҳамагӣ</td><td><?= $order['subtotal'] ?> с.</td></tr>
            <tr><td colspan="3">Доставка</td><td><?= $order['delivery_fee'] ?> с.</td></tr>
            <tr><td colspan="3"><strong>Ҷамъ</strong></td><td><strong><?= $order['total'] ?> с.</strong></td></tr>
        </tfoot>
    </table>
</div>

<div class="admin-card">
    <form method="post">
        <?= csrfField(true) ?>
        <div class="form-group">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <?php foreach (ORDER_STATUSES as $key => $label): ?>
                <option value="<?= $key ?>"<?= normalizeOrderStatus($order['status']) === $key ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn--gold">Навсозӣ кардан</button>
        <a href="index.php" class="btn btn--outline">Бозгашт</a>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
