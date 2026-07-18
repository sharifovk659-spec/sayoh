<?php
/** @var array|null $item */
?>
<div class="admin-card">
    <form method="post" enctype="multipart/form-data"<?= empty($item) ? ' action="index.php?action=new"' : '' ?>>
        <?= csrfField(true) ?>
        <div class="form-group">
            <label for="image">Сурат <?= empty($item) ? '*' : '' ?></label>
            <input type="file" id="image" name="image" accept="image/*"<?= empty($item) ? ' required' : '' ?>>
            <?php if (!empty($item['image'])): ?><img src="<?= e($item['image']) ?>" class="form-img-preview" alt=""><?php endif; ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="alt_text">Тавсиф</label>
                <input type="text" id="alt_text" name="alt_text" value="<?= e($item['alt_text'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="category">Категория</label>
                <select id="category" name="category">
                    <?php foreach (GALLERY_CATS as $k => $l): ?>
                    <option value="<?= $k ?>"<?= ($item['category'] ?? 'interior') === $k ? ' selected' : '' ?>><?= e($l) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="sort_order">Тартиб</label>
            <input type="number" name="sort_order" id="sort_order" value="<?= e((string)($item['sort_order'] ?? 0)) ?>">
        </div>
        <label class="form-check"><input type="checkbox" name="is_active" value="1"<?= ($item['is_active'] ?? 1) ? ' checked' : '' ?>> <?= e(__('active')) ?></label>
        <div class="admin-actions" style="margin-top:24px">
            <button type="submit" class="btn btn--gold">Сабт</button>
            <a href="index.php" class="btn btn--outline">Бекор</a>
        </div>
    </form>
</div>
