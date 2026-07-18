<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
$cat = null;

if ($id && $pdo) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $cat = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    requireAdminCsrf();
    $name = trim($_POST['name'] ?? '');
    $nameRu = trim($_POST['name_ru'] ?? '');
    $icon = trim($_POST['icon'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($name);
    $sort = (int) ($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $image = $cat['image'] ?? null;

    if (!empty($_FILES['image']['name'])) {
        $up = uploadImage($_FILES['image'], 'categories');
        if ($up) {
            deleteUpload($image);
            $image = $up;
        } else {
            flash('error', 'Сурат бор нашуд. Формати JPG, PNG, WEBP ё GIF, ҳаҷм то 5MB.');
            redirect($id ? 'edit.php?id=' . $id : 'edit.php');
        }
    }

    if ($name === '') {
        flash('error', 'Ном ҳатмӣ аст.');
    } elseif ($id) {
        $pdo->prepare('UPDATE categories SET slug=:s, name=:n, name_ru=:nr, icon=:i, image=:img, sort_order=:sort, is_active=:a WHERE id=:id')
            ->execute([':s'=>$slug,':n'=>$name,':nr'=>$nameRu?:null,':i'=>$icon?:null,':img'=>$image,':sort'=>$sort,':a'=>$isActive,':id'=>$id]);
        flash('success', 'Категория навсозӣ шуд.');
        redirect('index.php');
    } else {
        $pdo->prepare('INSERT INTO categories (slug, name, name_ru, icon, image, sort_order, is_active) VALUES (:s,:n,:nr,:i,:img,:sort,:a)')
            ->execute([':s'=>$slug,':n'=>$name,':nr'=>$nameRu?:null,':i'=>$icon?:null,':img'=>$image,':sort'=>$sort,':a'=>$isActive]);
        flash('success', 'Категория илова шуд.');
        redirect('index.php');
    }
}

$adminPage = 'categories';
$adminTitle = $id ? __('edit_category') : __('new_category');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-card">
    <form method="post" enctype="multipart/form-data">
        <?= csrfField(true) ?>
        <div class="form-row">
            <div class="form-group">
                <label for="name"><?= e(__('name')) ?> (ТОҶ) *</label>
                <input type="text" id="name" name="name" required value="<?= e($cat['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="name_ru"><?= e(__('name')) ?> (РУС)</label>
                <input type="text" id="name_ru" name="name_ru" value="<?= e($cat['name_ru'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="icon">Icon (emoji)</label>
                <input type="text" id="icon" name="icon" placeholder="🍚" value="<?= e($cat['icon'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="<?= e($cat['slug'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="sort_order">Тартиб</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e((string)($cat['sort_order'] ?? 0)) ?>">
            </div>
        </div>
        <div class="form-group">
            <label for="image">Сурат</label>
            <input type="file" id="image" name="image" accept="image/*">
            <?php if (!empty($cat['image'])): ?><img src="<?= e($cat['image']) ?>" class="form-img-preview" alt=""><?php endif; ?>
        </div>
        <label class="form-check"><input type="checkbox" name="is_active" value="1"<?= ($cat['is_active'] ?? 1) ? ' checked' : '' ?>> <?= e(__('active')) ?></label>
        <div class="admin-actions" style="margin-top:24px">
            <button type="submit" class="btn btn--gold">Сабт</button>
            <a href="index.php" class="btn btn--outline">Бекор</a>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
