// Aplicación Mejorada - Calendario Cultural
console.log('App Enhanced loading...');

class CalendarioAppEnhanced {
    constructor() {
        console.log('CalendarioAppEnhanced constructor');
        this.eventos = [];
        this.filteredEventos = [];
        this.categorias = [];
        this.filters = { pais: '', provincia: '', ciudad: '', categoria: '' };
        this.map = null;
        this.markers = [];
        this.mapVisible = true; // Start with map visible
        this.init();
    }

    async init() {
        console.log('CalendarioAppEnhanced init started');
        
        // Ensure content is visible first
        this.ensureContentVisible();
        
        try {
            // Load data
            await Promise.all([
                this.loadEventos(),
                this.loadCategorias()
            ]);
            
            // Load filters based on events
            this.loadFiltersFromEvents();
            
            // Initialize map first since it's visible by default
            this.initMap();
            
            // Render content
            this.renderEventos();
            this.bindEvents();
            
            // Update map markers after events are loaded
            setTimeout(() => this.updateMapMarkers(), 200);
            
            console.log('CalendarioAppEnhanced init completed successfully');
        } catch (error) {
            console.error('Error in CalendarioAppEnhanced init:', error);
            this.showError();
        }
    }

    ensureContentVisible() {
        console.log('Ensuring content visibility...');
        
        // Hide preloader
        const preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.style.display = 'none';
        }
        
        // Hide layer
        const layer = document.querySelector('.layer');
        if (layer) {
            layer.style.display = 'none';
        }
        
        // Show main elements
        const elements = ['header', '.container', 'footer', 'main'];
        elements.forEach(selector => {
            const els = document.querySelectorAll(selector);
            els.forEach(el => {
                el.style.visibility = 'visible';
                el.style.opacity = '1';
                if (el.style.display === 'none') {
                    el.style.display = '';
                }
            });
        });
        
        // Show body
        document.body.style.visibility = 'visible';
        document.body.style.opacity = '1';
        
