// Centros Culturales - Frontend
class CentrosCulturalesApp {
    constructor() {
        this.centros = [];
        this.filteredCentros = [];
        this.filters = { pais: '', provincia: '', ciudad: '', tipo: '' };
        this.map = null;
        this.markers = [];
        this.init();
    }

    async init() {
        console.log('CentrosCulturalesApp init started');
        try {
            await this.loadCentros();
            this.loadFiltersFromCentros();
            this.updateTypeNav();
            this.initializeMap();
            this.bindEvents();
        } catch (error) {
            console.error('Error initializing centros culturales:', error);
            this.hideLoading();
        }
    }

    async loadCentros() {
        const container = document.getElementById('centrosContainer');
        const loading = document.getElementById('loading');
        
        if (!container) {
            console.error('centrosContainer not found');
            return;
        }
        
        if (loading) loading.style.display = 'block';
        container.style.display = 'none';
        
        try {
            // Detectar URL base correcta
            const isProduction = !window.location.hostname.includes('localhost');
            const baseUrl = isProduction ? '' : '/calendario-cultural';
            const apiUrl = `${window.location.origin}${baseUrl}/api/public/centros-culturales?_t=${Date.now()}`;
            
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
                if (data.success && data.data) {
                    this.centros = data.data;
                    this.filteredCentros = [...this.centros];
                    this.renderCentros();
                } else {
                    this.showError('No se encontraron centros culturales');
                }
            } else {
                this.showError('Error al cargar centros culturales');
            }
        } catch (error) {
            console.error('Error loading centros:', error);
            this.showError('Error de conexión');
        } finally {
            if (loading) loading.style.display = 'none';
            container.style.display = 'block';
        }
    }

    loadFiltersFromCentros() {
        // Get unique countries from centros
        const paisesMap = new Map();
        this.centros.forEach(c => {
            if (c.pais_id && c.pais_nombre) {
                paisesMap.set(c.pais_id, { id: c.pais_id, nombre: c.pais_nombre });
            }
        });
        const paisesConCentros = Array.from(paisesMap.values());
        this.populateSelect('paisSelector', paisesConCentros, 'Todos los países');
        
        this.updateTypeNav();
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

    bindEvents() {
        // Country filter
        const paisSelector = document.getElementById('paisSelector');
        if (paisSelector) {
            paisSelector.addEventListener('change', (e) => {
                this.filters.pais = e.target.value;
                this.loadProvincias();
                this.applyFilters();
                this.updateTypeNav();
            });
        }

        // Province filter
        const provinciaSelector = document.getElementById('provinciaSelector');
        if (provinciaSelector) {
            provinciaSelector.addEventListener('change', (e) => {
                this.filters.provincia = e.target.value;
                this.loadCiudades();
                this.applyFilters();
                this.updateTypeNav();
            });
        }

        // City filter
        const ciudadSelector = document.getElementById('ciudadSelector');
        if (ciudadSelector) {
            ciudadSelector.addEventListener('change', (e) => {
                this.filters.ciudad = e.target.value;
                this.applyFilters();
                this.updateTypeNav();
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

        // Type navigation
        const catNav = document.getElementById('cat_nav');
        if (catNav) {
            catNav.addEventListener('click', (e) => {
                e.preventDefault();
                if (e.target.tagName === 'A') {
                    // Remove active from all
                    catNav.querySelectorAll('a').forEach(link => link.removeAttribute('id'));
                    // Add active to clicked
                    e.target.id = 'active';
                    
                    const tipoId = e.target.dataset.tipo;
                    this.filters.tipo = tipoId || '';
                    this.applyFilters();
                }
            });
        }
    }

    loadProvincias() {
        if (!this.filters.pais) {
            this.populateSelect('provinciaSelector', [], 'Todas las provincias');
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        // Get unique provinces from centros for selected country
        const provinciasMap = new Map();
        this.centros
            .filter(c => c.pais_id == this.filters.pais)
            .forEach(c => {
                if (c.provincia_id && c.provincia_nombre) {
                    provinciasMap.set(c.provincia_id, { id: c.provincia_id, nombre: c.provincia_nombre });
                }
            });
        const provinciasConCentros = Array.from(provinciasMap.values());
        
        this.populateSelect('provinciaSelector', provinciasConCentros, 'Todas las provincias');
        this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
    }

    loadCiudades() {
        if (!this.filters.provincia) {
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        // Get unique cities from centros for selected province
        const ciudadesMap = new Map();
        this.centros
            .filter(c => c.provincia_id == this.filters.provincia)
            .forEach(c => {
                if (c.ciudad_id && c.ciudad_nombre) {
                    ciudadesMap.set(c.ciudad_id, { id: c.ciudad_id, nombre: c.ciudad_nombre });
                }
            });
        const ciudadesConCentros = Array.from(ciudadesMap.values());
        
        this.populateSelect('ciudadSelector', ciudadesConCentros, 'Todas las ciudades');
    }

    applyFilters() {
        this.filteredCentros = this.centros.filter(centro => {
            if (this.filters.pais && centro.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && centro.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && centro.ciudad_id != this.filters.ciudad) return false;
            if (this.filters.tipo && centro.tipo_centro_id != this.filters.tipo) return false;
            
            // Search filter
            if (this.searchTerm) {
                const searchFields = [
                    centro.nombre,
                    centro.descripcion,
                    centro.direccion,
                    centro.tipo_nombre
                ].filter(field => field).join(' ').toLowerCase();
                
                if (!searchFields.includes(this.searchTerm)) return false;
            }
            
            return true;
        });
        this.renderCentros();
        this.updateMapMarkers();
        this.updateTypeNav();
    }

    renderCentros() {
        const container = document.getElementById('centrosContainer');
        if (!container) return;

        if (this.filteredCentros.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-building" style="font-size: 3rem; color: #ccc;"></i>
                    <h4 class="mt-3">No hay centros culturales</h4>
                    <p class="text-muted">No se encontraron centros con los filtros seleccionados.</p>
                </div>
            `;
        } else {
            container.innerHTML = this.filteredCentros.map(centro => this.createCentroCard(centro)).join('');
        }
        this.updateCounts(this.filteredCentros.length);
    }

    hideLoading() {
        const loading = document.getElementById('loading');
        const container = document.getElementById('centrosContainer');
        
        if (loading) loading.style.display = 'none';
        if (container) container.style.display = 'block';
    }

    showError(message) {
        const container = document.getElementById('centrosContainer');
        if (container) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                        <h4 class="mt-3">Error</h4>
                        <p class="text-muted">${message}</p>
                        <button class="btn btn-primary" onclick="location.reload()">Recargar</button>
                    </div>
                </div>
            `;
        }
    }

    createCentroCard(centro) {
        const imagenUrl = centro.logo 
            ? `/calendario-cultural/${centro.logo}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkNlbnRybyBDdWx0dXJhbDwvdGV4dD48L3N2Zz4=';

        return `
            <div class="col-sm-6 col-lg-4 col-xl-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="${imagenUrl}" class="card-img-top" alt="${centro.nombre}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">${centro.nombre}</h5>
                            <span class="badge bg-primary">${centro.tipo_nombre || 'Centro Cultural'}</span>
                        </div>
                        <p class="card-text text-muted small flex-grow-1">${centro.descripcion || 'Descripción no disponible'}</p>
                        <div class="mt-auto">
                            ${centro.direccion ? `
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-geo-alt me-2 text-muted"></i>
                                <small class="text-muted">${centro.direccion}</small>
                            </div>` : ''}
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-map me-2 text-muted"></i>
                                <small class="text-muted">${centro.ciudad_nombre || 'Ciudad'}, ${centro.pais_nombre || 'País'}</small>
                            </div>
                            ${centro.telefono ? `
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone me-2 text-muted"></i>
                                <small class="text-muted">${centro.telefono}</small>
                            </div>` : ''}
                        </div>
                            <div class="mt-2">
                                <button class="btn btn-primary btn-sm" onclick="centrosApp.showCentroDetail(${centro.id})">Ver Detalles</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    updateCounts(count) {
        const totalCentros = document.getElementById('totalCentros');
        const resultCount = document.getElementById('resultCount');
        
        if (totalCentros) totalCentros.textContent = `(${count})`;
        if (resultCount) resultCount.textContent = count;
    }

    truncateText(text, maxLength) {
        if (!text || text.length <= maxLength) return text || '';
        return text.substring(0, maxLength) + '...';
    }

    updateTypeNav() {
        const catNav = document.getElementById('cat_nav');
        if (!catNav) return;

        // Get centros filtered by location only (not by type)
        const centrosParaTipos = this.centros.filter(centro => {
            if (this.filters.pais && centro.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && centro.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && centro.ciudad_id != this.filters.ciudad) return false;
            return true;
        });

        // Get types with centros for current location
        const tiposConCentros = new Map();
        centrosParaTipos.forEach(centro => {
            if (centro.tipo_centro_id && centro.tipo_nombre) {
                if (!tiposConCentros.has(centro.tipo_centro_id)) {
                    tiposConCentros.set(centro.tipo_centro_id, {
                        id: centro.tipo_centro_id,
                        nombre: centro.tipo_nombre,
                        count: 0
                    });
                }
                tiposConCentros.get(centro.tipo_centro_id).count++;
            }
        });

        let navHTML = `<li><a href="#" id="active" style="color: #333 !important;"><i class="bi bi-building"></i>Todos los centros <span id="totalCentros">(${centrosParaTipos.length})</span></a></li>`;
        
        Array.from(tiposConCentros.values()).forEach(tipo => {
            const icon = this.getTypeIcon(tipo.nombre);
            navHTML += `<li><a href="#" data-tipo="${tipo.id}" style="color: #333 !important;"><i class="bi bi-${icon}"></i>${tipo.nombre} <span>(${tipo.count})</span></a></li>`;
        });

        catNav.innerHTML = navHTML;
    }

    getTypeIcon(typeName) {
        const icons = {
            'Museo': 'palette',
            'Teatro': 'music-note',
            'Centro Cultural': 'building',
            'Galería de Arte': 'camera',
            'Biblioteca': 'book',
            'Café Cultural': 'cup'
        };
        return icons[typeName] || 'building';
    }

    updateTypeCounts() {
        const catNav = document.getElementById('cat_nav');
        if (!catNav) return;

        // Update type counts based on filtered centros
        const tipoCounts = new Map();
        this.filteredCentros.forEach(centro => {
            if (centro.tipo_centro_id) {
                tipoCounts.set(centro.tipo_centro_id, (tipoCounts.get(centro.tipo_centro_id) || 0) + 1);
            }
        });

        catNav.querySelectorAll('a[data-tipo]').forEach(link => {
            const tipoId = link.dataset.tipo;
            const span = link.querySelector('span');
            if (span) {
                const count = tipoCounts.get(parseInt(tipoId)) || 0;
                span.textContent = `(${count})`;
            }
        });
    }

    initializeMap() {
        try {
            if (typeof L !== 'undefined') {
                this.map = L.map('map').setView([-0.2201641, -78.5123274], 6);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(this.map);
                this.updateMapMarkers();
            }
        } catch (error) {
            console.log('Map initialization failed:', error);
        }
    }

    updateMapMarkers() {
        if (!this.map) return;
        
        // Clear existing markers
        this.markers.forEach(marker => this.map.removeLayer(marker));
        this.markers = [];
        
        // Add markers for filtered centros
        this.filteredCentros.forEach(centro => {
            if (centro.latitud && centro.longitud) {
                const marker = L.marker([centro.latitud, centro.longitud])
                    .bindPopup(`
                        <div class="map-popup">
                            <h6>${centro.nombre}</h6>
                            <p class="mb-1"><i class="bi bi-building"></i> ${centro.tipo_nombre || 'Centro Cultural'}</p>
                            ${centro.direccion ? `<p class="mb-1"><i class="bi bi-geo-alt"></i> ${centro.direccion}</p>` : ''}
                            <p class="mb-0"><i class="bi bi-map"></i> ${centro.ciudad_nombre}, ${centro.pais_nombre}</p>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-primary" onclick="centrosApp.showCentroDetail(${centro.id}); this.closest('.leaflet-popup').style.display='none';">Ver Detalles</button>
                            </div>
                        </div>
                    `)
                    .addTo(this.map);
                this.markers.push(marker);
            }
        });
        
        // Fit map to markers if any exist
        if (this.markers.length > 0) {
            const group = new L.featureGroup(this.markers);
            this.map.fitBounds(group.getBounds().pad(0.1));
        }
    }

    showCentroDetail(centroId) {
        const centro = this.centros.find(c => c.id == centroId);
        if (!centro) {
            alert('Centro cultural no encontrado');
            return;
        }
        
        const imagenUrl = centro.logo 
            ? `/calendario-cultural/${centro.logo}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkNlbnRybyBDdWx0dXJhbDwvdGV4dD48L3N2Zz4=';
        
        // Create modal HTML
        const modalHTML = `
            <div class="modal fade" id="centroModal" tabindex="-1" style="z-index: 9999;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${centro.nombre}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="centrosApp.closeModal();"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="${imagenUrl}" class="img-fluid rounded mb-3" alt="${centro.nombre}">
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <span class="badge bg-primary" style="font-size: 0.75rem;">${centro.tipo_nombre || 'Centro Cultural'}</span>
                                    </div>
                                    ${centro.direccion ? `<p><strong>Dirección:</strong> ${centro.direccion}</p>` : ''}
                                    ${centro.ciudad_nombre ? `<p><strong>Ciudad:</strong> ${centro.ciudad_nombre}, ${centro.pais_nombre || ''}</p>` : ''}
                                    ${centro.telefono ? `<p><strong>Teléfono:</strong> ${centro.telefono}</p>` : ''}
                                    ${centro.email ? `<p><strong>Email:</strong> ${centro.email}</p>` : ''}
                                    ${centro.sitio_web ? `<p><strong>Sitio Web:</strong> <a href="${centro.sitio_web}" target="_blank">${centro.sitio_web}</a></p>` : ''}
                                </div>
                            </div>
                            ${centro.descripcion ? `<div class="mt-3"><h6>Descripción</h6><p>${centro.descripcion}</p></div>` : ''}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="centrosApp.closeModal();">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        const existingModal = document.getElementById('centroModal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Show modal
        setTimeout(() => {
            if (typeof bootstrap !== 'undefined') {
                const modal = new bootstrap.Modal(document.getElementById('centroModal'));
                modal.show();
            } else {
                // Fallback si Bootstrap no está disponible
                const modal = document.getElementById('centroModal');
                modal.style.display = 'block';
                modal.classList.add('show');
                document.body.classList.add('modal-open');
                
                // Agregar backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.id = 'centroModalBackdrop';
                backdrop.onclick = () => this.closeModal();
                document.body.appendChild(backdrop);
            }
        }, 100);
    }

    closeModal() {
        const modal = document.getElementById('centroModal');
        if (modal) {
            if (typeof bootstrap !== 'undefined') {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            } else {
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                
                // Remover backdrop
                const backdrop = document.getElementById('centroModalBackdrop');
                if (backdrop) backdrop.remove();
            }
        }
    }
}

// Global functions
window.toggleViewMode = function(mode) {
    const container = document.getElementById('centrosContainer');
    const gridBtn = document.querySelector('[data-view="grid"]');
    const listBtn = document.querySelector('[data-view="list"]');
    
    if (gridBtn && listBtn) {
        gridBtn.classList.toggle('active', mode === 'grid');
        listBtn.classList.toggle('active', mode === 'list');
    }
};

// Initialize app
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM ready, initializing centros app...');
        window.centrosApp = new CentrosCulturalesApp();
    });
} else {
    console.log('DOM already ready, initializing centros app immediately...');
    window.centrosApp = new CentrosCulturalesApp();
}