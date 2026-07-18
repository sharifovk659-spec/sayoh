<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$currentPage = 'home';
$pageTitle = __('site_name') . ' — ' . __('hero_subtitle');
$pageDescription = __('meta_default_desc');

$homeData = getHomeData();
$featured = $homeData['featured'];
$categories = $homeData['categories'];
$menuItems = getMenuData()['items'];

$categoryNames = [];
foreach ($categories as $cat) {
    $categoryNames[$cat['id']] = $cat['name'];
}

require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="hero__bg">
        <img src="https://images.unsplash.com/photo-1512058564366-18510be2db19?w=1920&q=80"
             alt="<?= e(__('site_name')) ?>"
             class="hero__img hero__img--zoom"
             fetchpriority="high">
        <div class="hero__overlay"></div>
    </div>

    <div class="container hero__layout">
        <div class="hero__content hero-animate">
            <h1 class="hero__title"><?= currentLang() === 'ru' ? 'Чайхана' : 'Чойхона' ?> <span class="text-gold">Саёҳ</span></h1>
            <p class="hero__subtitle"><?= e(__('hero_subtitle')) ?></p>
            <div class="hero__actions">
                <a href="/menu.php" class="btn btn--gold"><?= e(__('btn_view_menu')) ?></a>
                <a href="/booking.php" class="btn btn--outline"><?= e(__('btn_book_table')) ?></a>
            </div>
        </div>

        <div class="hero__float-card hero-animate" style="--delay: 0.2s">
            <div class="hero__float-item">
                <span class="hero__float-icon">⭐</span>
                <div>
                    <strong>4.9</strong>
                    <span><?= e(__('rating')) ?></span>
                </div>
            </div>
            <div class="hero__float-divider"></div>
            <div class="hero__float-item">
                <span class="hero__float-icon">👥</span>
                <div>
                    <strong>5000+</strong>
                    <span><?= e(__('happy_guests')) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section categories-section categories-section--below-hero" aria-label="<?= e(__('categories')) ?>">
    <div class="container">
        <div class="section__header categories-section__header fade-up">
            <span class="section__label"><?= e(__('choose')) ?></span>
            <h2 class="section__title"><?= e(__('categories')) ?></h2>
        </div>
    </div>

    <div class="categories-slider-wrap fade-up">
        <button type="button" class="categories-slider__arrow categories-slider__arrow--prev" id="catPrev" aria-label="<?= e(__('prev')) ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
        </button>

        <div class="categories-slider" id="catSlider">
            <div class="categories-slider__track" id="catTrack">
                <?php foreach ($categories as $cat): ?>
                <button type="button"
                        class="category-circle"
                        data-category="<?= e($cat['id']) ?>"
                        data-name="<?= e($cat['name']) ?>"
                        aria-expanded="false"
                        aria-controls="categoryPanel">
                    <span class="category-circle__img-wrap">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect fill='%23eee' width='100' height='100'/%3E%3C/svg%3E"
                             data-src="<?= e($cat['image']) ?>"
                             alt="<?= e($cat['name']) ?>"
                             class="lazy"
                             width="80"
                             height="80"
                             loading="lazy"
                             draggable="false">
                    </span>
                    <span class="category-circle__name"><?= e($cat['name']) ?></span>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="button" class="categories-slider__arrow categories-slider__arrow--next" id="catNext" aria-label="<?= e(__('next')) ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
    </div>

    <div class="categories-slider__dots" id="catDots" aria-hidden="true"></div>

    <div class="container category-panel-wrap">
        <div class="category-panel" id="categoryPanel" hidden>
            <div class="category-panel__box">
                <div class="category-panel__head">
                    <h3 class="category-panel__title" id="categoryPanelTitle"></h3>
                    <button type="button" class="category-panel__close" id="categoryPanelClose" aria-label="<?= e(__('close')) ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="popular-grid category-panel__grid" id="categoryPanelGrid">
                <?php foreach ($menuItems as $i => $dish): ?>
                <article class="popular-card category-panel__item"
                         data-category="<?= e($dish['category']) ?>"
                         data-id="<?= $dish['id'] ?>"
                         hidden>
                    <div class="popular-card__image">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%23f0f0f0' width='400' height='300'/%3E%3C/svg%3E"
                             data-src="<?= e($dish['image']) ?>"
                             alt="<?= e($dish['name']) ?>"
                             class="lazy"
                             width="400"
                             height="300"
                             loading="lazy">
                        <button type="button"
                                class="popular-card__fav js-fav-btn"
                                aria-label="<?= e(__('add_to_fav')) ?>"
                                data-id="<?= $dish['id'] ?>"
                                data-name="<?= e($dish['name']) ?>"
                                data-price="<?= $dish['price'] ?>"
                                data-image="<?= e($dish['image']) ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                        </button>
                    </div>
                    <div class="popular-card__body">
                        <h3 class="popular-card__name"><?= e($dish['name']) ?></h3>
                        <p class="popular-card__desc"><?= e($dish['description']) ?></p>
                        <div class="popular-card__footer">
                            <span class="popular-card__price"><?= $dish['price'] ?> <small><?= e(__('somoni')) ?></small></span>
                            <button type="button"
                                    class="popular-card__add js-cart-btn"
                                    aria-label="<?= e(__('add_to_cart')) ?>"
                                    data-id="<?= $dish['id'] ?>"
                                    data-name="<?= e($dish['name']) ?>"
                                    data-price="<?= $dish['price'] ?>"
                                    data-image="<?= e($dish['image']) ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <p class="category-panel__empty" id="categoryPanelEmpty" hidden><?= e(__('not_found')) ?></p>
            <div class="category-panel__action">
                <a href="/menu.php" class="btn btn--outline-dark" id="categoryPanelMore"><?= e(__('all_menu')) ?></a>
            </div>
            </div>
        </div>
    </div>
