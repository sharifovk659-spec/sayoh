<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$currentPage = 'gallery';
$pageTitle = __('gallery_title') . ' — ' . __('site_name');
$pageDescription = __('gallery_subtitle');

$galleryData = getGalleryData();
$categories = $galleryData['categories'];
$images = $galleryData['images'];
$perPage = 9;

require __DIR__ . '/includes/header.php';
?>

<div class="gallery-page">
    <div class="container gallery-page__inner">
        <header class="gallery-page__header">
            <h1 class="gallery-page__title"><?= e(__('gallery_title')) ?></h1>
            <p class="gallery-page__subtitle"><?= e(__('gallery_subtitle')) ?></p>
        </header>

        <div class="gallery-page__filters" id="galleryFilters">
            <button type="button" class="gallery-pill gallery-pill--active" data-category="all"><?= e(__('all')) ?></button>
            <?php foreach ($categories as $cat): ?>
            <button type="button" class="gallery-pill" data-category="<?= e($cat['id']) ?>">
                <?= e($cat['name']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="gallery-page__grid" id="gallery">
            <?php foreach ($images as $i => $img): ?>
            <div class="gallery-card<?= $i >= $perPage ? ' gallery-card--more' : '' ?>"
                 data-category="<?= e($img['category']) ?>"
                 data-index="<?= $i ?>"
                 <?= $i >= $perPage ? 'hidden' : '' ?>>
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%23f0f0f0' width='400' height='300'/%3E%3C/svg%3E"
                     data-src="<?= e($img['src']) ?>"
                     alt="<?= e($img['alt']) ?>"
                     class="lazy gallery-card__img"
                     width="400"
                     height="300"
                     loading="lazy">
                <div class="gallery-card__zoom" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <p class="gallery-page__empty" id="galleryEmpty" hidden><?= e(__('gallery_empty')) ?></p>

        <div class="gallery-page__more-wrap" id="galleryMoreWrap">
            <button type="button" class="btn btn--outline-dark" id="galleryLoadMore"><?= e(__('load_more')) ?></button>
        </div>
    </div>
</div>

<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox__close" id="lightboxClose" aria-label="<?= e(__('close')) ?>">&times;</button>
    <button class="lightbox__nav lightbox__nav--prev" id="lightboxPrev" aria-label="<?= e(__('prev')) ?>">&#8249;</button>
    <button class="lightbox__nav lightbox__nav--next" id="lightboxNext" aria-label="<?= e(__('next')) ?>">&#8250;</button>
    <div class="lightbox__content">
        <img src="" alt="" id="lightboxImg">
        <p class="lightbox__caption" id="lightboxCaption"></p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
