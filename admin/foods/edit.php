<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/bootstrap.php';
requireAuth();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
$item = null;
$categories = [];
if ($pdo) {
    $stmt = $pdo->prepare('SELECT id, name, name_ru FROM categories WHERE is_active = 1 ORDER BY sort_order');
    $stmt->execute();
    $categories = $stmt->fetchAll();
}

if ($id && $pdo) {
    $stmt = $pdo->prepare('SELECT * FROM foods WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('error', 'Таом ёфт нашуд.');
        redirect('index.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    requireAdminCsrf();
    $name = trim($_POST['name'] ?? '');
    $nameRu = trim($_POST['name_ru'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $price = (float) ($_POST['price'] ?? 0);
    $weight = trim($_POST['weight'] ?? '');
    $rating = $_POST['rating'] !== '' ? (float) $_POST['rating'] : null;
    $description = trim($_POST['description'] ?? '');
    $descriptionRu = trim($_POST['description_ru'] ?? '');
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $badge = trim($_POST['badge'] ?? '') ?: null;
    $badgeRu = trim($_POST['badge_ru'] ?? '') ?: null;
    $image = $item['image'] ?? null;

    if (!empty($_FILES['image']['name'])) {
        $uploaded = uploadImage($_FILES['image'], 'foods');
        if ($uploaded) {
            deleteUpload($image);
            $image = $uploaded;
        } else {
            flash('error', 'Сурат бор нашуд. Формати JPG, PNG, WEBP ё GIF, ҳаҷм то 5MB.');
            redirect($id ? 'edit.php?id=' . $id : 'edit.php');
        }
    }

    if ($name === '' || $categoryId === 0 || $price <= 0) {
        flash('error', 'Ном, категория ва нарх ҳатмӣ аст.');
    } else {
        if ($id) {
            $stmt = $pdo->prepare(
                'UPDATE foods SET category_id=:cat, name=:name, name_ru=:name_ru, description=:desc, description_ru=:desc_ru,
                 price=:price, rating=:rating, weight=:weight, image=:image, is_featured=:feat, badge=:badge, badge_ru=:badge_ru,
                 is_active=:active WHERE id=:id'
            );
            $stmt->execute([
                ':cat' => $categoryId, ':name' => $name, ':name_ru' => $nameRu ?: null,
                ':desc' => $description, ':desc_ru' => $descriptionRu ?: null,
                ':price' => $price, ':rating' => $rating, ':weight' => $weight ?: null,
                ':image' => $image, ':feat' => $isFeatured, ':badge' => $badge, ':badge_ru' => $badgeRu,
                ':active' => $isActive, ':id' => $id,
            ]);
            flash('success', 'Таом навсозӣ шуд.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO foods (category_id, name, name_ru, description, description_ru, price, rating, weight, image, is_featured, badge, badge_ru, is_active)
                 VALUES (:cat, :name, :name_ru, :desc, :desc_ru, :price, :rating, :weight, :image, :feat, :badge, :badge_ru, :active)'
            );
            $stmt->execute([
                ':cat' => $categoryId, ':name' => $name, ':name_ru' => $nameRu ?: null,
                ':desc' => $description, ':desc_ru' => $descriptionRu ?: null,
                ':price' => $price, ':rating' => $rating, ':weight' => $weight ?: null,
                ':image' => $image, ':feat' => $isFeatured, ':badge' => $badge, ':badge_ru' => $badgeRu,
                ':active' => $isActive,
            ]);
            flash('success', 'Таом илова шуд.');
        }
        redirect('index.php');
    }
}

$adminPage = 'foods';
$adminTitle = $id ? __('edit_food') : __('new_food');
require dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-card">
    <form method="post" enctype="multipart/form-data">
        <?= csrfField(true) ?>
        <div class="form-row">
            <div class="form-group">
                <label for="name"><?= e(__('name')) ?> (ТОҶ) *</label>
                <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? $_POST['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="name_ru"><?= e(__('name')) ?> (РУС)</label>
                <input type="text" id="name_ru" name="name_ru" value="<?= e($item['name_ru'] ?? $_POST['name_ru'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="category_id"><?= e(__('categories')) ?> *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Интихоб...</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"<?= ($item['category_id'] ?? $_POST['category_id'] ?? '') == $c['id'] ? ' selected' : '' ?>><?= e(localized($c['name'], $c['name_ru'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="price">Нарх (сомонӣ) *</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required value="<?= e((string)($item['price'] ?? $_POST['price'] ?? '')) ?>">
            </div>
            <div class="form-group">
                <label for="weight">Грамм / ҳаҷм</label>
                <input type="text" id="weight" name="weight" placeholder="450 г" value="<?= e($item['weight'] ?? $_POST['weight'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="rating">Рейтинг</label>
                <input type="number" id="rating" name="rating" step="0.1" min="0" max="5" value="<?= e((string)($item['rating'] ?? $_POST['rating'] ?? '')) ?>">
            </div>
            <div class="form-group">
                <label for="badge"><?= e(__('featured')) ?> (ТОҶ)</label>
                <input type="text" id="badge" name="badge" placeholder="<?= e(__('featured')) ?>" value="<?= e($item['badge'] ?? $_POST['badge'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="badge_ru"><?= e(__('featured')) ?> (РУС)</label>
                <input type="text" id="badge_ru" name="badge_ru" value="<?= e($item['badge_ru'] ?? $_POST['badge_ru'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label for="description"><?= e(__('comment')) ?> (ТОҶ)</label>
            <textarea id="description" name="description" rows="3"><?= e($item['description'] ?? $_POST['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="description_ru"><?= e(__('comment')) ?> (РУС)</label>
            <textarea id="description_ru" name="description_ru" rows="3"><?= e($item['description_ru'] ?? $_POST['description_ru'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="image"><?= e(__('image')) ?></label>
            <input type="file" id="image" name="image" accept="image/*">
            <?php if (!empty($item['image'])): ?>
            <img src="<?= e($item['image']) ?>" alt="" class="form-img-preview">
            <?php endif; ?>
        </div>
        <div class="form-row">
            <label class="form-check"><input type="checkbox" name="is_active" value="1"<?= ($item['is_active'] ?? 1) ? ' checked' : '' ?>> <?= e(__('active')) ?></label>
            <label class="form-check"><input type="checkbox" name="is_featured" value="1"<?= ($item['is_featured'] ?? 0) ? ' checked' : '' ?>> <?= e(__('featured')) ?></label>
        </div>
        <div class="admin-actions" style="margin-top:24px">
            <button type="submit" class="btn btn--gold">Сабт кардан</button>
            <a href="index.php" class="btn btn--outline">Бекор</a>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
