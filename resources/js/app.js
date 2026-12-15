import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

import '../css/app.css';
import '../css/navbar.css';

import './intro.js';
import './auth-transition.js';
import './navbar.js';
import '../css/favorit.css';
import '../css/rating.css';



// ======================================
// PEKEN MOJO - HOMEPAGE INITIALIZATION
// ======================================

function initHomePage() {

    // =========================
    // HERO BACKGROUND SLIDESHOW
    // =========================

    const backgrounds = document.querySelectorAll('.hero-bg');

    if (backgrounds.length >= 2) {

        const images = [
            '/images/budhatidur2.jpeg',
            '/images/bg home.jpeg',
            '/images/pacet.jpg',
            '/images/Mayangrontek.jpg'
        ];

        let currentIndex = 0;
        let activeLayer = 0;

        // PRELOAD GAMBAR
        images.forEach((src) => {
            const img = new Image();
            img.src = src;
        });

        // SET BACKGROUND AWAL
        backgrounds[0].style.backgroundImage =
            `url("${images[0]}")`;

        backgrounds[1].style.backgroundImage =
            `url("${images[1]}")`;

        // GANTI BACKGROUND
        function changeBackground() {

            const currentLayer = backgrounds[activeLayer];
            const nextLayer = backgrounds[1 - activeLayer];

            currentIndex = (currentIndex + 1) % images.length;

            nextLayer.style.backgroundImage =
                `url("${images[currentIndex]}")`;

            nextLayer.classList.add('active');
            currentLayer.classList.remove('active');

            activeLayer = 1 - activeLayer;
        }

        // GANTI SETIAP 3 DETIK
        setInterval(changeBackground, 3000);
    }


    // =========================
    // PAGE LOADED
    // =========================

    document.documentElement.classList.add('js');

    requestAnimationFrame(() => {
        document.body.classList.add('page-loaded');
    });


    // =========================
    // ANIMASI STATISTIK
    // =========================

    const statistics = document.querySelector('.statistics');

    if (statistics) {

        const animateCount = (element) => {

            const target = Number(element.dataset.count);
            const suffix = element.dataset.suffix || '';
            const duration = 1500;
            const startTime = performance.now();

            const update = (currentTime) => {

                const progress = Math.min(
                    (currentTime - startTime) / duration,
                    1
                );

                const easedProgress =
                    1 - Math.pow(1 - progress, 3);

                const currentValue = Math.floor(
                    easedProgress * target
                );

                element.textContent =
                    currentValue.toLocaleString('id-ID') + suffix;

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    element.textContent =
                        target.toLocaleString('id-ID') + suffix;
                }
            };

            requestAnimationFrame(update);
        };

        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver(
                (entries, activeObserver) => {

                    entries.forEach((entry) => {

                        if (!entry.isIntersecting) return;

                        statistics.classList.add('is-visible');

                        statistics
                            .querySelectorAll('[data-count]')
                            .forEach(animateCount);

                        activeObserver.unobserve(statistics);
                    });

                },
                {
                    threshold: 0.15,
                    rootMargin: '0px 0px -5% 0px'
                }
            );

            observer.observe(statistics);

        } else {

            statistics.classList.add('is-visible');

            statistics
                .querySelectorAll('[data-count]')
                .forEach(animateCount);
        }
    }


    // =========================
    // SCROLL REVEAL
    // =========================

    const revealTargets = document.querySelectorAll([
        '.section-title',
        '.popular-banner',
        '.product-card',
        '.umkm-story .section-title',
        '.umkm-left',
        '.umkm-image',
        '.map-container'
    ].join(','));

    revealTargets.forEach((element, index) => {

        element.classList.add('scroll-reveal');

        element.style.setProperty(
            '--reveal-delay',
            `${(index % 5) * 120}ms`
        );
    });

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {

                entries.forEach((entry) => {

                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('is-revealed');

                    observer.unobserve(entry.target);
                });

            },
            {
                threshold: 0.10,
                rootMargin: '0px 0px -5% 0px'
            }
        );

        revealTargets.forEach((element) => {
            revealObserver.observe(element);
        });

    } else {

        revealTargets.forEach((element) => {
            element.classList.add('is-revealed');
        });
    }


    // ===================================
    // PRODUK POPULER CAROUSEL
    // DATABASE VERSION
    // ===================================

    const left = document.getElementById('leftProduct');
    const main = document.getElementById('mainProduct');
    const right = document.getElementById('rightProduct');
    const indicators = document.getElementById('productIndicators');

    if (left && main && right && indicators) {

        const products = window.produkPopuler || [];

        let currentIndex = 0;

        // Escape teks agar aman ditampilkan dalam HTML
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        // Format harga
        function formatPrice(price) {
            if (price === null || price === undefined) {
                return 'Harga belum tersedia';
            }

            return 'Rp' + Number(price).toLocaleString('id-ID');
        }

        function getProduct(index) {
            return products[
                (index + products.length) % products.length
            ];
        }

        // CARD KIRI DAN KANAN
        function renderSide(product) {

            return `
                <img
                    src="${escapeHTML(product.foto)}"
                    alt="${escapeHTML(product.nama)}"
                    loading="lazy"
                >

                <h3>${escapeHTML(product.nama)}</h3>

                <p class="side-price">
                    ${formatPrice(product.harga)}
                </p>

                <p class="side-store">
                    ${escapeHTML(product.toko)}
                </p>
            `;
        }

        // CARD UTAMA
        function renderMain(product) {

            return `
                <img
                    src="${escapeHTML(product.foto)}"
                    alt="${escapeHTML(product.nama)}"
                >

                <div class="featured-content">

                    <span class="featured-badge">
                        ★ Produk Unggulan
                    </span>

                    <h3>${escapeHTML(product.nama)}</h3>

                    <p class="featured-store">
                        ${escapeHTML(product.toko)}
                    </p>

                    <p>
                        ${escapeHTML(product.deskripsi || 'Produk unggulan khas Mojokerto.')}
                    </p>

                    <div class="featured-divider"></div>

                    <div class="featured-price">
                        ${formatPrice(product.harga)}
                    </div>

                    <a
                        href="/produk/detail/${encodeURIComponent(product.slug)}"
                        class="featured-detail"
                    >
                        Lihat Detail <span>→</span>
                    </a>

                </div>
            `;
        }

        // INDIKATOR
        function renderIndicators() {

            indicators.innerHTML = products.map((product, index) => `
                <button
                    class="carousel-dot ${index === currentIndex ? 'active' : ''}"
                    data-index="${index}"
                    aria-label="Produk ${index + 1}"
                ></button>
            `).join('');
        }

        // UPDATE CAROUSEL
        function updateCarousel() {

            if (products.length === 0) {
                left.style.display = 'none';
                main.style.display = 'none';
                right.style.display = 'none';
                indicators.innerHTML = `
                    <p>Belum ada produk unggulan.</p>
                `;
                return;
            }

            left.style.display = '';
            main.style.display = '';
            right.style.display = '';

            if (products.length === 1) {
                left.innerHTML = '';
                right.innerHTML = '';
            } else {
                left.innerHTML = renderSide(
                    getProduct(currentIndex - 1)
                );

                right.innerHTML = renderSide(
                    getProduct(currentIndex + 1)
                );
            }

            main.innerHTML = renderMain(
                getProduct(currentIndex)
            );

            renderIndicators();
        }

        // TOMBOL NEXT
        document.getElementById('nextProduct')
            ?.addEventListener('click', () => {

                if (products.length <= 1) return;

                currentIndex =
                    (currentIndex + 1) % products.length;

                updateCarousel();
            });

        // TOMBOL PREVIOUS
        document.getElementById('prevProduct')
            ?.addEventListener('click', () => {

                if (products.length <= 1) return;

                currentIndex =
                    (currentIndex - 1 + products.length)
                    % products.length;

                updateCarousel();
            });

        // KLIK INDIKATOR
        indicators.addEventListener('click', event => {

            const dot = event.target.closest('.carousel-dot');

            if (!dot) return;

            currentIndex = Number(dot.dataset.index);

            updateCarousel();
        });

        updateCarousel();
    }

    // =========================
    // PARALLAX EFFECT
    // =========================

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    const hero = document.querySelector('.hero');
    const heroContent = document.querySelector('.hero-content');
    const heroSearch = document.querySelector('.hero-search');
    const popularSection = document.querySelector('.popular-section');
    const umkmImage = document.querySelector('.umkm-image img');

    if (reduceMotion) return;

    let ticking = false;

    const updateParallax = () => {

        const scrollY = window.scrollY;

        if (hero) {

            const heroHeight = hero.offsetHeight;

            const heroProgress = Math.max(
                0,
                Math.min(scrollY / heroHeight, 1)
            );

            hero.style.setProperty(
                '--hero-parallax-y',
                `${heroProgress * 70}px`
            );

            if (heroContent) {
                heroContent.style.setProperty(
                    '--hero-content-y',
                    `${heroProgress * -32}px`
                );
            }

            if (heroSearch) {
                heroSearch.style.setProperty(
                    '--hero-search-y',
                    `${heroProgress * -18}px`
                );
            }
        }


        // PARALLAX PRODUK POPULER

        if (popularSection) {

            const rect = popularSection.getBoundingClientRect();

            const progress =
                (window.innerHeight - rect.top) /
                (window.innerHeight + rect.height);

            const movement = (progress - 0.5) * 50;

            popularSection.style.setProperty(
                '--image-parallax-y',
                `${movement}px`
            );
        }


        // PARALLAX UMKM

        if (umkmImage) {

            const rect = umkmImage.getBoundingClientRect();

            const distance =
                (rect.top + rect.height / 2) -
                window.innerHeight / 2;

            umkmImage.style.setProperty(
                '--umkm-parallax-y',
                `${Math.max(-24, Math.min(24, distance * -0.05))}px`
            );
        }

        ticking = false;
    };


    window.addEventListener('scroll', () => {

        if (ticking) return;

        ticking = true;

        requestAnimationFrame(updateParallax);

    }, { passive: true });


    window.addEventListener('resize', updateParallax, {
        passive: true
    });

    updateParallax();
}


