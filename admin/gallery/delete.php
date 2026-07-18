<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
if ($id && $pdo) {
    $stmt = $pdo->prepare('SELECT image FROM gallery WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        deleteUpload($row['image']);
        $pdo->prepare('DELETE FROM gallery WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Сурат нест карда шуд.');
    }
}
redirect('index.php');