</section>

<section class="section popular-section">
    <div class="container">
        <div class="section__header fade-up">
            <span class="section__label"><?= e(__('our_taste')) ?></span>
            <h2 class="section__title"><?= e(__('popular_dishes')) ?></h2>
        </div>

        <div class="popular-grid">
            <?php foreach ($featured as $i => $dish): ?>
            <article class="popular-card fade-up" style="--delay: <?= $i * 0.08 ?>s" data-id="<?= $dish['id'] ?>">
                <div class="popular-card__image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%23f0f0f0' width='400' height='300'/%3E%3C/svg%3E"
                         data-src="<?= e($dish['image']) ?>"
                         alt="<?= e($dish['name']) ?>"
                         class="lazy"
                         width="400"
                         height="300"
                         loading="lazy">
                    <button type="button"
                            class="popular-card__fav js-fav-btn"
                            aria-label="<?= e(__('add_to_fav')) ?>"
                            data-id="<?= $dish['id'] ?>"
                            data-name="<?= e($dish['name']) ?>"
                            data-price="<?= $dish['price'] ?>"
                            data-image="<?= e($dish['image']) ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    </button>
                </div>
                <div class="popular-card__body">
                    <h3 class="popular-card__name"><?= e($dish['name']) ?></h3>
                    <p class="popular-card__desc"><?= e($dish['description']) ?></p>
                    <div class="popular-card__footer">
                        <span class="popular-card__price"><?= $dish['price'] ?> <small><?= e(__('somoni')) ?></small></span>
                        <button type="button"
                                class="popular-card__add js-cart-btn"
                                aria-label="<?= e(__('add_to_cart')) ?>"
                                data-id="<?= $dish['id'] ?>"
                                data-name="<?= e($dish['name']) ?>"
                                data-price="<?= $dish['price'] ?>"
                                data-image="<?= e($dish['image']) ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="section__action">
            <a href="/menu.php" class="btn btn--outline-dark"><?= e(__('all_menu')) ?></a>
        </div>
    </div>
</section>

<section class="section about-preview">
    <div class="container about-preview__inner">
        <div class="about-preview__image fade-up">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 700'%3E%3Crect fill='%23222' width='600' height='700'/%3E%3C/svg%3E"
                 data-src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800&q=80"
                 alt="<?= e(__('site_name')) ?>"
                 class="lazy"
                 width="600"
                 height="700"
                 loading="lazy">
            <div class="about-preview__frame"></div>
        </div>
        <div class="about-preview__content fade-up">
            <span class="section__label"><?= e(__('about_us')) ?></span>
            <h2 class="section__title"><?= e(__('hospitality_art')) ?></h2>
            <p><?= e(__('about_preview')) ?></p>
            <ul class="about-preview__stats">
                <li><strong>15+</strong><span><?= e(__('stat_years')) ?></span></li>
                <li><strong>50+</strong><span><?= e(__('stat_dishes')) ?></span></li>
                <li><strong>10k+</strong><span><?= e(__('stat_guests')) ?></span></li>
            </ul>
            <a href="/about.php" class="btn btn--outline-dark"><?= e(__('learn_more')) ?></a>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container cta__inner fade-up">
        <h2 class="cta__title"><?= e(__('cta_book_title')) ?></h2>
        <p class="cta__text"><?= e(__('cta_book_text')) ?></p>
        <a href="/booking.php" class="btn btn--gold btn--lg"><?= e(__('btn_book_table')) ?></a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