// ======================================
// TUNGGU INTRO SELESAI
// BARU JALANKAN HOMEPAGE
// ======================================

document.addEventListener('introFinished', initHomePage, {
    once: true
});


// ======================================
// FITUR GLOBAL
// TETAP BERJALAN TANPA MENUNGGU INTRO
// ======================================

document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // PRODUCT CARD DUPLICATION
    // =========================

    const productCards = document.querySelector('.product-cards');

    if (productCards) {

        const cards = Array.from(productCards.children);

        cards.forEach(card => {

            const clone = card.cloneNode(true);

            clone.setAttribute('aria-hidden', 'true');

            productCards.appendChild(clone);
        });
    }


    // =========================
    // VALIDASI PASSWORD
    // =========================

    const passwordInput = document.getElementById('password');

    if (passwordInput) {

        const requirements = {
            length: document.getElementById('req-length'),
            uppercase: document.getElementById('req-uppercase'),
            number: document.getElementById('req-number'),
            symbol: document.getElementById('req-symbol')
        };

        passwordInput.addEventListener('focus', function () {

            document.querySelector('.password-requirements')
                ?.classList.remove('hidden');
        });

        passwordInput.addEventListener('blur', function () {

            if (passwordInput.value === '') {

                document.querySelector('.password-requirements')
                    ?.classList.add('hidden');
            }
        });

        function checkPasswordRequirements() {

            const value = passwordInput.value;

            const checks = {
                length: value.length >= 8,
                uppercase: /[A-Z]/.test(value),
                number: /\d/.test(value),
                symbol: /[^A-Za-z0-9]/.test(value)
            };

            Object.keys(checks).forEach(key => {

                const element = requirements[key];

                if (!element) return;

                const icon = element.querySelector('.check-icon');

                if (checks[key]) {

                    element.classList.add('valid');

                    if (icon) icon.textContent = '✓';

                } else {

                    element.classList.remove('valid');

                    if (icon) icon.textContent = '○';
                }
            });
        }

        passwordInput.addEventListener(
            'input',
            checkPasswordRequirements
        );
    }


    // =========================
    // DROPDOWN KATEGORI
    // =========================
    const toggle = document.querySelector('.nav-dropdown-toggle');
const menu = document.querySelector('.nav-dropdown-menu');
    if (toggle && menu) {

        toggle.addEventListener('click', function (event) {

            event.stopPropagation();

            menu.classList.toggle('show');
            toggle.classList.toggle('active');
        });

        document.addEventListener('click', function (event) {

            if (!event.target.closest('.nav-dropdown')) {

                menu.classList.remove('show');
                toggle.classList.remove('active');
            }
        });
    }

});
