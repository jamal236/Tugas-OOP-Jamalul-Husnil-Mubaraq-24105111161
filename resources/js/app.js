
import './bootstrap';

/* =================================
   VELOTRACK - INTERACTIVE SCRIPT
================================= */

document.addEventListener('DOMContentLoaded', () => {

    // MOBILE NAVIGATION
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const navLinks = document.querySelectorAll('.nav-link');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('open');

            const isOpen = navMenu.classList.contains('open');

            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu' : 'Buka menu'
            );
        });

        navLinks.forEach((link) => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu');
            });
        });

        document.addEventListener('click', (event) => {
            if (
                !menuToggle.contains(event.target) &&
                !navMenu.contains(event.target)
            ) {
                navMenu.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu');
            }
        });
    }

    // NAVBAR SCROLL EFFECT
    const navbar = document.getElementById('navbar');

    function updateNavbar() {
        if (!navbar) return;

        navbar.classList.toggle('scrolled', window.scrollY > 20);
    }

    window.addEventListener('scroll', updateNavbar, { passive: true });
    updateNavbar();

    // SCROLL REVEAL ANIMATION
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -35px 0px'
            }
        );

        revealElements.forEach((element) => {
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach((element) => {
            element.classList.add('visible');
        });
    }

    // ACTIVE NAVIGATION BASED ON SECTION
    const sections = document.querySelectorAll('main section[id]');

    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        navLinks.forEach((link) => {
                            link.classList.toggle(
                                'active',
                                link.getAttribute('href') === `#${entry.target.id}`
                            );
                        });
                    }
                });
            },
            {
                rootMargin: '-30% 0px -60% 0px'
            }
        );

        sections.forEach((section) => {
            sectionObserver.observe(section);
        });
    }

 
    // =================================
    // VELOTRACK - CLICKABLE CAR SLIDER
    // =================================

    const carSlider = document.getElementById('carSlider');
    const carSlides = document.querySelectorAll('.car-slide');
    const sliderDots = document.querySelectorAll('.slider-dot');

    if (carSlider && carSlides.length > 0) {
        let currentSlide = 0;
        let sliderInterval;

        function showCarSlide(index) {
            currentSlide = (index + carSlides.length) % carSlides.length;

            carSlides.forEach((slide, i) => {
                slide.classList.toggle('active', i === currentSlide);
            });

            sliderDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentSlide);
            });
        }

        function nextCar() {
            showCarSlide(currentSlide + 1);
        }

        function restartAutoSlide() {
            clearInterval(sliderInterval);
            sliderInterval = setInterval(nextCar, 4000);
        }

        // Klik di bagian gambar untuk berganti mobil
        carSlider.addEventListener('click', () => {
            nextCar();
            restartAutoSlide();
        });

        // Klik titik indikator
        sliderDots.forEach((dot, index) => {
            dot.addEventListener('click', (event) => {
                event.stopPropagation();
                showCarSlide(index);
                restartAutoSlide();
            });
        });

        showCarSlide(0);
        restartAutoSlide();
    }

    // =================================
    // VELOTRACK - LIGHT & DARK MODE
    // =================================

    const themeButtons = document.querySelectorAll(
        '#themeToggle, #loginThemeToggle'
    );

    // Ambil tema yang tersimpan
    const savedTheme = localStorage.getItem('velotrack-theme');

    // Terapkan tema awal
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
    } else {
        document.body.classList.remove('dark-mode');
    }

    // Perbarui semua ikon tema
    function updateThemeIcons() {
        const isDark = document.body.classList.contains('dark-mode');

        themeButtons.forEach((button) => {
            const icon = button.querySelector('span');

            if (icon) {
                icon.textContent = isDark ? '☾' : '☀';
            }

            button.setAttribute(
                'aria-label',
                isDark ? 'Aktifkan Light Mode' : 'Aktifkan Dark Mode'
            );

            button.setAttribute('title', isDark ? 'Light Mode' : 'Dark Mode');
        });
    }

    updateThemeIcons();

    // Event klik untuk setiap tombol tema
    themeButtons.forEach((button) => {
        button.addEventListener('click', () => {

            document.body.classList.toggle('dark-mode');

            const isDark = document.body.classList.contains('dark-mode');

            localStorage.setItem(
                'velotrack-theme',
                isDark ? 'dark' : 'light'
            );

            updateThemeIcons();
        });
    });



});
