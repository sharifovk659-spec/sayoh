<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();
if ($id && $pdo) {
    $cnt = $pdo->prepare('SELECT COUNT(*) FROM foods WHERE category_id = :id');
    $cnt->execute([':id' => $id]);
    if ((int)$cnt->fetchColumn() > 0) {
        flash('error', 'Категорияро нест кардан мумкин нест — таомҳо вуҷуд доранд.');
    } else {
        $stmt = $pdo->prepare('SELECT image FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            deleteUpload($row['image']);
        }
        $pdo->prepare('DELETE FROM categories WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Категория нест шуд.');
    }
}
redirect('index.php');
