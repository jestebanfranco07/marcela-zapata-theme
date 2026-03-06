/**
 * Marcela Zapata Theme - Main JavaScript
 */
(function () {
    'use strict';

    // Sticky Header
    const header = document.getElementById('site-header');
    let lastScroll = 0;

    function handleScroll() {
        const currentScroll = window.scrollY;
        if (currentScroll > 80) {
            header.classList.add('is-sticky');
        } else {
            header.classList.remove('is-sticky');
        }
        lastScroll = currentScroll;
    }

    window.addEventListener('scroll', handleScroll, { passive: true });

    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menu-toggle');
    const headerNav = document.getElementById('header-nav');

    if (menuToggle && headerNav) {
        menuToggle.addEventListener('click', function () {
            menuToggle.classList.toggle('is-active');
            headerNav.classList.toggle('is-open');
        });
    }

    // Scroll Animations (Intersection Observer)
    const animatedElements = document.querySelectorAll('.animate-on-scroll');

    if ('IntersectionObserver' in window && animatedElements.length > 0) {
        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.15,
                rootMargin: '0px 0px -50px 0px',
            }
        );

        animatedElements.forEach(function (el) {
            observer.observe(el);
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId === '#') return;

            var target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                var headerHeight = header ? header.offsetHeight : 0;
                var targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight;
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth',
                });

                // Close mobile menu if open
                if (headerNav && headerNav.classList.contains('is-open')) {
                    menuToggle.classList.remove('is-active');
                    headerNav.classList.remove('is-open');
                }
            }
        });
    });
})();
