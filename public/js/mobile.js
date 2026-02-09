/**
 * Mobile JavaScript for Korean Restaurant
 * Handles mobile-specific interactions and fixes
 */

document.addEventListener('DOMContentLoaded', function() {

    // ========== Mobile Navigation Close on Link Click ==========
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                bsCollapse.hide();
            }
        });
    });

    // ========== Prevent iOS Double Tap Zoom ==========
    let lastTouchEnd = 0;
    document.addEventListener('touchend', function(event) {
        const now = Date.now();
        if (now - lastTouchEnd <= 300) {
            event.preventDefault();
        }
        lastTouchEnd = now;
    }, false);

    // ========== Fix iOS Input Focus ==========
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            // Prevent zoom on iOS
            if (/iPhone|iPad|iPod/i.test(navigator.userAgent)) {
                document.querySelector('meta[name=viewport]').setAttribute(
                    'content',
                    'width=device-width, initial-scale=1, maximum-scale=1'
                );
            }
        });

        input.addEventListener('blur', function() {
            // Re-enable zoom
            if (/iPhone|iPad|iPod/i.test(navigator.userAgent)) {
                document.querySelector('meta[name=viewport]').setAttribute(
                    'content',
                    'width=device-width, initial-scale=1'
                );
            }
        });
    });

    // ========== Smooth Scroll for Mobile ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // ========== Mobile Cart Update Animation ==========
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Add ripple effect for better mobile feedback
            this.classList.add('btn-clicked');
            setTimeout(() => {
                this.classList.remove('btn-clicked');
            }, 300);
        });
    });

    // ========== Detect Mobile Device ==========
    function isMobileDevice() {
        return (typeof window.orientation !== "undefined") ||
               (navigator.userAgent.indexOf('IEMobile') !== -1) ||
               /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    }

    // Add mobile class to body
    if (isMobileDevice()) {
        document.body.classList.add('mobile-device');
    }

    // ========== Handle Orientation Change ==========
    window.addEventListener('orientationchange', function() {
        // Reload AOS on orientation change
        if (typeof AOS !== 'undefined') {
            setTimeout(() => {
                AOS.refresh();
            }, 300);
        }
    });

    // ========== Fix Mobile Menu Overlay ==========
    const navbarToggler = document.querySelector('.navbar-toggler');
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            document.body.classList.toggle('menu-open');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (window.innerWidth < 992) {
            const navbar = document.querySelector('.navbar');
            const isClickInside = navbar.contains(event.target);

            if (!isClickInside && navbarCollapse.classList.contains('show')) {
                const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                bsCollapse.hide();
            }
        }
    });

    // ========== Mobile Table Horizontal Scroll Indicator ==========
    const tables = document.querySelectorAll('.table-responsive');
    tables.forEach(table => {
        if (table.scrollWidth > table.clientWidth) {
            table.classList.add('has-scroll');

            // Add scroll indicator
            const indicator = document.createElement('div');
            indicator.className = 'scroll-indicator';
            indicator.innerHTML = '<i class="fas fa-arrows-alt-h"></i> เลื่อนดูเพิ่มเติม';
            table.parentNode.insertBefore(indicator, table);

            // Remove indicator after scroll
            table.addEventListener('scroll', function() {
                if (this.scrollLeft > 10) {
                    indicator.style.display = 'none';
                }
            });
        }
    });

    // ========== Improve Button Touch Response ==========
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('touchstart', function() {
            this.style.transform = 'scale(0.95)';
        });

        button.addEventListener('touchend', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // ========== Mobile Image Loading ==========
    if ('loading' in HTMLImageElement.prototype) {
        const images = document.querySelectorAll('img[loading="lazy"]');
        images.forEach(img => {
            img.src = img.dataset.src || img.src;
        });
    }

    // ========== Viewport Height Fix for Mobile Browsers ==========
    function setVH() {
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }

    setVH();
    window.addEventListener('resize', setVH);
    window.addEventListener('orientationchange', setVH);

    console.log('🚀 Mobile JavaScript loaded successfully!');
});

// ========== Add Button Click Animation CSS ==========
const style = document.createElement('style');
style.textContent = `
    .btn-clicked {
        animation: btnClick 0.3s ease;
    }

    @keyframes btnClick {
        0% { transform: scale(1); }
        50% { transform: scale(0.95); }
        100% { transform: scale(1); }
    }

    .scroll-indicator {
        text-align: center;
        padding: 0.5rem;
        background: #fff3cd;
        color: #856404;
        font-size: 0.85rem;
        border-radius: 5px;
        margin-bottom: 0.5rem;
    }

    .menu-open {
        overflow: hidden;
    }
`;
document.head.appendChild(style);
