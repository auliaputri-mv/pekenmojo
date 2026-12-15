
/* ==========================================
   PEKEN MOJO - FLOATING PILL NAVBAR
========================================== */

document.addEventListener('DOMContentLoaded', () => {

    const navbar = document.querySelector('.navbar');

    if (!navbar) return;

    const logo = navbar.querySelector('.logoo');

    const SCROLL_THRESHOLD = 60;
    const TOP_THRESHOLD = 10;

    let ticking = false;

    // ======================================
    // OPEN / CLOSE
    // ======================================

    function openNavbar() {
        navbar.classList.add('open');

        logo?.setAttribute('aria-expanded', 'true');
        logo?.setAttribute('aria-label', 'Tutup menu');
    }

    function closeNavbar() {
        navbar.classList.remove('open');

        logo?.setAttribute('aria-expanded', 'false');
        logo?.setAttribute('aria-label', 'Buka menu');
    }

    function toggleNavbar() {
        navbar.classList.contains('open')
            ? closeNavbar()
            : openNavbar();
    }

    // ======================================
    // SCROLL
    // ======================================

    function updateNavbar() {

        const scrollY = window.scrollY;

        if (scrollY > SCROLL_THRESHOLD) {

            if (!navbar.classList.contains('scrolled')) {
                navbar.classList.add('scrolled');
                closeNavbar();
            }

        } else if (scrollY <= TOP_THRESHOLD) {

            if (navbar.classList.contains('scrolled')) {

                navbar.classList.remove('scrolled');
                closeNavbar();

                logo?.removeAttribute('aria-label');
                logo?.removeAttribute('aria-expanded');
            }
        }

        ticking = false;
    }

    window.addEventListener('scroll', () => {

        if (ticking) return;

        ticking = true;
        requestAnimationFrame(updateNavbar);

    }, { passive: true });

    // ======================================
    // LOGO CLICK
    // ======================================

    logo?.addEventListener('click', (event) => {

        if (!navbar.classList.contains('scrolled')) {
            return;
        }

        event.preventDefault();
        toggleNavbar();
    });

    // ======================================
    // NAVIGATION CLICK
    // ======================================

    navbar.querySelectorAll('.nav-menu a').forEach(link => {

        link.addEventListener('click', () => {

            // Klik Kategori: navbar tetap terbuka
            if (link.classList.contains('dropdown-toggle')) {
                return;
            }

            // Klik pilihan kategori:
            // navbar menutup dan halaman berpindah
            if (
                link.classList.contains('dropdown-item') &&
                navbar.classList.contains('scrolled')
            ) {
                closeNavbar();
                return;
            }

            // Link menu biasa
            if (navbar.classList.contains('scrolled')) {
                closeNavbar();
            }

        });

    });

    // ======================================
    // CLICK OUTSIDE
    // ======================================

    document.addEventListener('click', (event) => {

        if (
            navbar.classList.contains('open') &&
            !navbar.contains(event.target)
        ) {
            closeNavbar();
        }

    });

    // ======================================
    // ESCAPE
    // ======================================

    document.addEventListener('keydown', (event) => {

        if (
            event.key === 'Escape' &&
            navbar.classList.contains('open')
        ) {
            closeNavbar();
            logo?.focus();
        }

    });

    // ======================================
    // INITIAL STATE
    // ======================================

    updateNavbar();

});
