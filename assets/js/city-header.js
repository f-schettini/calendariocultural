// City Header JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        setTimeout(() => {
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 300);
        }, 500);
    }

    // Mobile menu functionality
    const menuToggle = document.querySelector('.cmn-toggle-switch');
    const mainMenu = document.querySelector('.main-menu');
    const closeBtn = document.getElementById('close_in');
    const layer = document.querySelector('.layer');

    if (menuToggle && mainMenu) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            mainMenu.classList.add('active');
            layer.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeMenu();
        });
    }

    if (layer) {
        layer.addEventListener('click', function() {
            closeMenu();
        });
    }

    function closeMenu() {
        if (mainMenu) mainMenu.classList.remove('active');
        if (layer) layer.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Close menu on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 991) {
            closeMenu();
        }
    });

    // Search overlay functionality
    const searchBtn = document.querySelector('.search-overlay-menu-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Add search overlay functionality here if needed
            console.log('Search clicked');
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});