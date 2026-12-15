
import gsap from "gsap";

document.addEventListener("DOMContentLoaded", () => {

    const page = document.querySelector(".auth-container");

    if (!page) return;

    let isAnimating = false;

    // =================================
    // ANIMASI HALAMAN MASUK
    // =================================

    const direction = sessionStorage.getItem("authSlideDirection");

    if (direction) {
        sessionStorage.removeItem("authSlideDirection");

        gsap.set(page, {
            x: `${direction}vw`
        });

        gsap.to(page, {
            x: 0,
            duration: 0.9,
            ease: "power3.inOut"
        });
    }

    // =================================
    // AUTH PARALLAX MOUSE
    // =================================

    const brandPanel = page.querySelector(".brand-panel");
    const formPanel = page.querySelector(".form-panel");

    const logo = page.querySelector(".brand-logo");
    const brandContent = page.querySelector(".brand-content");
    const backHome = page.querySelector(".back-home");
    const formWrapper = page.querySelector(".form-wrapper");

    const parallaxElements = [
        { element: brandPanel, x: 8, y: 6 },
        { element: formPanel, x: -5, y: -4 },
        { element: logo, x: -12, y: -9 },
        { element: brandContent, x: 10, y: 8 },
        { element: backHome, x: 6, y: 12 },
        { element: formWrapper, x: -7, y: 5 }
    ];

    if (window.matchMedia("(pointer: fine)").matches) {

        window.addEventListener("mousemove", (event) => {

            if (isAnimating) return;

            const x = (event.clientX / window.innerWidth - 0.5) * 2;
            const y = (event.clientY / window.innerHeight - 0.5) * 2;

            parallaxElements.forEach(({ element, x: moveX, y: moveY }) => {

                if (!element) return;

                gsap.to(element, {
                    x: x * moveX,
                    y: y * moveY,
                    duration: 0.8,
                    ease: "power2.out",
                    overwrite: "auto"
                });

            });
        });

        window.addEventListener("mouseleave", () => {

            parallaxElements.forEach(({ element }) => {

                if (!element) return;

                gsap.to(element, {
                    x: 0,
                    y: 0,
                    duration: 1,
                    ease: "power3.out"
                });

            });
        });
    }

    // =================================
    // LINK LOGIN DAN REGISTER
    // =================================

    const links = document.querySelectorAll(
        '.form-footer a[href*="login"], .form-footer a[href*="register"]'
    );

    links.forEach(link => {

        link.addEventListener("click", event => {

            const target = new URL(link.href, location.href);

            if (
                target.origin !== location.origin ||
                target.pathname === location.pathname ||
                isAnimating
            ) return;

            event.preventDefault();
            isAnimating = true;

            const goingToRegister =
                target.pathname.includes("register");

            const direction = goingToRegister ? 100 : -100;

            sessionStorage.setItem(
                "authSlideDirection",
                goingToRegister ? -100 : 100
            );

            gsap.to(page, {
                x: `${direction}vw`,
                duration: 0.9,
                ease: "power3.inOut",
                onComplete: () => {
                    window.location.href = target.href;
                }
            });

        });

    });

});
