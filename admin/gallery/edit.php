<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
$item = null;
if ($id && $pdo) {
    $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('error', 'Сурат ёфт нашуд.');
        redirect('index.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    requireAdminCsrf();
    $alt = trim($_POST['alt_text'] ?? '');
    $category = $_POST['category'] ?? 'interior';
    $sort = (int) ($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $image = $item['image'] ?? null;

    $uploadFailed = false;

    if (!empty($_FILES['image']['name'])) {
        $up = uploadImage($_FILES['image'], 'gallery');
        if ($up) {
            deleteUpload($image);
            $image = $up;
        } else {
            flash('error', 'Сурат бор нашуд. Формати JPG, PNG, WEBP ё GIF, ҳаҷм то 5MB.');
            $uploadFailed = true;
        }
    }

    if (!$uploadFailed) {
        if (!$image) {
            flash('error', 'Сурат ҳатмӣ аст.');
        } else {
            $pdo->prepare('UPDATE gallery SET image=:img, alt_text=:alt, category=:cat, sort_order=:sort, is_active=:a WHERE id=:id')
                ->execute([':img' => $image, ':alt' => $alt, ':cat' => $category, ':sort' => $sort, ':a' => $isActive, ':id' => $id]);
            flash('success', 'Сурат навсозӣ шуд.');
            redirect('index.php');
        }
    }
}

$adminPage = 'gallery';
$adminTitle = 'Тағйири сурат';
require dirname(__DIR__) . '/includes/header.php';
include __DIR__ . '/_form.php';
require dirname(__DIR__) . '/includes/footer.php';
