<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$currentPage = 'about';
$pageTitle = __('about_title') . ' — ' . __('site_name');
$pageDescription = __('about_since');

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--short">
    <div class="page-hero__bg">
        <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1920&q=80"
             alt="<?= e(__('site_name')) ?>"
             class="page-hero__img"
             fetchpriority="high">
        <div class="page-hero__overlay"></div>
    </div>
    <div class="container page-hero__content">
        <span class="section__label"><?= e(__('about_history')) ?></span>
        <h1 class="page-hero__title"><?= e(__('about_title')) ?></h1>
        <p class="page-hero__desc"><?= e(__('about_since')) ?></p>
    </div>
</section>

<section class="section">
    <div class="container about-story">
        <div class="about-story__content">
            <h2 class="section__title"><?= e(__('our_journey')) ?></h2>
            <p><?= e(__('about_p1')) ?></p>
            <p><?= e(__('about_p2')) ?></p>
            <p><?= e(__('about_p3')) ?></p>
        </div>
        <div class="about-story__image">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 500'%3E%3Crect fill='%23222' width='600' height='500'/%3E%3C/svg%3E"
                 data-src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80"
                 alt="<?= e(__('site_name')) ?>"
                 class="lazy"
                 width="600"
                 height="500"
                 loading="lazy">
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="section__header">
            <span class="section__label"><?= e(__('values')) ?></span>
            <h2 class="section__title"><?= e(__('our_philosophy')) ?></h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-card__number">01</div>
                <h3 class="value-card__title"><?= e(__('value_auth')) ?></h3>
                <p><?= e(__('value_auth_d')) ?></p>
            </div>
            <div class="value-card">
                <div class="value-card__number">02</div>
                <h3 class="value-card__title"><?= e(__('value_quality')) ?></h3>
                <p><?= e(__('value_quality_d')) ?></p>
            </div>
            <div class="value-card">
                <div class="value-card__number">03</div>
                <h3 class="value-card__title"><?= e(__('value_hosp')) ?></h3>
                <p><?= e(__('value_hosp_d')) ?></p>
            </div>
            <div class="value-card">
                <div class="value-card__number">04</div>
                <h3 class="value-card__title"><?= e(__('value_trad')) ?></h3>
                <p><?= e(__('value_trad_d')) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section__header">
            <span class="section__label"><?= e(__('team')) ?></span>
            <h2 class="section__title"><?= e(__('our_chefs')) ?></h2>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-card__image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 350'%3E%3Crect fill='%23333' width='300' height='350'/%3E%3C/svg%3E"
                         data-src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=400&q=80"
                         alt="<?= e(__('chef_main')) ?>"
                         class="lazy" loading="lazy">
                </div>
                <h3 class="team-card__name">Рустам Алиев</h3>
                <p class="team-card__role"><?= e(__('chef_main')) ?></p>
                <p class="team-card__bio"><?= e(__('chef_main_bio')) ?></p>
            </div>
            <div class="team-card">
                <div class="team-card__image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 350'%3E%3Crect fill='%23333' width='300' height='350'/%3E%3C/svg%3E"
                         data-src="https://images.unsplash.com/photo-1583394294548-31302615e70f?w=400&q=80"
                         alt="<?= e(__('chef_plov')) ?>"
                         class="lazy" loading="lazy">
                </div>
                <h3 class="team-card__name">Фарҳунда Раҳимова</h3>
                <p class="team-card__role"><?= e(__('chef_plov')) ?></p>
                <p class="team-card__bio"><?= e(__('chef_plov_bio')) ?></p>
            </div>
            <div class="team-card">
                <div class="team-card__image">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 350'%3E%3Crect fill='%23333' width='300' height='350'/%3E%3C/svg%3E"
                         data-src="https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=400&q=80"
                         alt="<?= e(__('chef_kebab')) ?>"
                         class="lazy" loading="lazy">
                </div>
                <h3 class="team-card__name">Ҷамшед Назаров</h3>
                <p class="team-card__role"><?= e(__('chef_kebab')) ?></p>
                <p class="team-card__bio"><?= e(__('chef_kebab_bio')) ?></p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