        console.log('Content visibility ensured');
    }

    async loadEventos() {
        console.log('Loading eventos...');
        
        try {
            // Detectar URL base correcta
            const isProduction = !window.location.hostname.includes('localhost');
            const baseUrl = isProduction ? '' : '/calendario-cultural';
            const apiUrl = `${window.location.origin}${baseUrl}/api/public/eventos?limit=50&_t=${Date.now()}`;
            
            console.log('API URL:', apiUrl);
            const response = await fetch(apiUrl, {
                cache: 'no-cache',
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache',
                    'Expires': '0'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                console.log('API Response:', data);
                
                if (data.success && data.data) {
                    this.eventos = data.data;
                    this.filteredEventos = [...this.eventos];
                    console.log('Loaded', this.eventos.length, 'eventos');
                } else {
                    console.warn('No events data in response');
                    this.eventos = [];
                    this.filteredEventos = [];
                }
            } else {
                console.error('API response not ok:', response.status, response.statusText);
                const errorText = await response.text();
                console.error('Error response:', errorText);
                this.eventos = [];
                this.filteredEventos = [];
            }
        } catch (error) {
            console.error('Error loading eventos:', error);
            console.error('Error details:', {
                message: error.message,
                stack: error.stack,
                apiUrl: typeof apiUrl !== 'undefined' ? apiUrl : 'undefined'
            });
            this.eventos = [];
            this.filteredEventos = [];
        }
    }

    async loadCategorias() {
        // Categories will be loaded from events data
        this.updateCategoryNav();
    }

    loadFiltersFromEvents() {
        // Get unique countries from events
        const paisesMap = new Map();
        this.eventos.forEach(e => {
            if (e.pais_id && e.pais_nombre) {
                paisesMap.set(e.pais_id, { id: e.pais_id, nombre: e.pais_nombre });
            }
        });
        const paisesConEventos = Array.from(paisesMap.values());
        this.populateSelect('paisSelectorFilter', paisesConEventos, 'Todos los países');
        
        console.log('Loaded filters from events:', paisesConEventos.length, 'countries');
    }

    populateSelect(selectId, options, defaultText) {
        const select = document.getElementById(selectId);
        if (select) {
            select.innerHTML = `<option value="">${defaultText}</option>`;
            options.forEach(option => {
                select.innerHTML += `<option value="${option.id}">${option.nombre}</option>`;
            });
        }
    }

    updateCategoryNav() {
        const catNav = document.getElementById('cat_nav');
        if (!catNav) return;

        // Get events filtered by location only (not by category)
        const eventosParaCategorias = this.eventos.filter(evento => {
            if (this.filters.pais && evento.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && evento.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && evento.ciudad_id != this.filters.ciudad) return false;
            return true;
        });

        // Get categories with events for current location
        const categoriasConEventos = new Map();
        eventosParaCategorias.forEach(evento => {
            if (evento.categoria_id && evento.categoria_nombre) {
                if (!categoriasConEventos.has(evento.categoria_id)) {
                    categoriasConEventos.set(evento.categoria_id, {
                        id: evento.categoria_id,
                        nombre: evento.categoria_nombre,
                        count: 0
                    });
                }
                categoriasConEventos.get(evento.categoria_id).count++;
            }
        });

        let navHTML = `<li><a href="#" id="active" style="color: #333 !important;"><i class="bi bi-calendar-event"></i>Todos los eventos <span id="totalEventos">(${eventosParaCategorias.length})</span></a></li>`;
        
        Array.from(categoriasConEventos.values()).forEach(categoria => {
            const icon = this.getCategoryIcon(categoria.nombre);
            navHTML += `<li><a href="#" data-categoria="${categoria.id}" style="color: #333 !important;"><i class="bi bi-${icon}"></i>${categoria.nombre} <span>(${categoria.count})</span></a></li>`;
        });

        catNav.innerHTML = navHTML;
    }

    getCategoryIcon(categoryName) {
        const icons = {
            'Arte': 'palette',
            'Música': 'music-note',
            'Teatro': 'masks',
            'Danza': 'person-arms-up',
            'Literatura': 'book',
            'Cine': 'film',
            'Conferencias': 'mic',
            'Talleres': 'tools'
        };
        return icons[categoryName] || 'calendar-event';
    }

    getCategoryColor(categoryColor) {
        // Use category color from database or default to gray
        return categoryColor || '#6c757d';
    }

    updateCategoryCounts() {
        const catNav = document.getElementById('cat_nav');
        if (!catNav) return;

        // Update category counts based on filtered events
        const categoriaCounts = new Map();
        this.filteredEventos.forEach(evento => {
            if (evento.categoria_id) {
                categoriaCounts.set(evento.categoria_id, (categoriaCounts.get(evento.categoria_id) || 0) + 1);
            }
        });

        catNav.querySelectorAll('a[data-categoria]').forEach(link => {
            const categoriaId = link.dataset.categoria;
            const span = link.querySelector('span');
            if (span) {
                const count = categoriaCounts.get(parseInt(categoriaId)) || 0;
                span.textContent = `(${count})`;
            }
        });
    }

    bindEvents() {
        // Location filters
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

        // Category navigation
        const catNav = document.getElementById('cat_nav');
        if (catNav) {
            catNav.addEventListener('click', (e) => {
                e.preventDefault();
                if (e.target.tagName === 'A') {
                    // Remove active from all
                    catNav.querySelectorAll('a').forEach(link => link.removeAttribute('id'));
                    // Add active to clicked
                    e.target.id = 'active';
                    
                    const categoriaId = e.target.dataset.categoria;
                    this.filters.categoria = categoriaId || '';
                    this.applyFilters();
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

        // View mode buttons
        document.querySelectorAll('.bt_filters').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const view = e.currentTarget.dataset.view;
                this.setViewMode(view);
            });
        });
    }

    loadProvincias() {
        if (!this.filters.pais) {
            this.populateSelect('provinciaSelector', [], 'Todas las provincias');
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        // Get unique provinces from events for selected country
        const provinciasMap = new Map();
        this.eventos
            .filter(e => e.pais_id == this.filters.pais)
            .forEach(e => {
                if (e.provincia_id && e.provincia_nombre) {
                    provinciasMap.set(e.provincia_id, { id: e.provincia_id, nombre: e.provincia_nombre });
                }
            });
        const provinciasConEventos = Array.from(provinciasMap.values());
        
        this.populateSelect('provinciaSelector', provinciasConEventos, 'Todas las provincias');
        this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
        
        console.log('Loaded provinces for country', this.filters.pais, ':', provinciasConEventos.length);
    }

    loadCiudades() {
        if (!this.filters.provincia) {
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        // Get unique cities from events for selected province
        const ciudadesMap = new Map();
        this.eventos
            .filter(e => e.provincia_id == this.filters.provincia)
            .forEach(e => {
                if (e.ciudad_id && e.ciudad_nombre) {
                    ciudadesMap.set(e.ciudad_id, { id: e.ciudad_id, nombre: e.ciudad_nombre });
                }
            });
        const ciudadesConEventos = Array.from(ciudadesMap.values());
        
        this.populateSelect('ciudadSelector', ciudadesConEventos, 'Todas las ciudades');
        
        console.log('Loaded cities for province', this.filters.provincia, ':', ciudadesConEventos.length);
    }

    performSearch() {
        const searchInput = document.getElementById('searchInput');
        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        
        this.searchTerm = searchTerm;
        this.applyFilters();
    }

    applyFilters() {
        this.filteredEventos = this.eventos.filter(evento => {
            // Location filters
            if (this.filters.pais && evento.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && evento.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && evento.ciudad_id != this.filters.ciudad) return false;
            
            // Category filter
            if (this.filters.categoria && evento.categoria_id != this.filters.categoria) return false;
            
            // Search filter
            if (this.searchTerm) {
                const searchFields = [
                    evento.titulo,
                    evento.resumen,
                    evento.descripcion,
                    evento.centro_cultural_nombre,
                    evento.categoria_nombre
                ].filter(field => field).join(' ').toLowerCase();
                
                if (!searchFields.includes(this.searchTerm)) return false;
            }
            
            return true;
        });
        
        this.renderEventos();
        this.updateMapMarkers();
        this.updateCategoryNav();
        this.updateCategoryCounts();
    }

    renderEventos() {
        console.log('Rendering eventos...');
        
        const container = document.getElementById('eventosContainer');
        if (!container) {
            console.error('eventosContainer not found');
            return;
        }

        if (this.filteredEventos.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                    <h4 class="mt-3">No hay eventos disponibles</h4>
                    <p class="text-muted">No se encontraron eventos con los filtros seleccionados.</p>
                </div>
            `;
            return;
        }

        // Event cards
        const eventosHTML = this.filteredEventos.map(evento => this.createEventCard(evento)).join('');
        container.innerHTML = eventosHTML;
        
        // Update total count
        const totalEventos = document.getElementById('totalEventos');
        if (totalEventos) {
            totalEventos.textContent = `(${this.filteredEventos.length})`;
        }
        
        // Update category counts
        this.updateCategoryCounts();
        
        console.log('Eventos rendered successfully');
    }

    createEventCard(evento) {
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const fechaFormateada = fecha.toLocaleDateString('es-ES');
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = evento.imagen_destacada 
            ? `/calendario-cultural/${evento.imagen_destacada}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';



        return `
            <div class="strip_all_tour_list mb-4">
                <div class="row">
                    <div class="col-lg-4 col-md-4 position-relative">
                        <div class="img_list">
                            <img src="${imagenUrl}" alt="${evento.titulo}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                            <div class="short_info">
                                <i class="bi bi-calendar-event"></i>${evento.categoria_nombre || 'Evento'}
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="tour_list_desc">
                            <h3><strong>${evento.titulo}</strong></h3>
                            <p>${this.truncateText(evento.resumen || evento.descripcion || 'Descripción del evento cultural', 120)}</p>
                            <ul class="add_info">
                                <li><i class="bi bi-calendar"></i> ${fechaFormateada}</li>
                                <li><i class="bi bi-clock"></i> ${horaFormateada}</li>
                                ${evento.centro_cultural_nombre ? `<li><i class="bi bi-building"></i> ${evento.centro_cultural_nombre}</li>` : ''}
                                ${evento.ciudad_nombre ? `<li><i class="bi bi-geo-alt"></i> ${evento.ciudad_nombre}</li>` : ''}
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <div class="price_list">
                            <div>
                                ${evento.destacado ? '<div class="mb-2"><span class="badge bg-success badge-sm" style="font-size: 0.7rem;">Destacado</span></div>' : ''}
                                <p><a href="#" class="btn btn-primary" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;" onclick="app.showEventDetail(${evento.id})">Ver Detalles</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    setViewMode(mode) {
        // Update active button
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
        }
    }

    initMap() {
        if (typeof L === 'undefined') {
            console.error('Leaflet not loaded');
            return;
        }
        
        const mapElement = document.getElementById('map');
        if (!mapElement) {
            console.error('Map element not found');
            return;
        }
        
        if (!this.map) {
            console.log('Initializing map...');
            this.map = L.map('map').setView([-0.2201641, -78.5123274], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(this.map);
            console.log('Map initialized successfully');
        }
    }

    updateMapMarkers() {
        if (!this.map) {
            console.log('Map not initialized, skipping marker update');
            return;
        }
        
        console.log('Updating map markers for', this.filteredEventos.length, 'events');
        
        // Clear existing markers
        this.markers.forEach(marker => this.map.removeLayer(marker));
        this.markers = [];
        
        // Add markers for filtered events
        this.filteredEventos.forEach(evento => {
            // Use centro cultural coordinates
            const lat = parseFloat(evento.latitud);
            const lng = parseFloat(evento.longitud);
            
            if (lat && lng && !isNaN(lat) && !isNaN(lng)) {
                const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
                const fechaFormateada = fecha.toLocaleDateString('es-ES');
                const horaFormateada = fecha.toLocaleTimeString('es-ES', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                const precio = evento.precio && evento.precio !== '0.00' ? `$${evento.precio}` : 'Gratis';
                
                const marker = L.marker([lat, lng])
                    .bindPopup(`
                        <div class="map-popup">
                            <h6>${evento.titulo}</h6>
                            <p class="mb-1"><i class="bi bi-calendar"></i> ${fechaFormateada}</p>
                            <p class="mb-1"><i class="bi bi-clock"></i> ${horaFormateada}</p>
                            <p class="mb-1"><i class="bi bi-geo-alt"></i> ${evento.ciudad_nombre || 'Ubicación'}</p>
                            ${evento.centro_cultural_nombre ? `<p class="mb-1"><i class="bi bi-building"></i> ${evento.centro_cultural_nombre}</p>` : ''}
                            <p class="mb-0"><i class="bi bi-currency-dollar"></i> ${precio}</p>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-primary" onclick="app.showEventDetail(${evento.id}); this.closest('.leaflet-popup').style.display='none';">Ver Detalles</button>
                            </div>
                        </div>
                    `)
                    .addTo(this.map);
                this.markers.push(marker);
            }
        });
        
        console.log('Added', this.markers.length, 'markers to map');
        
        // Fit map to markers if any exist
        if (this.markers.length > 0) {
            const group = new L.featureGroup(this.markers);
            this.map.fitBounds(group.getBounds().pad(0.1));
        } else {
            console.warn('No markers added to map - events may not have coordinates');
            // Set default view to Ecuador/Argentina region
            this.map.setView([-2.0, -77.0], 5);
        }
    }

    viewEventOnMap(eventoId) {
        const evento = this.eventos.find(e => e.id == eventoId);
        const lat = parseFloat(evento?.latitud);
        const lng = parseFloat(evento?.longitud);
        
        if (!evento || !lat || !lng || isNaN(lat) || isNaN(lng)) {
            alert('Este evento no tiene coordenadas disponibles');
            return;
        }
        
        this.setViewMode('map');
        
        setTimeout(() => {
            if (this.map) {
                this.map.setView([lat, lng], 16);
                
                // Find and open the marker popup
                this.markers.forEach(marker => {
                    const markerLatLng = marker.getLatLng();
                    if (Math.abs(markerLatLng.lat - lat) < 0.0001 && 
                        Math.abs(markerLatLng.lng - lng) < 0.0001) {
                        marker.openPopup();
                    }
                });
            }
        }, 500);
    }

    showEventDetail(eventoId) {
        const evento = this.eventos.find(e => e.id == eventoId);
        if (!evento) {
            alert('Evento no encontrado');
            return;
        }
        
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const fechaFormateada = fecha.toLocaleDateString('es-ES', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });
        
        const imagenUrl = evento.imagen_destacada 
            ? `/calendario-cultural/${evento.imagen_destacada}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';
        
        // Create modal HTML
        const modalHTML = `
            <div class="modal fade" id="eventoModal" tabindex="-1" style="z-index: 9999;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${evento.titulo}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="window.app.closeModal();"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="${imagenUrl}" class="img-fluid rounded mb-3" alt="${evento.titulo}">
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <span class="badge me-2" style="background-color: ${this.getCategoryColor(evento.categoria_color)}; color: white; font-size: 0.75rem;">${evento.categoria_nombre || 'Evento'}</span>
                                        ${evento.destacado ? '<span class="badge bg-success" style="font-size: 0.75rem;">Destacado</span>' : ''}
                                    </div>
                                    <p><strong>Fecha:</strong> ${fechaFormateada}</p>
                                    <p><strong>Hora:</strong> ${horaFormateada}</p>
                                    ${evento.centro_cultural_nombre ? `<p><strong>Lugar:</strong> ${evento.centro_cultural_nombre}</p>` : ''}
                                    ${evento.ciudad_nombre ? `<p><strong>Ciudad:</strong> ${evento.ciudad_nombre}</p>` : ''}
                                    ${evento.precio && evento.precio !== '0.00' ? `<p><strong>Precio:</strong> $${evento.precio}</p>` : '<p><strong>Precio:</strong> <span class="text-success">Gratis</span></p>'}
                                </div>
                            </div>
                            ${evento.resumen ? `<div class="mt-3"><h6>Resumen</h6><p>${evento.resumen}</p></div>` : ''}
                            ${evento.descripcion ? `<div class="mt-3"><h6>Descripción</h6><div>${evento.descripcion}</div></div>` : ''}
                        </div>
                        <div class="modal-footer">
                            ${evento.latitud && evento.longitud ? `<button type="button" class="btn btn-outline-info" onclick="app.viewEventOnMap(${evento.id}); app.closeModal();">Ver en Mapa</button>` : ''}
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="window.app.closeModal();">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        const existingModal = document.getElementById('eventoModal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Show modal
        setTimeout(() => {
            if (typeof bootstrap !== 'undefined') {
                const modal = new bootstrap.Modal(document.getElementById('eventoModal'));
                modal.show();
            } else {
                // Fallback si Bootstrap no está disponible
                const modal = document.getElementById('eventoModal');
                modal.style.display = 'block';
                modal.classList.add('show');
                document.body.classList.add('modal-open');
                
                // Agregar backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.id = 'eventoModalBackdrop';
                backdrop.onclick = () => this.closeModal();
                document.body.appendChild(backdrop);
                
                // Cerrar con ESC
                const escHandler = (e) => {
                    if (e.key === 'Escape') {
                        this.closeModal();
                        document.removeEventListener('keydown', escHandler);
                    }
                };
                document.addEventListener('keydown', escHandler);
            }
        }, 100);
    }

    truncateText(text, maxLength) {
        if (!text || text.length <= maxLength) return text || '';
        return text.substring(0, maxLength) + '...';
    }

    closeModal() {
        const modal = document.getElementById('eventoModal');
        if (modal) {
            if (typeof bootstrap !== 'undefined') {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            } else {
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                
                // Remover backdrop
                const backdrop = document.getElementById('eventoModalBackdrop');
                if (backdrop) backdrop.remove();
            }
        }
    }

    showError() {
        const container = document.getElementById('eventosContainer');
        if (container) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                    <h4 class="mt-3">Error al cargar eventos</h4>
                    <p class="text-muted">Hubo un problema al conectar con el servidor.</p>
                    <button class="btn btn-primary" onclick="location.reload()">Recargar página</button>
                </div>
            `;
        }
    }
}

// Global functions
window.toggleMapView = function() {
    const app = window.app;
    if (app && app.mapVisible) {
        app.setViewMode('list');
    } else if (app) {
        app.setViewMode('map');
    }
};

// Initialize app
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM ready, initializing enhanced app...');
        window.app = new CalendarioAppEnhanced();
    });
} else {
    console.log('DOM already ready, initializing enhanced app immediately...');
    window.app = new CalendarioAppEnhanced();
}

console.log('App Enhanced script loaded');