<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$id = (int) ($_GET['id'] ?? 0);
$pdo = db();

if ($id && $pdo) {
    $stmt = $pdo->prepare('SELECT image FROM foods WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        deleteUpload($row['image']);
        $pdo->prepare('DELETE FROM foods WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Таом нест карда шуд.');
    }
}
redirect('index.php');
