// Aplicación Principal - Calendario Cultural

class CalendarioApp {
    constructor() {
        this.currentPage = 1;
        this.currentLimit = 12;
        this.currentPais = null;
        this.currentMode = 'destacados';
        this.currentSearch = '';
        this.currentFilters = {};
        this.bannerConfig = null;
        this.eventos = [];
        this.filteredEventos = [];
        this.filters = {
            pais: '',
            provincia: '',
            ciudad: ''
        };
        this.map = null;
        this.markers = [];
        this.mapVisible = false;
        this.currentView = 'list';
        
        this.init();
    }

    async init() {
        try {
            console.log('CalendarioApp init started');
            this.showLoading(true);
            await this.loadAllEventos();
            this.bindEvents();
            this.renderAllEventos();
            console.log('CalendarioApp init completed');
        } catch (error) {
            console.error('Error in init:', error);
            // Show error message to user
            const container = document.getElementById('eventosContainer');
            if (container) {
                container.innerHTML = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                            <h4 class="mt-3">Error al cargar eventos</h4>
                            <p class="text-muted">Hubo un problema al conectar con el servidor. Por favor, recarga la página.</p>
                            <button class="btn btn-primary" onclick="location.reload()">Recargar página</button>
                        </div>
                    </div>
                `;
            }
        } finally {
            this.showLoading(false);
        }
    }

    bindEvents() {
        // Filtros de ubicación
        const paisSelector = document.getElementById('paisSelectorFilter');
        if (paisSelector) {
            paisSelector.addEventListener('change', (e) => {
                this.filters.pais = e.target.value;
                this.loadProvincias();
                this.applyFilters();
            });
        }

        const provinciaSelector = document.getElementById('provinciaSelector');
        if (provinciaSelector) {
            provinciaSelector.addEventListener('change', (e) => {
                this.filters.provincia = e.target.value;
                this.loadCiudades();
                this.applyFilters();
            });
        }

        const ciudadSelector = document.getElementById('ciudadSelector');
        if (ciudadSelector) {
            ciudadSelector.addEventListener('change', (e) => {
                this.filters.ciudad = e.target.value;
                this.applyFilters();
            });
        }

        // View mode buttons
        document.querySelectorAll('.bt_filters').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const view = e.currentTarget.dataset.view;
                this.setViewMode(view);
            });
        });
        
        // Category navigation
        const catNav = document.getElementById('cat_nav');
        if (catNav) {
            catNav.addEventListener('click', (e) => {
                e.preventDefault();
                if (e.target.tagName === 'A') {
                    document.querySelectorAll('#cat_nav a').forEach(link => link.removeAttribute('id'));
                    e.target.id = 'active';
                    
                    const categoryText = e.target.textContent.trim();
                    if (categoryText.includes('Todos los eventos')) {
                        this.applyFilters();
                    } else {
                        const category = categoryText.split(' ')[0];
                        this.filteredEventos = this.eventos.filter(evento => {
                            if (this.filters.pais && this.filters.pais !== '' && evento.pais !== this.filters.pais) return false;
                            if (this.filters.provincia && this.filters.provincia !== '' && evento.provincia !== this.filters.provincia) return false;
                            if (this.filters.ciudad && this.filters.ciudad !== '' && evento.ciudad !== this.filters.ciudad) return false;
                            return evento.categoria_nombre && evento.categoria_nombre.toLowerCase().includes(category.toLowerCase());
                        });
                        this.renderFilteredEventos();
                    }
                }
            });
        }

        // Search functionality
        const searchBtn = document.getElementById('searchBtn');
        const searchInput = document.getElementById('searchInput');
        
        if (searchBtn) {
            searchBtn.addEventListener('click', () => this.performSearch());
        }
        
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.performSearch();
                }
            });
        }
    }

    performSearch() {
        const searchInput = document.getElementById('searchInput');
        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        
        if (searchTerm) {
            this.filteredEventos = this.eventos.filter(evento => 
                evento.titulo.toLowerCase().includes(searchTerm) ||
                (evento.resumen && evento.resumen.toLowerCase().includes(searchTerm)) ||
                (evento.descripcion && evento.descripcion.toLowerCase().includes(searchTerm))
            );
        } else {
            this.filteredEventos = [...this.eventos];
        }
        
        this.renderFilteredEventos();
    }

    createEventoCard(evento) {
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const dia = fecha.toLocaleDateString('es-ES', { day: '2-digit' });
        const mes = fecha.toLocaleDateString('es-ES', { month: 'short' }).toUpperCase();
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = evento.imagen || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';
        const destacadoBadge = evento.destacado ? '<div class="ribbon_3 popular"><span>Popular</span></div>' : '';
        const precio = evento.precio ? evento.precio : 'Gratis';

        return `
            <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
                <div class="row">
                    <div class="col-lg-4 col-md-4 position-relative">
                        ${destacadoBadge}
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
                                <i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i><i class="bi bi-star"></i>
                                <small>(${Math.floor(Math.random() * 50) + 10})</small>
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
                                ${precio !== 'Gratis' ? `
                                    <sup>$</sup>${precio}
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

    showEventoDetail(eventoId) {
        console.log('Mostrar detalle del evento:', eventoId);
        alert('Funcionalidad de detalle en desarrollo');
    }

    showLoading(show) {
        console.log('showLoading called with:', show);
        
        // Handle loading spinner
        const loading = document.getElementById('loading');
        if (loading) {
            loading.style.display = show ? 'block' : 'none';
            console.log('Loading element display set to:', loading.style.display);
        } else {
            console.warn('Loading element not found');
        }
        
        // Handle main container
        const container = document.getElementById('eventosContainer');
        if (container) {
            if (show) {
                container.style.opacity = '0.5';
            } else {
                container.style.opacity = '1';
                container.style.display = 'block';
            }
            console.log('Container visibility updated');
        } else {
            console.warn('Container element not found');
        }
        
        // Ensure page content is visible
        if (!show) {
            // Force show main content areas
            const mainAreas = ['header', '.container', 'footer'];
            mainAreas.forEach(selector => {
                const elements = document.querySelectorAll(selector);
                elements.forEach(el => {
                    el.style.visibility = 'visible';
                    el.style.opacity = '1';
                });
            });
        }
    }

    truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }
    
    async loadAllEventos() {
        try {
            const apiUrl = '/calendario-cultural/api/public';
            const response = await fetch(`${apiUrl}/eventos?limit=100`);
            
            if (response.ok) {
                const data = await response.json();
                console.log('API Response:', data);
                
                if (data.success && data.data) {
                    this.eventos = data.data.map(evento => ({
                        ...evento,
                        pais: evento.pais_nombre || evento.pais || '',
                        provincia: evento.provincia_nombre || evento.provincia || '',
                        ciudad: evento.ciudad_nombre || evento.ciudad || '',
                        imagen: evento.imagen_destacada ? `/calendario-cultural/${evento.imagen_destacada}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ci4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=',
                        slug: evento.meta_slug || evento.slug,
                        latitud: evento.latitud || evento.latitude || null,
                        longitud: evento.longitud || evento.longitude || null
                    }));
                    this.filteredEventos = [...this.eventos];
                    console.log('Loaded eventos:', this.eventos.length);
                    
                    this.loadLocationFilters();
                } else {
                    console.warn('No events data in response');
                    this.eventos = [];
                    this.filteredEventos = [];
                }
            } else {
                console.error('API response not ok:', response.status);
                this.eventos = [];
                this.filteredEventos = [];
            }
        } catch (error) {
            console.error('Error loading eventos from API:', error);
            this.eventos = [];
            this.filteredEventos = [];
        }
    }
    
    loadLocationFilters() {
        const paises = [...new Set(this.eventos.map(e => e.pais).filter(p => p))].sort();
        const paisSelector = document.getElementById('paisSelectorFilter');
        
        if (paisSelector) {
            paisSelector.innerHTML = '<option value="">Todos los países</option>';
            paises.forEach(pais => {
                const option = document.createElement('option');
                option.value = pais;
                option.textContent = pais;
                paisSelector.appendChild(option);
            });
        }
    }
    
    loadProvincias() {
        const provinciaSelector = document.getElementById('provinciaSelector');
        const ciudadSelector = document.getElementById('ciudadSelector');
        
        if (provinciaSelector) {
            provinciaSelector.innerHTML = '<option value="">Todas las provincias</option>';
        }
        if (ciudadSelector) {
            ciudadSelector.innerHTML = '<option value="">Todas las ciudades</option>';
        }
        
        if (this.filters.pais) {
            const provincias = [...new Set(
                this.eventos
                    .filter(e => e.pais === this.filters.pais)
                    .map(e => e.provincia)
                    .filter(p => p)
            )].sort();
            
            if (provinciaSelector) {
                provincias.forEach(provincia => {
                    const option = document.createElement('option');
                    option.value = provincia;
                    option.textContent = provincia;
                    provinciaSelector.appendChild(option);
                });
            }
        }
    }
    
    loadCiudades() {
        const ciudadSelector = document.getElementById('ciudadSelector');
        if (ciudadSelector) {
            ciudadSelector.innerHTML = '<option value="">Todas las ciudades</option>';
        }
        
        if (this.filters.pais && this.filters.provincia) {
            const ciudades = [...new Set(
                this.eventos
                    .filter(e => e.pais === this.filters.pais && e.provincia === this.filters.provincia)
                    .map(e => e.ciudad)
                    .filter(c => c)
            )].sort();
            
            if (ciudadSelector) {
                ciudades.forEach(ciudad => {
                    const option = document.createElement('option');
                    option.value = ciudad;
                    option.textContent = ciudad;
                    ciudadSelector.appendChild(option);
                });
            }
        }
    }
    
    renderAllEventos() {
        const container = document.getElementById('eventosContainer');
        console.log('renderAllEventos called, container:', container);
        console.log('eventos length:', this.eventos.length);
        
        if (!container) {
            console.error('eventosContainer not found!');
            return;
        }
        
        if (!this.eventos || this.eventos.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3">No hay eventos disponibles</h4>
                        <p class="text-muted">No se encontraron eventos en la base de datos.</p>
                    </div>
                </div>
            `;
            return;
        }

        const eventosHTML = this.eventos.map(evento => this.createEventoCard(evento)).join('');
        console.log('Generated HTML length:', eventosHTML.length);
        container.innerHTML = eventosHTML;
        this.updateResultCount();
        
        // Force hide loading
        const loading = document.getElementById('loading');
        if (loading) {
            loading.style.display = 'none';
            console.log('Loading manually hidden after render');
        }
    }
    
    applyFilters() {
        this.filteredEventos = this.eventos.filter(evento => {
            if (this.filters.pais && this.filters.pais !== '' && evento.pais !== this.filters.pais) return false;
            if (this.filters.provincia && this.filters.provincia !== '' && evento.provincia !== this.filters.provincia) return false;
            if (this.filters.ciudad && this.filters.ciudad !== '' && evento.ciudad !== this.filters.ciudad) return false;
            return true;
        });
        
        this.renderFilteredEventos();
    }
    
    renderFilteredEventos() {
        const container = document.getElementById('eventosContainer');
        if (!container) return;
        
        if (this.filteredEventos.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-funnel" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3">No hay eventos con estos filtros</h4>
                        <p class="text-muted">Intenta cambiar los filtros de ubicación.</p>
                    </div>
                </div>
            `;
        } else {
            container.innerHTML = this.filteredEventos.map(evento => this.createEventoCard(evento)).join('');
        }
        
        this.updateResultCount();
        
        // Force hide loading
        const loading = document.getElementById('loading');
        if (loading) {
            loading.style.display = 'none';
        }
    }
    
    setViewMode(mode) {
        this.currentView = mode;
        
        document.querySelectorAll('.bt_filters').forEach(btn => btn.classList.remove('active'));
        const activeBtn = document.querySelector(`[data-view="${mode}"]`);
        if (activeBtn) activeBtn.classList.add('active');
        
        const mapContainer = document.getElementById('collapseMap');
        const eventosContainer = document.getElementById('eventosContainer');
        const mapButton = document.querySelector('.btn-success');
        
        if (mode === 'map') {
            if (mapContainer) mapContainer.classList.add('show');
            if (eventosContainer) eventosContainer.style.display = 'none';
            if (mapButton) mapButton.innerHTML = '<i class="bi bi-list me-2"></i>Ver lista';
            this.mapVisible = true;
            setTimeout(() => this.initMap(), 100);
        } else {
            if (mapContainer) mapContainer.classList.remove('show');
            if (eventosContainer) eventosContainer.style.display = 'block';
            if (mapButton) mapButton.innerHTML = '<i class="bi bi-map me-2"></i>Ver en mapa';
            this.mapVisible = false;
            this.renderFilteredEventos();
        }
    }
    
    updateResultCount() {
        const totalEventos = document.getElementById('totalEventos');
        if (totalEventos) {
            const count = this.filteredEventos.length > 0 ? this.filteredEventos.length : this.eventos.length;
            totalEventos.textContent = `(${count})`;
        }
    }
    
    initMap() {
        if (typeof L === 'undefined') return;
        
        if (!this.map) {
            this.map = L.map('map').setView([-0.2201641, -78.5123274], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(this.map);
        }
        
        this.markers.forEach(marker => this.map.removeLayer(marker));
        this.markers = [];
        
        const eventsToShow = this.filteredEventos.length > 0 ? this.filteredEventos : this.eventos;
        eventsToShow.forEach(evento => {
            const lat = parseFloat(evento.latitud);
            const lng = parseFloat(evento.longitud);
            
            if (lat && lng && !isNaN(lat) && !isNaN(lng)) {
                const fecha = new Date(evento.fecha_inicio);
                const fechaFormateada = fecha.toLocaleDateString('es-ES');
                const precio = evento.precio ? `$${evento.precio}` : 'Gratis';
                
                const marker = L.marker([lat, lng])
                    .bindPopup(`
                        <div class="map-popup">
                            <h6>${evento.titulo}</h6>
                            <p class="mb-1"><i class="bi bi-calendar"></i> ${fechaFormateada}</p>
                            <p class="mb-1"><i class="bi bi-geo-alt"></i> ${evento.ciudad || 'Ubicación no disponible'}</p>
                            ${evento.centro_cultural_nombre ? `<p class="mb-1"><i class="bi bi-building"></i> ${evento.centro_cultural_nombre}</p>` : ''}
                            <p class="mb-0"><i class="bi bi-currency-dollar"></i> ${precio}</p>
                        </div>
                    `)
                    .addTo(this.map);
                this.markers.push(marker);
            }
        });
        
        if (this.markers.length > 0) {
            const group = new L.featureGroup(this.markers);
            this.map.fitBounds(group.getBounds().pad(0.1));
        } else {
            this.map.setView([-0.2201641, -78.5123274], 6);
        }
    }
}

function toggleMapView() {
    const app = window.app;
    if (app && app.mapVisible) {
        app.setViewMode('list');
    } else if (app) {
        app.setViewMode('map');
    }
}

function viewEventOnMap(eventoId) {
    const app = window.app;
    if (!app) return;
    
    const evento = app.eventos.find(e => e.id == eventoId);
    
    if (!evento) {
        console.error('Evento not found:', eventoId);
        return;
    }
    
    const lat = parseFloat(evento.latitud);
    const lng = parseFloat(evento.longitud);
    
    if (!lat || !lng || isNaN(lat) || isNaN(lng)) {
        alert('Este evento no tiene coordenadas disponibles');
        return;
    }
    
    toggleMapView();
    
    setTimeout(() => {
        if (app.map) {
            app.map.setView([lat, lng], 16);
            
            app.markers.forEach(marker => {
                const markerLatLng = marker.getLatLng();
                if (Math.abs(markerLatLng.lat - lat) < 0.0001 && Math.abs(markerLatLng.lng - lng) < 0.0001) {
                    marker.openPopup();
                }
            });
        }
    }, 500);
}

// Initialize app
document.addEventListener('DOMContentLoaded', () => {
    window.app = new CalendarioApp();
});