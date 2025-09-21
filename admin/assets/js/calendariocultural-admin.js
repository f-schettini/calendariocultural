// Metronic Admin Panel JavaScript
class MetronicAdmin {
    constructor() {
        this.init();
    }

    init() {
        this.initSidebar();
        this.initTooltips();
        this.initAnimations();
        this.initSearch();
    }

    initSidebar() {
        const sidebarToggle = document.getElementById('kt-sidebar-toggle');
        const sidebar = document.getElementById('kt-sidebar');
        const content = document.getElementById('kt-content');

        if (sidebarToggle && sidebar && content) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                content.classList.toggle('expanded');
                
                // Save state
                localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
            });

            // Restore state
            const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                content.classList.add('expanded');
            }
        }

        // Mobile sidebar
        const mobileToggle = document.getElementById('kt-sidebar-mobile-toggle');
        if (mobileToggle && sidebar) {
            mobileToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }

        // Close mobile sidebar on outside click
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 991.98 && sidebar) {
                if (!sidebar.contains(e.target) && (!mobileToggle || !mobileToggle.contains(e.target))) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }

    initTooltips() {
        // Initialize Bootstrap tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    initAnimations() {
        // Add animation classes to cards
        const cards = document.querySelectorAll('.kt-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('kt-animate');
            }, index * 100);
        });
    }

    initSearch() {
        const searchInput = document.getElementById('kt-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const searchTerm = e.target.value.toLowerCase();
                const menuItems = document.querySelectorAll('.kt-sidebar .nav-link');
                
                menuItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    const parent = item.closest('.nav-item');
                    
                    if (text.includes(searchTerm)) {
                        parent.style.display = 'block';
                    } else {
                        parent.style.display = 'none';
                    }
                });
            });
        }
    }

    // Utility methods
    showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 90px; right: 20px; z-index: 1050; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    confirmDelete(url, message = '¿Estás seguro de eliminar este elemento?') {
        if (confirm(message)) {
            window.location.href = url;
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.metronicAdmin = new MetronicAdmin();
});

// Global functions
function showNotification(message, type = 'success') {
    if (window.metronicAdmin) {
        window.metronicAdmin.showNotification(message, type);
    }
}

function confirmDelete(url, message) {
    if (window.metronicAdmin) {
        window.metronicAdmin.confirmDelete(url, message);
    }
}