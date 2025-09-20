// ========================================
// RESPONSIVE MENU FUNCTIONALITY
// ========================================

class ResponsiveMenu {
    constructor() {
        this.mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        this.mobileMenu = document.querySelector('.mobile-menu');
        this.mobileNavLinks = document.querySelectorAll('.mobile-nav-menu a');
        this.desktopNavLinks = document.querySelectorAll('.nav-menu a');
        this.paisSelector = document.getElementById('paisSelector');
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.setActiveMenuItem();
        this.syncCountrySelectors();
    }

    bindEvents() {
        // Mobile menu toggle
        if (this.mobileMenuToggle) {
            this.mobileMenuToggle.addEventListener('click', () => {
                this.toggleMobileMenu();
            });
        }

        // Close mobile menu when clicking on links
        this.mobileNavLinks.forEach(link => {
            link.addEventListener('click', () => {
                this.closeMobileMenu();
            });
        });

        // Close mobile menu when clicking outside
        if (this.mobileMenu) {
            this.mobileMenu.addEventListener('click', (e) => {
                if (e.target === this.mobileMenu) {
                    this.closeMobileMenu();
                }
            });
        }

        // Handle escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.mobileMenu.classList.contains('active')) {
                this.closeMobileMenu();
            }
        });

        // Handle country selector
        if (this.paisSelector) {
            this.paisSelector.addEventListener('change', (e) => {
                this.handleCountryChange(e.target.value);
            });
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && this.mobileMenu.classList.contains('active')) {
                this.closeMobileMenu();
            }
        });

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
    }

    toggleMobileMenu() {
        const isActive = this.mobileMenu.classList.contains('active');
        
        if (isActive) {
            this.closeMobileMenu();
        } else {
            this.openMobileMenu();
        }
    }

    openMobileMenu() {
        this.mobileMenu.classList.add('active');
        this.mobileMenuToggle.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Focus management for accessibility
        const firstLink = this.mobileMenu.querySelector('a');
        if (firstLink) {
            setTimeout(() => firstLink.focus(), 300);
        }
    }

    closeMobileMenu() {
        this.mobileMenu.classList.remove('active');
        this.mobileMenuToggle.classList.remove('active');
        document.body.style.overflow = '';
    }

    setActiveMenuItem() {
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';
        
        // Remove active class from all links
        [...this.desktopNavLinks, ...this.mobileNavLinks].forEach(link => {
            link.classList.remove('active');
        });

        // Add active class to current page links
        [...this.desktopNavLinks, ...this.mobileNavLinks].forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPage || (currentPage === '' && href === 'index.html')) {
                link.classList.add('active');
            }
        });
    }

    syncCountrySelectors() {
        // This method is no longer needed since we only have one selector
        // The main app will populate the selector directly
    }

    handleCountryChange(countryId) {
        // Integrate with main app
        if (window.app && window.app.currentPais !== countryId) {
            window.app.currentPais = countryId;
            window.app.currentPage = 1;
            window.app.loadEventos();
        }
    }

    // Method to update active menu item programmatically
    updateActiveMenuItem(page) {
        [...this.desktopNavLinks, ...this.mobileNavLinks].forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === page) {
                link.classList.add('active');
            }
        });
    }

    // Method to show notification when navigating
    showNavigationFeedback(message) {
        const notification = document.createElement('div');
        notification.className = 'nav-notification';
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 80px;
            right: 20px;
            background: var(--kt-primary);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            z-index: 10000;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 2000);
    }
}

// Enhanced navigation functionality
class NavigationManager {
    constructor() {
        this.responsiveMenu = new ResponsiveMenu();
        this.init();
    }

    init() {
        this.handlePageNavigation();
        this.addScrollEffects();
    }

    handlePageNavigation() {
        // Handle navigation clicks
        document.querySelectorAll('.nav-menu a, .mobile-nav-menu a').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                
                // If it's an external link or anchor, let it proceed normally
                if (href.startsWith('http') || href.startsWith('#')) {
                    return;
                }

                // For internal pages, show loading feedback
                if (href !== window.location.pathname.split('/').pop()) {
                    this.responsiveMenu.showNavigationFeedback('Cargando página...');
                }
            });
        });
    }

    addScrollEffects() {
        let lastScrollTop = 0;
        const header = document.querySelector('.kt-header');
        
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Add/remove scrolled class for styling
            if (scrollTop > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            // Hide/show header on scroll (optional)
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }
            
            lastScrollTop = scrollTop;
        });
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.navigationManager = new NavigationManager();
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { ResponsiveMenu, NavigationManager };
}