/**
 * Чойхона Саёҳ — Main JavaScript
 * Vanilla JS: nav, lazy loading, menu filter, lightbox, scroll effects
 */
(function () {
    'use strict';

    const i18n = window.SAYOH_I18N || {};
    const lang = window.SAYOH_LANG || 'tj';
    const locale = lang === 'ru' ? 'ru-RU' : 'tg-TJ';

    function t(key, fallback) {
        return i18n[key] || fallback || key;
    }

    /* ---- Header scroll ---- */
    const header = document.getElementById('header');
    if (header) {
        const onScroll = () => {
            header.classList.toggle('header--scrolled', window.scrollY > 40);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ---- Header badges (cart & favorites) ---- */
    const favBadge = document.getElementById('favBadge');
    const cartBadge = document.getElementById('cartBadge');

    function getCartCount(items) {
        return items.reduce((sum, item) => sum + (item.qty || 1), 0);
    }

    function updateBadge(badge, key) {
        if (!badge) return;
        try {
            const items = JSON.parse(localStorage.getItem(key) || '[]');
            if (!Array.isArray(items)) {
                badge.hidden = true;
                return;
            }
            const count = key === 'sayoh_cart' ? getCartCount(items) : items.length;
            badge.textContent = String(count);
            badge.hidden = count === 0;
        } catch {
            badge.hidden = true;
        }
    }

    function getStore(key) {
        try {
            const data = JSON.parse(localStorage.getItem(key) || '[]');
            return Array.isArray(data) ? data : [];
        } catch {
            return [];
        }
    }

    function setStore(key, items) {
        localStorage.setItem(key, JSON.stringify(items));
        updateBadge(key === 'sayoh_favorites' ? favBadge : cartBadge, key);
    }

    updateBadge(favBadge, 'sayoh_favorites');
    updateBadge(cartBadge, 'sayoh_cart');

    /* ---- Mobile menu ---- */
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');
    const navOverlay = document.getElementById('navOverlay');

    function closeMenu() {
        if (!nav || !burger) return;
        nav.classList.remove('nav--open');
        burger.classList.remove('burger--active');
        burger.setAttribute('aria-expanded', 'false');
        navOverlay?.classList.remove('nav-overlay--visible');
        document.body.classList.remove('menu-open');
    }

    function openMenu() {
        if (!nav || !burger) return;
        nav.classList.add('nav--open');
        burger.classList.add('burger--active');
        burger.setAttribute('aria-expanded', 'true');
        navOverlay?.classList.add('nav-overlay--visible');
        document.body.classList.add('menu-open');
    }

    if (burger && nav) {
        burger.addEventListener('click', () => {
            nav.classList.contains('nav--open') ? closeMenu() : openMenu();
        });

        navOverlay?.addEventListener('click', closeMenu);

        nav.querySelectorAll('.nav__link').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
    }

    /* ---- Favorites & Cart ---- */
    const FAV_ACTIVE = ['popular-card__fav--active', 'menu-item__fav--active'];
    const CART_ADDED = ['popular-card__add--added', 'menu-item__cart--added'];
    const favIds = new Set(getStore('sayoh_favorites').map(String));

    function setFavActive(btn, active) {
        FAV_ACTIVE.forEach(cls => btn.classList.toggle(cls, active));
    }

    function setCartAdded(btn) {
        CART_ADDED.forEach(cls => btn.classList.add(cls));
        setTimeout(() => CART_ADDED.forEach(cls => btn.classList.remove(cls)), 600);
    }

    document.querySelectorAll('.js-fav-btn').forEach(btn => {
        const id = btn.dataset.id;
        if (favIds.has(id)) setFavActive(btn, true);

        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            let favs = getStore('sayoh_favorites');
            const idx = favs.findIndex(item => String(item.id) === id);

            if (idx >= 0) {
                favs.splice(idx, 1);
                setFavActive(btn, false);
            } else {
                favs.push({
                    id: btn.dataset.id,
                    name: btn.dataset.name,
                    price: Number(btn.dataset.price) || 0,
                    image: btn.dataset.image || '',
                    rating: btn.dataset.rating || null,
                    weight: btn.dataset.weight || '',
                });
                setFavActive(btn, true);
            }
            setStore('sayoh_favorites', favs);
            document.dispatchEvent(new CustomEvent('sayoh:favorites-changed'));
        });
    });

    function addToCart(item) {
        const cart = getStore('sayoh_cart');
        const idx = cart.findIndex(i => String(i.id) === String(item.id));
        if (idx >= 0) {
            cart[idx].qty = (cart[idx].qty || 1) + 1;
        } else {
            cart.push({ ...item, qty: 1 });
        }
        setStore('sayoh_cart', cart);
    }

    const placeholderImg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 80 80'%3E%3Crect fill='%23f0f0f0' width='80' height='80'/%3E%3C/svg%3E";

    function formatPrice(n) {
        return Number(n).toLocaleString(locale) + ' ' + t('somoni', 'сомонӣ');
    }

    function escHtml(str) {
        const div = document.createElement('div');
        div.textContent = String(str ?? '');
        return div.innerHTML;
    }

    document.querySelectorAll('.js-cart-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            addToCart({
                id: btn.dataset.id,
                name: btn.dataset.name,
                price: Number(btn.dataset.price),
                image: btn.dataset.image || '',
            });
            setCartAdded(btn);
        });
    });

    /* ---- Homepage category panel ---- */
    const categoryPanel = document.getElementById('categoryPanel');
    const categoryPanelTitle = document.getElementById('categoryPanelTitle');
    const categoryPanelGrid = document.getElementById('categoryPanelGrid');
    const categoryPanelEmpty = document.getElementById('categoryPanelEmpty');
    const categoryPanelMore = document.getElementById('categoryPanelMore');
    const categoryPanelClose = document.getElementById('categoryPanelClose');
    const PANEL_ITEM_LIMIT = 3;
    const PANEL_ANIM_MS = 380;
    let activeHomeCategory = null;
    let selectedHomeCategory = null;
    let panelAnimTimer = null;

    function isPanelOpen() {
        return categoryPanel?.classList.contains('category-panel--open') ?? false;
    }

    function updateCategorySelection() {
        document.querySelectorAll('.category-circle').forEach(btn => {
            const cat = btn.dataset.category;
            const isSelected = cat === selectedHomeCategory;
            const isOpen = isPanelOpen() && cat === activeHomeCategory;
            btn.classList.toggle('category-circle--selected', isSelected && !isOpen);
            btn.classList.toggle('category-circle--active', isOpen);
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    function loadLazyInPanel() {
        categoryPanelGrid?.querySelectorAll('img.lazy[data-src]').forEach(img => {
            if (img.dataset.src && !img.classList.contains('loaded')) {
                img.src = img.dataset.src;
                img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
                img.removeAttribute('data-src');
            }
        });
    }

    function filterPanelItems(category) {
        let total = 0;
        let shown = 0;

        categoryPanelGrid?.querySelectorAll('.category-panel__item').forEach(item => {
            const match = item.dataset.category === category;
            item.classList.remove('category-panel__item--show');

            if (!match) {
                item.hidden = true;
                item.style.display = 'none';
                return;
            }

            total++;
            const visible = shown < PANEL_ITEM_LIMIT;
            item.hidden = !visible;
            item.style.display = visible ? '' : 'none';
            if (visible) {
                shown++;
                item.style.setProperty('--item-i', String(shown - 1));
                item.classList.add('category-panel__item--show');
            }
        });

        return { total, shown };
    }

    function openCategoryPanel(category, name) {
        if (!categoryPanel || !categoryPanelGrid) return;

        clearTimeout(panelAnimTimer);
        const { total, shown } = filterPanelItems(category);

        activeHomeCategory = category;
        selectedHomeCategory = category;
        updateCategorySelection();

        if (categoryPanelTitle) categoryPanelTitle.textContent = name;
        if (categoryPanelMore) {
            categoryPanelMore.href = '/menu.php?cat=' + encodeURIComponent(category);
            categoryPanelMore.textContent = total > PANEL_ITEM_LIMIT
                ? t('all_menu') + ' (' + total + ')'
                : t('all_menu');
        }
        if (categoryPanelEmpty) categoryPanelEmpty.hidden = shown > 0;

        categoryPanel.hidden = false;
        categoryPanel.removeAttribute('hidden');
        categoryPanel.classList.remove('category-panel--closing');
        requestAnimationFrame(() => {
            categoryPanel.classList.add('category-panel--open');
            loadLazyInPanel();
        });

        requestAnimationFrame(() => {
            categoryPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    }

    function closeCategoryPanel(keepSelection = true) {
        if (!categoryPanel || !isPanelOpen()) return;

        clearTimeout(panelAnimTimer);
        categoryPanel.classList.add('category-panel--closing');
        categoryPanel.classList.remove('category-panel--open');
        activeHomeCategory = null;
        if (!keepSelection) selectedHomeCategory = null;

        panelAnimTimer = setTimeout(() => {
            categoryPanel.hidden = true;
            categoryPanel.setAttribute('hidden', '');
            categoryPanel.classList.remove('category-panel--closing');
            categoryPanelGrid?.querySelectorAll('.category-panel__item--show').forEach(item => {
                item.classList.remove('category-panel__item--show');
            });
            updateCategorySelection();
        }, PANEL_ANIM_MS);
    }

    categoryPanelClose?.addEventListener('click', () => closeCategoryPanel(false));

    /* ---- Categories slider ---- */
    const catTrack = document.getElementById('catTrack');
    const catPrev = document.getElementById('catPrev');
    const catNext = document.getElementById('catNext');
    const catDots = document.getElementById('catDots');

    if (catTrack) {
        const cards = catTrack.querySelectorAll('.category-circle');
        let isDown = false;
        let dragged = false;
        let startX = 0;
        let scrollLeft = 0;

        const isCategoryBtn = (el) => el?.closest?.('.category-circle');

        const getScrollStep = () => {
            const card = cards[0];
            if (!card) return 280;
            const gap = parseFloat(getComputedStyle(catTrack).gap) || 20;
            return card.offsetWidth + gap;
        };

        const updateArrows = () => {
            const maxScroll = catTrack.scrollWidth - catTrack.clientWidth - 2;
            if (catPrev) catPrev.disabled = catTrack.scrollLeft <= 2;
            if (catNext) catNext.disabled = catTrack.scrollLeft >= maxScroll;
        };

        const updateDots = () => {
            if (!catDots || !cards.length) return;
            const step = getScrollStep();
            const index = Math.round(catTrack.scrollLeft / step);
            catDots.querySelectorAll('.categories-slider__dot').forEach((dot, i) => {
                dot.classList.toggle('is-active', i === index);
            });
        };

        const scrollToIndex = (index) => {
            const step = getScrollStep();
            catTrack.scrollTo({ left: step * index, behavior: 'smooth' });
        };

        if (catDots && cards.length > 1) {
            const pages = Math.max(1, Math.ceil((catTrack.scrollWidth - catTrack.clientWidth) / getScrollStep()) + 1);
            const dotCount = Math.min(cards.length, pages);
            catDots.innerHTML = '';
            catDots.setAttribute('aria-hidden', dotCount <= 1 ? 'true' : 'false');
            for (let i = 0; i < dotCount; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'categories-slider__dot' + (i === 0 ? ' is-active' : '');
                dot.setAttribute('aria-label', t('slide', 'Слайд') + ' ' + (i + 1));
                dot.addEventListener('click', () => scrollToIndex(i));
                catDots.appendChild(dot);
            }
        }

        catPrev?.addEventListener('click', () => {
            catTrack.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
        });

        catNext?.addEventListener('click', () => {
            catTrack.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
        });

        catTrack.addEventListener('scroll', () => {
            updateArrows();
            updateDots();
        }, { passive: true });

        const activateCategory = (btn) => {
            const cat = btn.dataset.category;
            const name = btn.dataset.name || '';
            if (!cat) return;

            if (isPanelOpen() && activeHomeCategory === cat) {
                closeCategoryPanel(false);
                return;
            }

            if (selectedHomeCategory === cat && !isPanelOpen()) {
                openCategoryPanel(cat, name);
                return;
            }

            if (isPanelOpen()) closeCategoryPanel(true);
            selectedHomeCategory = cat;
            updateCategorySelection();
        };

        catTrack.addEventListener('mousedown', (e) => {
            if (isCategoryBtn(e.target) || e.button !== 0) return;
            isDown = true;
            dragged = false;
            catTrack.classList.add('is-dragging');
            startX = e.pageX;
            scrollLeft = catTrack.scrollLeft;
        });

        const endDrag = () => {
            if (!isDown) return;
            isDown = false;
            catTrack.classList.remove('is-dragging');
            setTimeout(() => { dragged = false; }, dragged ? 50 : 0);
        };

        catTrack.addEventListener('mouseleave', endDrag);
        catTrack.addEventListener('mouseup', endDrag);

        catTrack.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const walk = e.pageX - startX;
            if (Math.abs(walk) > 5) dragged = true;
            catTrack.scrollLeft = scrollLeft - walk * 1.2;
        });

        catTrack.addEventListener('click', (e) => {
            const btn = e.target.closest('.category-circle');
            if (!btn || !catTrack.contains(btn)) return;
            if (dragged) {
                e.preventDefault();
                return;
            }
            e.preventDefault();
            activateCategory(btn);
        });

        let touchBtn = null;
        let touchStartX = 0;
        let touchDragged = false;

        catTrack.addEventListener('touchstart', (e) => {
            const btn = isCategoryBtn(e.target);
            if (btn) {
                touchBtn = btn;
                touchDragged = false;
                touchStartX = e.touches[0].clientX;
            } else {
                touchBtn = null;
            }
        }, { passive: true });

        catTrack.addEventListener('touchmove', (e) => {
            if (touchBtn && Math.abs(e.touches[0].clientX - touchStartX) > 10) {
                touchDragged = true;
            }
        }, { passive: true });

        catTrack.addEventListener('touchend', (e) => {
            if (!touchBtn || touchDragged) {
                touchBtn = null;
                touchDragged = false;
                return;
            }
            e.preventDefault();
            activateCategory(touchBtn);
            touchBtn = null;
            touchDragged = false;
        });

        updateArrows();
        updateDots();
        window.addEventListener('resize', () => {
            updateArrows();
            updateDots();
        }, { passive: true });
    }

    /* ---- Lazy loading images ---- */
    const lazyImages = document.querySelectorAll('img.lazy');

    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                const img = entry.target;
                const src = img.dataset.src;
                if (src) {
                    img.src = src;
                    img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
                    img.removeAttribute('data-src');
                }
                observer.unobserve(img);
            });
        }, {
            rootMargin: '200px 0px',
            threshold: 0.01
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        lazyImages.forEach(img => {
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.classList.add('loaded');
            }
        });
    }

    /* ---- Menu page: search & filter ---- */
    const menuFilter = document.getElementById('menuFilter');
    const menuGrid = document.getElementById('menuGrid');
    const menuSearch = document.getElementById('menuSearch');
    const menuEmpty = document.getElementById('menuEmpty');
    const filterToggle = document.getElementById('filterToggle');
    const menuCategories = document.getElementById('menuCategories');

    if (menuFilter && menuGrid) {
        const pills = menuFilter.querySelectorAll('.menu-pill');
        const items = menuGrid.querySelectorAll('.menu-item');
        let activeCategory = menuFilter.dataset.active || 'all';

        function applyMenuFilter() {
            const query = (menuSearch?.value || '').trim().toLowerCase();
            let visible = 0;

            items.forEach(item => {
                const matchCat = activeCategory === 'all' || item.dataset.category === activeCategory;
                const matchSearch = !query || (item.dataset.search || '').includes(query);
                const show = matchCat && matchSearch;
                item.classList.toggle('menu-item--hidden', !show);
                if (show) visible++;
            });

            if (menuEmpty) menuEmpty.hidden = visible > 0;
        }

        function setCategory(category) {
            activeCategory = category;
            pills.forEach(p => p.classList.toggle('menu-pill--active', p.dataset.category === category));
            applyMenuFilter();
        }

        pills.forEach(pill => {
            pill.addEventListener('click', () => setCategory(pill.dataset.category));
        });

        menuSearch?.addEventListener('input', applyMenuFilter);

        if (activeCategory !== 'all') {
            setCategory(activeCategory);
            setTimeout(() => {
                menuGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        } else {
            applyMenuFilter();
        }

        if (filterToggle && menuCategories) {
            const collapseOnMobile = () => {
                if (window.innerWidth <= 768) {
                    menuCategories.classList.add('menu-categories--collapsed');
                    filterToggle.classList.remove('menu-toolbar__filter-btn--active');
                    filterToggle.setAttribute('aria-expanded', 'false');
                } else {
                    menuCategories.classList.remove('menu-categories--collapsed');
                    filterToggle.classList.add('menu-toolbar__filter-btn--active');
                    filterToggle.setAttribute('aria-expanded', 'true');
                }
            };

            filterToggle.addEventListener('click', () => {
                const collapsed = menuCategories.classList.toggle('menu-categories--collapsed');
                filterToggle.classList.toggle('menu-toolbar__filter-btn--active', !collapsed);
                filterToggle.setAttribute('aria-expanded', String(!collapsed));
            });

            collapseOnMobile();
            window.addEventListener('resize', collapseOnMobile, { passive: true });
        }
    }

    /* ---- Gallery page ---- */
    const gallery = document.getElementById('gallery');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxClose = document.getElementById('lightboxClose');
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');
    const galleryFilters = document.getElementById('galleryFilters');
    const galleryLoadMore = document.getElementById('galleryLoadMore');
    const galleryMoreWrap = document.getElementById('galleryMoreWrap');
    const galleryEmpty = document.getElementById('galleryEmpty');

    if (gallery) {
        const allCards = [...gallery.querySelectorAll('.gallery-card')];
        const loadBatch = 6;
        let activeCategory = 'all';
        let lightboxIndex = 0;

        function getVisibleCards() {
            return allCards.filter(card => !card.hidden && !card.classList.contains('gallery-card--hidden'));
        }

        function getImageSrc(card) {
            const img = card.querySelector('img');
            return img.dataset.src || img.src;
        }

        function updateGallery() {
            let visibleCount = 0;
            let moreHidden = 0;

            allCards.forEach(card => {
                const matchCat = activeCategory === 'all' || card.dataset.category === activeCategory;
                const isMore = card.classList.contains('gallery-card--more');

                if (!matchCat) {
                    card.classList.add('gallery-card--hidden');
                    card.hidden = true;
                    return;
                }

                card.classList.remove('gallery-card--hidden');

                if (isMore && card.hidden) {
                    moreHidden++;
                } else if (!isMore || !card.hidden) {
                    card.hidden = false;
                    visibleCount++;
                }
            });

            if (galleryEmpty) galleryEmpty.hidden = visibleCount > 0 || moreHidden > 0;

            const hasMore = allCards.some(card => {
                const matchCat = activeCategory === 'all' || card.dataset.category === activeCategory;
                return matchCat && card.classList.contains('gallery-card--more') && card.hidden;
            });

            if (galleryMoreWrap) galleryMoreWrap.hidden = !hasMore;
        }

        function setCategory(category) {
            activeCategory = category;
            galleryFilters?.querySelectorAll('.gallery-pill').forEach(p => {
                p.classList.toggle('gallery-pill--active', p.dataset.category === category);
            });

            allCards.forEach(card => {
                if (card.classList.contains('gallery-card--more')) {
                    card.hidden = true;
                }
            });

            updateGallery();
        }

        galleryFilters?.querySelectorAll('.gallery-pill').forEach(pill => {
            pill.addEventListener('click', () => setCategory(pill.dataset.category));
        });

        galleryLoadMore?.addEventListener('click', () => {
            let shown = 0;
            allCards.forEach(card => {
                if (shown >= loadBatch) return;
                const matchCat = activeCategory === 'all' || card.dataset.category === activeCategory;
                if (matchCat && card.hidden && !card.classList.contains('gallery-card--hidden')) {
                    card.hidden = false;
                    card.classList.remove('gallery-card--more');
                    shown++;

                    const img = card.querySelector('img.lazy');
                    if (img?.dataset.src && !img.classList.contains('loaded')) {
                        img.src = img.dataset.src;
                        img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
                        img.removeAttribute('data-src');
                    }
                }
            });
            updateGallery();
        });

        function showLightbox(index) {
            const visible = getVisibleCards();
            if (!visible.length) return;

            lightboxIndex = index;
            const card = visible[lightboxIndex];
            lightboxImg.src = getImageSrc(card);
            lightboxCaption.textContent = card.querySelector('img').alt;
            lightbox.classList.add('lightbox--open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function hideLightbox() {
            lightbox.classList.remove('lightbox--open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        gallery.addEventListener('click', (e) => {
            const card = e.target.closest('.gallery-card');
            if (!card || card.hidden || card.classList.contains('gallery-card--hidden')) return;
            const visible = getVisibleCards();
            const index = visible.indexOf(card);
            if (index >= 0) showLightbox(index);
        });

        if (lightbox && lightboxClose) {
            lightboxClose.addEventListener('click', hideLightbox);

            lightboxPrev?.addEventListener('click', () => {
                const visible = getVisibleCards();
                lightboxIndex = (lightboxIndex - 1 + visible.length) % visible.length;
                showLightbox(lightboxIndex);
            });

            lightboxNext?.addEventListener('click', () => {
                const visible = getVisibleCards();
                lightboxIndex = (lightboxIndex + 1) % visible.length;
                showLightbox(lightboxIndex);
            });

            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) hideLightbox();
            });

            document.addEventListener('keydown', (e) => {
                if (!lightbox.classList.contains('lightbox--open')) return;
                if (e.key === 'Escape') hideLightbox();
                if (e.key === 'ArrowLeft') lightboxPrev?.click();
                if (e.key === 'ArrowRight') lightboxNext?.click();
            });
        }

        updateGallery();
    }

    /* ---- Scroll fade-up animation ---- */
    const fadeElements = document.querySelectorAll(
        '.feature-card, .dish-card, .value-card, .team-card, .gallery-item, .gallery-card, .contact-card, .popular-card, .category-circle, .menu-item, .fade-up'
    );

    if ('IntersectionObserver' in window && fadeElements.length) {
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        fadeElements.forEach((el, i) => {
            el.classList.add('fade-up');
            el.style.transitionDelay = `${(i % 4) * 0.1}s`;
            fadeObserver.observe(el);
        });
    }

    /* ---- Cart page ---- */
    const cartList = document.getElementById('cartList');
    const cartLayout = document.getElementById('cartLayout');
    const cartEmpty = document.getElementById('cartEmpty');
    const cartSubtotal = document.getElementById('cartSubtotal');
    const cartTotal = document.getElementById('cartTotal');
    const deliveryFee = window.SAYOH_DELIVERY || 15;

    function saveCart(cart) {
        setStore('sayoh_cart', cart);
        renderCart();
    }

    function renderCart() {
        if (!cartList) return;

        const cart = getStore('sayoh_cart');

        if (!cart.length) {
            cartLayout.hidden = true;
            cartEmpty.hidden = false;
            return;
        }

        cartLayout.hidden = false;
        cartEmpty.hidden = true;

        let subtotal = 0;
        cartList.innerHTML = '';

        cart.forEach((item, index) => {
            const qty = item.qty || 1;
            const lineTotal = item.price * qty;
            subtotal += lineTotal;

            const row = document.createElement('div');
            row.className = 'cart-item';
            row.innerHTML = `
                <div class="cart-item__image">
                    <img src="${escHtml(item.image || placeholderImg)}" alt="${escHtml(item.name)}" width="80" height="80">
                </div>
                <div class="cart-item__info">
                    <h3 class="cart-item__name">${escHtml(item.name)}</h3>
                    <div class="cart-item__qty">
                        <button type="button" class="cart-item__qty-btn" data-action="minus" data-index="${index}" aria-label="${t('decrease', 'Кам кардан')}">−</button>
                        <span class="cart-item__qty-value">${qty}</span>
                        <button type="button" class="cart-item__qty-btn" data-action="plus" data-index="${index}" aria-label="${t('increase', 'Зиёд кардан')}">+</button>
                    </div>
                </div>
                <div class="cart-item__right">
                    <span class="cart-item__price">${formatPrice(lineTotal)}</span>
                    <button type="button" class="cart-item__delete" data-index="${index}" aria-label="${t('remove', 'Нест кардан')}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                    </button>
                </div>
            `;
            cartList.appendChild(row);
        });

        const total = subtotal + deliveryFee;
        if (cartSubtotal) cartSubtotal.textContent = formatPrice(subtotal);
        if (cartTotal) cartTotal.textContent = formatPrice(total);
    }

    if (cartList) {
        renderCart();

        cartList.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-index]');
            if (!btn) return;

            const index = Number(btn.dataset.index);
            const cart = getStore('sayoh_cart');
            if (!cart[index]) return;

            if (btn.dataset.action === 'plus') {
                cart[index].qty = (cart[index].qty || 1) + 1;
                saveCart(cart);
            } else if (btn.dataset.action === 'minus') {
                cart[index].qty = (cart[index].qty || 1) - 1;
                if (cart[index].qty <= 0) cart.splice(index, 1);
                saveCart(cart);
            } else if (btn.classList.contains('cart-item__delete')) {
                cart.splice(index, 1);
                saveCart(cart);
            }
        });
    }

    /* ---- Favorites page ---- */
    const favGrid = document.getElementById('favGrid');
    const favLayout = document.getElementById('favLayout');
    const favEmpty = document.getElementById('favEmpty');
    const favPageCount = document.getElementById('favPageCount');
    const favAsideCount = document.getElementById('favAsideCount');
    const favClearAll = document.getElementById('favClearAll');
    const menuCatalog = window.SAYOH_MENU || {};

    function enrichFavItem(item) {
        const cat = menuCatalog[String(item.id)] || {};
        return {
            id: item.id,
            name: item.name || cat.name || t('dish', 'Таом'),
            price: Number(item.price) || Number(cat.price) || 0,
            image: item.image || cat.image || '',
            rating: item.rating ?? cat.rating ?? null,
            weight: item.weight || cat.weight || '',
            description: item.description || cat.description || '',
        };
    }

    function saveFavorites(favs) {
        setStore('sayoh_favorites', favs);
        renderFavorites();
        document.dispatchEvent(new CustomEvent('sayoh:favorites-changed'));
    }

    function renderFavorites() {
        if (!favGrid) return;

        const favs = getStore('sayoh_favorites').map(enrichFavItem);
        const count = favs.length;

        if (favPageCount) {
            favPageCount.textContent = String(count);
            favPageCount.hidden = count === 0;
        }
        if (favAsideCount) favAsideCount.textContent = String(count);

        if (!count) {
            favLayout.hidden = true;
            favEmpty.hidden = false;
            favGrid.innerHTML = '';
            return;
        }

        favLayout.hidden = false;
        favEmpty.hidden = true;
        favGrid.innerHTML = '';

        favs.forEach((item, index) => {
            const metaParts = [];
            if (item.rating) metaParts.push(`<span class="fav-card__rating">⭐ ${escHtml(String(item.rating))}</span>`);
            if (item.weight) metaParts.push(`<span class="fav-card__weight">${escHtml(item.weight)}</span>`);
            const metaHtml = metaParts.length ? `<div class="fav-card__meta">${metaParts.join('')}</div>` : '';

            const card = document.createElement('article');
            card.className = 'fav-card';
            card.innerHTML = `
                <div class="fav-card__image">
                    <img src="${escHtml(item.image || placeholderImg)}" alt="${escHtml(item.name)}" width="120" height="120" loading="lazy">
                    <button type="button" class="fav-card__remove" data-index="${index}" aria-label="${t('remove', 'Нест кардан')}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    </button>
                </div>
                <div class="fav-card__body">
                    <h3 class="fav-card__name">${escHtml(item.name)}</h3>
                    ${metaHtml}
                    <div class="fav-card__footer">
                        <span class="fav-card__price">${item.price ? formatPrice(item.price) : ''}</span>
                        <button type="button" class="btn btn--gold btn--sm fav-card__cart" data-index="${index}">${t('to_cart', 'Ба сабад')}</button>
                    </div>
                </div>
            `;
            favGrid.appendChild(card);
        });
    }

    if (favGrid) {
        renderFavorites();

        favGrid.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.fav-card__remove');
            const cartBtn = e.target.closest('.fav-card__cart');
            const favs = getStore('sayoh_favorites');

            if (removeBtn) {
                favs.splice(Number(removeBtn.dataset.index), 1);
                saveFavorites(favs);
                return;
            }

            if (cartBtn) {
                const item = enrichFavItem(favs[Number(cartBtn.dataset.index)]);
                addToCart({ id: item.id, name: item.name, price: item.price, image: item.image });
                cartBtn.textContent = t('fav_added', 'Илова шуд ✓');
                cartBtn.disabled = true;
                setTimeout(() => {
                    cartBtn.textContent = t('to_cart', 'Ба сабад');
                    cartBtn.disabled = false;
                }, 1200);
            }
        });

        favClearAll?.addEventListener('click', () => {
            if (!getStore('sayoh_favorites').length) return;
            if (confirm(t('fav_clear_confirm', 'Ҳамаи таомҳоро аз писандашуда нест кунед?'))) {
                saveFavorites([]);
            }
        });

        document.addEventListener('sayoh:favorites-changed', renderFavorites);
    }

    /* ---- Checkout page ---- */
    const checkoutForm = document.getElementById('checkoutForm');
    const checkoutLayout = document.getElementById('checkoutLayout');
    const checkoutEmpty = document.getElementById('checkoutEmpty');
    const checkoutItems = document.getElementById('checkoutItems');
    const checkoutSubtotal = document.getElementById('checkoutSubtotal');
    const checkoutTotal = document.getElementById('checkoutTotal');
    const cartDataInput = document.getElementById('cartData');

    if (window.SAYOH_CHECKOUT_SUCCESS) {
        localStorage.removeItem('sayoh_cart');
        updateBadge(cartBadge, 'sayoh_cart');
    }

    function renderCheckout() {
        if (!checkoutItems) return;

        const cart = getStore('sayoh_cart');
        const delivery = window.SAYOH_DELIVERY || 15;

        if (!cart.length) {
            if (checkoutLayout) checkoutLayout.hidden = true;
            if (checkoutEmpty) checkoutEmpty.hidden = false;
            return;
        }

        if (checkoutLayout) checkoutLayout.hidden = false;
        if (checkoutEmpty) checkoutEmpty.hidden = true;

        let subtotal = 0;
        checkoutItems.innerHTML = '';

        cart.forEach(item => {
            const qty = item.qty || 1;
            const lineTotal = item.price * qty;
            subtotal += lineTotal;

            const row = document.createElement('div');
            row.className = 'checkout-summary__item';
            row.innerHTML = `
                <span class="checkout-summary__item-name">${escHtml(item.name)}</span>
                <span class="checkout-summary__item-qty">× ${qty}</span>
                <span class="checkout-summary__item-price">${formatPrice(lineTotal)}</span>
            `;
            checkoutItems.appendChild(row);
        });

        if (checkoutSubtotal) checkoutSubtotal.textContent = formatPrice(subtotal);
        if (checkoutTotal) checkoutTotal.textContent = formatPrice(subtotal + delivery);
        if (cartDataInput) cartDataInput.value = JSON.stringify(cart);
    }

    if (checkoutForm) {
        renderCheckout();

        checkoutForm.addEventListener('submit', (e) => {
            const cart = getStore('sayoh_cart');
            if (!cart.length) {
                e.preventDefault();
                if (checkoutLayout) checkoutLayout.hidden = true;
                if (checkoutEmpty) checkoutEmpty.hidden = false;
                return;
            }

            const name = checkoutForm.querySelector('#name');
            const phone = checkoutForm.querySelector('#phone');
            const address = checkoutForm.querySelector('#address');
            let valid = true;

            [name, phone, address].forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#c0392b';
                    valid = false;
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!valid) {
                e.preventDefault();
                return;
            }

            if (cartDataInput) cartDataInput.value = JSON.stringify(cart);
        });
    }

    /* ---- Booking form validation ---- */
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        const dateInput = bookingForm.querySelector('#date');
        if (dateInput) {
            dateInput.min = new Date().toISOString().split('T')[0];
        }

        bookingForm.addEventListener('submit', (e) => {
            const required = bookingForm.querySelectorAll('[required]');
            let valid = true;

            required.forEach(field => {
                const empty = field.tagName === 'SELECT' ? !field.value : !field.value.trim();
                field.style.borderColor = empty ? '#c0392b' : '';
                if (empty) valid = false;
            });

            if (!valid) e.preventDefault();
        });
    }

    /* ---- Contact form validation ---- */
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            const name = contactForm.querySelector('#name');
            const phone = contactForm.querySelector('#phone');
            let valid = true;

            [name, phone].forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#c0392b';
                    valid = false;
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!valid) e.preventDefault();
        });
    }
})();
