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
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    requireAdminCsrf();
    $alt = trim($_POST['alt_text'] ?? '');
    $category = $_POST['category'] ?? 'interior';
    $sort = (int) ($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $image = $item['image'] ?? null;
    $showNewForm = false;

    if (!empty($_FILES['image']['name'])) {
        $up = uploadImage($_FILES['image'], 'gallery');
        if ($up) {
            deleteUpload($image);
            $image = $up;
        } elseif (!$id) {
            flash('error', 'Сурат бор нашуд. Формати JPG, PNG, WEBP ё GIF, ҳаҷм то 5MB.');
            $showNewForm = true;
        } else {
            flash('error', 'Сурат бор нашуд. Формати JPG, PNG, WEBP ё GIF, ҳаҷм то 5MB.');
        }
    }

    if (!$showNewForm) {
        if (!$image && !$id) {
            flash('error', 'Сурат ҳатмӣ аст.');
            $showNewForm = true;
        } else {
            if ($id) {
                $pdo->prepare('UPDATE gallery SET image=:img, alt_text=:alt, category=:cat, sort_order=:sort, is_active=:a WHERE id=:id')
                    ->execute([':img'=>$image,':alt'=>$alt,':cat'=>$category,':sort'=>$sort,':a'=>$isActive,':id'=>$id]);
                flash('success', 'Сурат навсозӣ шуд.');
            } else {
                $pdo->prepare('INSERT INTO gallery (image, alt_text, category, sort_order, is_active) VALUES (:img,:alt,:cat,:sort,:a)')
                    ->execute([':img'=>$image,':alt'=>$alt,':cat'=>$category,':sort'=>$sort,':a'=>$isActive]);
                flash('success', 'Сурат илова шуд.');
            }
            redirect('index.php');
        }
    }

    if ($showNewForm) {
        $adminPage = 'gallery';
        $adminTitle = 'Сурат илова';
        require dirname(__DIR__) . '/includes/header.php';
        include __DIR__ . '/_form.php';
        require dirname(__DIR__) . '/includes/footer.php';
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'new') {
    $adminPage = 'gallery';
    $adminTitle = 'Сурат илова';
    require dirname(__DIR__) . '/includes/header.php';
    include __DIR__ . '/_form.php';
    require dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$items = [];
if ($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM gallery ORDER BY sort_order, id DESC');
    $stmt->execute();
    $items = $stmt->fetchAll();
}

$adminPage = 'gallery';
$adminTitle = __('gallery');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-toolbar">
    <span><?= count($items) ?> сурат</span>
    <a href="index.php?action=new" class="btn btn--gold">+ <?= e(__('upload')) ?></a>
</div>

<div class="admin-card" style="padding:0;overflow:hidden">
    <table class="admin-table">
        <thead><tr><th>Расм</th><th>Alt</th><th>Категория</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($items as $g): ?>
            <tr>
                <td><img src="<?= e($g['image']) ?>" alt=""></td>
                <td><?= e($g['alt_text'] ?? '') ?></td>
                <td><?= e(GALLERY_CATS[$g['category']] ?? $g['category']) ?></td>
                <td class="admin-actions" style="margin:0">
                    <a href="edit.php?id=<?= $g['id'] ?>" class="btn btn--sm btn--outline">Тағйир</a>
                    <a href="delete.php?id=<?= $g['id'] ?>" class="btn btn--sm btn--danger" onclick="return confirm('Нест?')">×</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
