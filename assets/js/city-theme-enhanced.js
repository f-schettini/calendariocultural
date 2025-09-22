// ========================================
// CALENDARIO CULTURAL - ENHANCED CITY THEME JS
// ========================================

class CityThemeEnhanced {
    constructor() {
        this.init();
    }

    init() {
        this.initPreloader();
        this.initTooltips();
        this.initWishlist();
        this.initAnimations();
        this.initFilters();
        this.initBackToTop();
    }

    // Preloader
    initPreloader() {
        // Hide preloader immediately when DOM is ready
        const preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.style.display = 'none';
        }
        
        // Also hide on window load as backup
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        });
    }

    // Enhanced Tooltips
    initTooltips() {
        const tooltips = document.querySelectorAll('.tooltip_styled');
        
        tooltips.forEach(tooltip => {
            const content = tooltip.querySelector('.tooltip-content');
            if (!content) return;

            tooltip.addEventListener('mouseenter', () => {
                // Hide other tooltips
                document.querySelectorAll('.tooltip-content').forEach(t => {
                    if (t !== content) {
                        t.style.opacity = '0';
                        t.style.visibility = 'hidden';
                    }
                });

                // Show current tooltip
                content.style.opacity = '1';
                content.style.visibility = 'visible';
            });

            tooltip.addEventListener('mouseleave', () => {
                content.style.opacity = '0';
                content.style.visibility = 'hidden';
            });
        });
    }

    // Wishlist functionality
    initWishlist() {
        const wishlistBtns = document.querySelectorAll('.wishlist a');
        
        wishlistBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                
                const isActive = btn.classList.contains('active');
                
                if (isActive) {
                    btn.classList.remove('active');
                    btn.innerHTML = '+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span>';
                    btn.style.background = 'rgba(255,255,255,0.9)';
                    btn.style.color = '#666';
                } else {
                    btn.classList.add('active');
                    btn.innerHTML = '♥<span class="tooltip-content-flip"><span class="tooltip-back">Remove from wishlist</span></span>';
                    btn.style.background = '#e74c3c';
                    btn.style.color = 'white';
                }

                // Animation
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    btn.style.transform = 'scale(1)';
                }, 200);

                // Show notification
                this.showNotification(isActive ? 'Removed from wishlist' : 'Added to wishlist');
            });
        });
    }

    // Scroll animations
    initAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fadeIn');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe all event cards
        document.querySelectorAll('.strip_all_tour_list').forEach(card => {
            observer.observe(card);
        });
    }

    // Enhanced filters
    initFilters() {
        // Category filters
        const categoryLinks = document.querySelectorAll('#cat_nav a');
        categoryLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Remove active class from all
                categoryLinks.forEach(l => l.removeAttribute('id'));
                
                // Add active to clicked
                link.id = 'active';
                
                // Filter events (integrate with main app)
                const category = link.textContent.trim().split('(')[0].trim();
                this.filterByCategory(category);
            });
        });

        // Price range filter
        this.initPriceRange();
        
        // Rating filters
        this.initRatingFilters();
    }

    initPriceRange() {
        const rangeInput = document.getElementById('range');
        if (!rangeInput) return;

        // Create a simple range slider
        rangeInput.type = 'range';
        rangeInput.min = '0';
        rangeInput.max = '200';
        rangeInput.value = '100';
        rangeInput.style.width = '100%';
        rangeInput.style.background = `linear-gradient(to right, var(--kt-primary) 0%, var(--kt-primary) 50%, var(--kt-gray-300) 50%, var(--kt-gray-300) 100%)`;

        // Add value display
        const valueDisplay = document.createElement('div');
        valueDisplay.style.textAlign = 'center';
        valueDisplay.style.marginTop = '10px';
        valueDisplay.style.fontWeight = '600';
        valueDisplay.style.color = 'var(--kt-primary)';
        valueDisplay.textContent = `$0 - $${rangeInput.value}`;
        rangeInput.parentNode.appendChild(valueDisplay);

        rangeInput.addEventListener('input', (e) => {
            const value = e.target.value;
            valueDisplay.textContent = `$0 - $${value}`;
            
            // Update slider background
            const percentage = (value / rangeInput.max) * 100;
            rangeInput.style.background = `linear-gradient(to right, var(--kt-primary) 0%, var(--kt-primary) ${percentage}%, var(--kt-gray-300) ${percentage}%, var(--kt-gray-300) 100%)`;
            
            // Filter by price
            this.filterByPrice(value);
        });
    }

    initRatingFilters() {
        const ratingCheckboxes = document.querySelectorAll('.filter_type .container_check input[type="checkbox"]');
        
        ratingCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.filterByRating();
            });
        });
    }

    // Filter methods (integrate with main app)
    filterByCategory(category) {
        if (window.app && window.app.filterByCategory) {
            window.app.filterByCategory(category);
        }
        console.log('Filtering by category:', category);
    }

    filterByPrice(maxPrice) {
        if (window.app && window.app.filterByPrice) {
            window.app.filterByPrice(maxPrice);
        }
        console.log('Filtering by price:', maxPrice);
    }

    filterByRating() {
        const selectedRatings = [];
        document.querySelectorAll('.filter_type .container_check input[type="checkbox"]:checked').forEach(checkbox => {
            const ratingStars = checkbox.parentNode.querySelectorAll('.rating i.voted').length;
            selectedRatings.push(ratingStars);
        });
        
        if (window.app && window.app.filterByRating) {
            window.app.filterByRating(selectedRatings);
        }
        console.log('Filtering by ratings:', selectedRatings);
    }

    // Back to top button
    initBackToTop() {
        // Create back to top button
        const backToTop = document.createElement('div');
        backToTop.id = 'toTop';
        backToTop.innerHTML = '<i class="bi bi-arrow-up"></i>';
        backToTop.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--kt-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            font-size: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        `;
        document.body.appendChild(backToTop);

        // Show/hide on scroll
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.style.opacity = '1';
                backToTop.style.visibility = 'visible';
            } else {
                backToTop.style.opacity = '0';
                backToTop.style.visibility = 'hidden';
            }
        });

        // Scroll to top on click
        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Notification system
    showNotification(message, type = 'success') {
        // Remove existing notifications
        document.querySelectorAll('.notification').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            z-index: 10000;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }

    // Enhanced card creation for integration with main app
    createEnhancedEventCard(evento) {
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const dia = fecha.toLocaleDateString('es-ES', { day: '2-digit' });
        const mes = fecha.toLocaleDateString('es-ES', { month: 'short' }).toUpperCase();
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = (evento.imagen_destacada || evento.imagen) 
            ? `/calendario-cultural/${evento.imagen_destacada || evento.imagen}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ci4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';

        const isDestacado = evento.destacado;
        const rating = evento.rating || 4;
        const reviewCount = evento.review_count || Math.floor(Math.random() * 100) + 10;

        return `
            <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
                <div class="row">
                    <div class="col-lg-4 col-md-4 position-relative">
                        ${isDestacado ? '<div class="ribbon_3 popular"><span>Popular</span></div>' : ''}
                        <div class="wishlist">
                            <a class="tooltip_flip tooltip-effect-1" href="javascript:void(0);">+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span></a>
                        </div>
                        <div class="img_list">
                            <a href="javascript:void(0);" onclick="app.showEventoDetail(${evento.id})">
                                <img src="${imagenUrl}" alt="${evento.titulo}">
                                <div class="short_info">
                                    <i class="bi bi-calendar-event"></i>${evento.categoria_nombre || 'Evento'}
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="tour_list_desc">
                            <div class="rating">
                                ${this.generateStars(rating)}
                                <small>(${reviewCount})</small>
                            </div>
                            <h3><strong>${evento.titulo}</strong></h3>
                            <p>${this.truncateText(evento.resumen || evento.descripcion || 'Descripción del evento cultural', 120)}</p>
                            <ul class="add_info">
                                <li>
                                    <div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-clock"></i></span>
                                        <div class="tooltip-content">
                                            <h4>Horario</h4>
                                            <strong>Fecha:</strong> ${fecha.toLocaleDateString('es-ES')}<br>
                                            <strong>Hora:</strong> ${horaFormateada}
                                        </div>
                                    </div>
                                </li>
                                ${evento.centro_cultural_nombre ? `
                                <li>
                                    <div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-building"></i></span>
                                        <div class="tooltip-content">
                                            <h4>Ubicación</h4>
                                            ${evento.centro_cultural_nombre}<br>
                                            ${evento.ciudad_nombre ? evento.ciudad_nombre + ', ' : ''}${evento.pais_nombre || ''}
                                        </div>
                                    </div>
                                </li>
                                ` : ''}
                                <li>
                                    <div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-tag"></i></span>
                                        <div class="tooltip-content">
                                            <h4>Categoría</h4>
                                            ${evento.categoria_nombre || 'Evento Cultural'}
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <div class="price_list">
                            <div>
                                ${evento.precio ? `
                                    <sup>$</sup>${evento.precio}
                                    ${evento.precio_original ? `<span class="normal_price_list">$${evento.precio_original}</span>` : ''}
                                    <small>*Por persona</small>
                                ` : '<span style="color: var(--kt-success); font-weight: 600;">GRATIS</span>'}
                                <p><a href="javascript:void(0);" onclick="app.showEventoDetail(${evento.id})" class="btn_1">Detalles</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    generateStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= rating) {
                stars += '<i class="bi bi-star-fill voted"></i>';
            } else {
                stars += '<i class="bi bi-star"></i>';
            }
        }
        return stars;
    }

    truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }
}

// Enhanced App Integration
class CalendarioAppEnhanced extends CalendarioApp {
    constructor() {
        super();
        this.cityTheme = new CityThemeEnhanced();
        this.viewMode = 'list'; // 'list' or 'grid'
    }

    // Override renderEventos to use enhanced cards
    renderEventos(eventos) {
        const container = document.getElementById('eventosContainer');
        
        if (!eventos || eventos.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <h4>No hay eventos disponibles</h4>
                        <p>No se encontraron eventos que coincidan con los criterios seleccionados.</p>
                    </div>
                </div>
            `;
            return;
        }

        if (this.viewMode === 'list') {
            // Use enhanced list view
            container.innerHTML = eventos.map(evento => 
                this.cityTheme.createEnhancedEventCard(evento)
            ).join('');
        } else {
            // Use original grid view
            container.innerHTML = eventos.map(evento => this.createEventoCard(evento)).join('');
        }
        
        // Update counter
        document.getElementById('eventosCount').textContent = eventos.length;
        
        // Initialize animations for new cards
        this.cityTheme.initAnimations();
    }

    // Toggle view mode
    toggleViewMode(mode) {
        this.viewMode = mode;
        this.loadEventos();
        
        // Update UI buttons
        document.querySelectorAll('.bt_filters').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-view="${mode}"]`)?.classList.add('active');
    }

    // Enhanced filter methods
    filterByCategory(category) {
        // Implementation for category filtering
        console.log('Enhanced category filter:', category);
        // Add your filtering logic here
    }

    filterByPrice(maxPrice) {
        // Implementation for price filtering
        console.log('Enhanced price filter:', maxPrice);
        // Add your filtering logic here
    }

    filterByRating(ratings) {
        // Implementation for rating filtering
        console.log('Enhanced rating filter:', ratings);
        // Add your filtering logic here
    }
}

// Initialize enhanced app when DOM is ready - DISABLED to prevent conflicts
// document.addEventListener('DOMContentLoaded', () => {
//     // Replace the original app with enhanced version
//     window.app = new CalendarioAppEnhanced();
// });