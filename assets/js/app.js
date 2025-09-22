// Aplicación Principal - Calendario Cultural

class CalendarioApp {
    constructor() {
        this.currentPage = 1;
        this.currentLimit = 12;
        this.currentPais = null;
        this.currentMode = 'destacados'; // 'destacados' o 'todos'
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
        this.currentView = 'list'; // 'list', 'grid', 'map'
        
        this.init();
    }

    async init() {
        this.showLoading(true);
        await this.loadAllEventos();
        this.loadLocationFilters();
        await this.setDefaultCountry();
        this.bindEvents();
        this.renderAllEventos();
        this.showLoading(false);
    }







    bindEvents() {
        // Filtros de ubicación
        document.getElementById('paisSelectorFilter').addEventListener('change', (e) => {
            this.filters.pais = e.target.value;
            this.loadProvincias();
            this.applyFilters();
        });

        document.getElementById('provinciaSelector').addEventListener('change', (e) => {
            this.filters.provincia = e.target.value;
            this.loadCiudades();
            this.applyFilters();
        });

        document.getElementById('ciudadSelector').addEventListener('change', (e) => {
            this.filters.ciudad = e.target.value;
            this.applyFilters();
        });
        


        // View mode buttons
        document.querySelectorAll('.bt_filters').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const view = e.currentTarget.dataset.view;
                this.setViewMode(view);
            });
        });
        
        // Category navigation
        document.getElementById('cat_nav').addEventListener('click', (e) => {
            e.preventDefault();
            if (e.target.tagName === 'A') {
                // Remove active class from all links
                document.querySelectorAll('#cat_nav a').forEach(link => link.removeAttribute('id'));
                // Add active to clicked link
                e.target.id = 'active';
                
                // Filter by category if needed
                const categoryText = e.target.textContent.trim();
                if (categoryText.includes('Todos los eventos')) {
                    this.applyFilters();
                } else {
                    const category = categoryText.split(' ')[0]; // Get first word
                    this.filteredEventos = this.eventos.filter(evento => {
                        // Apply location filters first
                        if (this.filters.pais && this.filters.pais !== '' && evento.pais !== this.filters.pais) return false;
                        if (this.filters.provincia && this.filters.provincia !== '' && evento.provincia !== this.filters.provincia) return false;
                        if (this.filters.ciudad && this.filters.ciudad !== '' && evento.ciudad !== this.filters.ciudad) return false;
                        // Then apply category filter
                        return evento.categoria_nombre && evento.categoria_nombre.toLowerCase().includes(category.toLowerCase());
                    });
                    this.renderFilteredEventos();
                }
            }
        });
    }











    createEventoCard(evento) {
        const fecha = new Date(evento.fecha_inicio);
        const dia = fecha.toLocaleDateString('es-ES', { day: '2-digit' });
        const mes = fecha.toLocaleDateString('es-ES', { month: 'short' }).toUpperCase();
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = evento.imagen || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';
        const destacadoBadge = evento.destacado ? '<span class="ribbon_3 popular">Destacado</span>' : '';
        const precio = evento.precio ? `$${evento.precio}` : 'Gratis';

        return `
            <div class="col-lg-12 mb-4">
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
                    ${destacadoBadge}
                    <div class="row">
                        <div class="col-lg-4 col-md-4 position-relative">
                            <div class="img_list">
                                <img src="${imagenUrl}" alt="${evento.titulo}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4='">
                                <div class="evento-fecha-corner">
                                    <div class="fecha-dia">${dia}</div>
                                    <div class="fecha-mes">${mes}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="tour_list_desc">
                                <h3><strong>${evento.titulo}</strong></h3>
                                ${evento.resumen ? `<p>${this.truncateText(evento.resumen, 120)}</p>` : ''}
                                <ul class="add_info">
                                    <li><div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-calendar"></i></span>
                                        <div class="tooltip-content">${fecha.toLocaleDateString('es-ES')} - ${horaFormateada}</div>
                                    </div></li>
                                    ${evento.ciudad ? `<li><div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-geo-alt"></i></span>
                                        <div class="tooltip-content">${evento.ciudad}${evento.pais ? ', ' + evento.pais : ''}</div>
                                    </div></li>` : ''}
                                    ${evento.categoria_nombre ? `<li><div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-tag"></i></span>
                                        <div class="tooltip-content">${evento.categoria_nombre}</div>
                                    </div></li>` : ''}
                                    ${evento.centro_cultural_nombre ? `<li><div class="tooltip_styled tooltip-effect-4">
                                        <span class="tooltip-item"><i class="bi bi-building"></i></span>
                                        <div class="tooltip-content">${evento.centro_cultural_nombre}</div>
                                    </div></li>` : ''}
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2">
                            <div class="price_list">
                                <div><span class="normal_price_list">${precio}</span></div>
                                <p><a href="#" class="btn_1 outline" onclick="app.showEventoDetail(${evento.id})">Ver detalles</a></p>
                                ${evento.latitud && evento.longitud ? `<p><a href="#" class="btn_1" onclick="viewEventOnMap(${evento.id})">Ver en mapa</a></p>` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }





    showEventoDetail(eventoId) {
        // TODO: Implementar modal o página de detalle
        console.log('Mostrar detalle del evento:', eventoId);
        alert('Funcionalidad de detalle en desarrollo');
    }

    showLoading(show) {
        document.getElementById('loading').style.display = show ? 'block' : 'none';
        document.getElementById('eventosContainer').style.display = show ? 'none' : 'block';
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
                        imagen: evento.imagen_destacada ? `/calendario-cultural/${evento.imagen_destacada}` : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=',
                        slug: evento.meta_slug || evento.slug,
                        latitud: evento.latitud || evento.latitude || null,
                        longitud: evento.longitud || evento.longitude || null
                    }));
                    this.filteredEventos = [...this.eventos];
                    console.log('Loaded eventos:', this.eventos.length);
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
        
        paises.forEach(pais => {
            const option = document.createElement('option');
            option.value = pais;
            option.textContent = pais;
            paisSelector.appendChild(option);
        });
    }
    
    loadProvincias() {
        const provinciaSelector = document.getElementById('provinciaSelector');
        const ciudadSelector = document.getElementById('ciudadSelector');
        
        provinciaSelector.innerHTML = '<option value="">Todas las provincias</option>';
        ciudadSelector.innerHTML = '<option value="">Todas las ciudades</option>';
        
        if (this.filters.pais) {
            const provincias = [...new Set(
                this.eventos
                    .filter(e => e.pais === this.filters.pais)
                    .map(e => e.provincia)
                    .filter(p => p)
            )].sort();
            
            provincias.forEach(provincia => {
                const option = document.createElement('option');
                option.value = provincia;
                option.textContent = provincia;
                provinciaSelector.appendChild(option);
            });
        }
    }
    
    loadCiudades() {
        const ciudadSelector = document.getElementById('ciudadSelector');
        ciudadSelector.innerHTML = '<option value="">Todas las ciudades</option>';
        
        if (this.filters.pais && this.filters.provincia) {
            const ciudades = [...new Set(
                this.eventos
                    .filter(e => e.pais === this.filters.pais && e.provincia === this.filters.provincia)
                    .map(e => e.ciudad)
                    .filter(c => c)
            )].sort();
            
            ciudades.forEach(ciudad => {
                const option = document.createElement('option');
                option.value = ciudad;
                option.textContent = ciudad;
                ciudadSelector.appendChild(option);
            });
        }
    }
    
    renderAllEventos() {
        const container = document.getElementById('eventosContainer');
        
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

        container.innerHTML = this.eventos.map(evento => this.createEventoCard(evento)).join('');
        this.updateResultCount();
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
            if (this.currentView === 'grid') {
                container.className = 'row';
                container.innerHTML = this.filteredEventos.map(evento => this.createEventoGridCard(evento)).join('');
            } else {
                container.className = '';
                container.innerHTML = this.filteredEventos.map(evento => this.createEventoCard(evento)).join('');
            }
        }
        
        this.updateResultCount();
    }
    
    setViewMode(mode) {
        this.currentView = mode;
        
        // Update active button
        document.querySelectorAll('.bt_filters').forEach(btn => btn.classList.remove('active'));
        document.querySelector(`[data-view="${mode}"]`).classList.add('active');
        
        const mapContainer = document.getElementById('collapseMap');
        const eventosContainer = document.getElementById('eventosContainer');
        const mapButton = document.querySelector('.btn-success');
        
        if (mode === 'map') {
            mapContainer.classList.add('show');
            eventosContainer.style.display = 'none';
            mapButton.innerHTML = '<i class="bi bi-list me-2"></i>Ver lista';
            this.mapVisible = true;
            setTimeout(() => this.initMap(), 100);
        } else {
            mapContainer.classList.remove('show');
            eventosContainer.style.display = 'block';
            mapButton.innerHTML = '<i class="bi bi-map me-2"></i>Ver en mapa';
            this.mapVisible = false;
            this.renderFilteredEventos();
        }
    }
    
    createEventoGridCard(evento) {
        const fecha = new Date(evento.fecha_inicio);
        const dia = fecha.toLocaleDateString('es-ES', { day: '2-digit' });
        const mes = fecha.toLocaleDateString('es-ES', { month: 'short' }).toUpperCase();
        const imagenUrl = evento.imagen || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';
        const destacadoBadge = evento.destacado ? '<span class="ribbon_3 popular">Destacado</span>' : '';
        const precio = evento.precio ? `$${evento.precio}` : 'Gratis';

        return `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="box_grid wow fadeIn" data-wow-delay="0.1s">
                    ${destacadoBadge}
                    <figure>
                        <img src="${imagenUrl}" class="img-fluid" alt="${evento.titulo}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4='">
                        <div class="evento-fecha-corner">
                            <div class="fecha-dia">${dia}</div>
                            <div class="fecha-mes">${mes}</div>
                        </div>
                    </figure>
                    <div class="wrapper">
                        <div class="cat_nav">
                            <div class="cat_nav_item">
                                <a href="#"><i class="bi bi-tag"></i> ${evento.categoria_nombre || 'Evento'}</a>
                            </div>
                        </div>
                        <h3><a href="#" onclick="app.showEventoDetail(${evento.id})">${evento.titulo}</a></h3>
                        <p>${evento.resumen ? this.truncateText(evento.resumen, 100) : 'Sin descripción disponible'}...</p>
                        <span class="price"><i class="bi bi-geo-alt"></i> ${evento.ciudad || 'Ubicación no disponible'}</span>
                    </div>
                    <ul>
                        <li><i class="bi bi-currency-dollar"></i> ${precio}</li>
                        <li><div class="score"><span>Fecha<em>${fecha.toLocaleDateString('es-ES')}</em></span></div></li>
                        ${evento.latitud && evento.longitud ? `<li><a href="#" class="btn btn-sm btn-outline-primary" onclick="viewEventOnMap(${evento.id})"><i class="bi bi-geo-alt"></i> Ver en mapa</a></li>` : ''}
                    </ul>
                </div>
            </div>
        `;
    }
    
    async setDefaultCountry() {
        try {
            // Detectar país por IP
            const response = await fetch('https://ipapi.co/json/');
            const data = await response.json();
            const userCountry = data.country_name;
            console.log('User country detected:', userCountry);
            
            const paisSelector = document.getElementById('paisSelectorFilter');
            if (paisSelector && this.eventos.length > 0) {
                const paises = [...new Set(this.eventos.map(e => e.pais).filter(p => p))].sort();
                console.log('Available countries:', paises);
                
                // Buscar coincidencia exacta o parcial
                let detectedCountry = paises.find(p => p === userCountry) || 
                                    paises.find(p => p.includes('Ecuador'));
                
                if (detectedCountry) {
                    paisSelector.value = detectedCountry;
                    this.filters.pais = detectedCountry;
                    this.loadProvincias();
                    this.applyFilters();
                    console.log('Default country set:', detectedCountry);
                }
            }
        } catch (error) {
            console.log('Could not detect country, showing all events');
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
        if (!this.map) {
            this.map = L.map('map').setView([-0.2201641, -78.5123274], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(this.map);
        }
        
        // Clear existing markers
        this.markers.forEach(marker => this.map.removeLayer(marker));
        this.markers = [];
        
        // Add markers for filtered events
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
        
        // Fit map to markers
        if (this.markers.length > 0) {
            const group = new L.featureGroup(this.markers);
            this.map.fitBounds(group.getBounds().pad(0.1));
        } else {
            this.map.setView([-0.2201641, -78.5123274], 6);
        }
    }

}

// Toggle map view function
function toggleMapView() {
    const app = window.app;
    if (app.mapVisible) {
        app.setViewMode('list');
    } else {
        app.setViewMode('map');
    }
}

// View event on map function
function viewEventOnMap(eventoId) {
    const app = window.app;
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
    
    // Switch to map view
    toggleMapView();
    
    // Wait for map to initialize then focus on the specific event
    setTimeout(() => {
        if (app.map) {
            app.map.setView([lat, lng], 16);
            
            // Find and open the popup for this event
            app.markers.forEach(marker => {
                const markerLatLng = marker.getLatLng();
                if (Math.abs(markerLatLng.lat - lat) < 0.0001 && Math.abs(markerLatLng.lng - lng) < 0.0001) {
                    marker.openPopup();
                }
            });
        }
    }, 500);
}

// Inicializar aplicación cuando el DOM esté listo
// Comentado para evitar doble inicialización con city-theme-enhanced.js
// document.addEventListener('DOMContentLoaded', () => {
//     window.app = new CalendarioApp();
// });