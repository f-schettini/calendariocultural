// Centros Culturales - Frontend
class CentrosCulturalesApp {
    constructor() {
        this.centros = [];
        this.filteredCentros = [];
        this.filters = { pais: '', provincia: '', ciudad: '' };
        this.map = null;
        this.markers = [];
        this.init();
    }

    async init() {
        console.log('CentrosCulturalesApp init started');
        try {
            await this.loadCentros();
            await this.loadFilters();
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
            const response = await fetch('/calendario-cultural/api/public/centros-culturales');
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

    async loadFilters() {
        try {
            // Load countries
            const paisesResponse = await fetch('/calendario-cultural/api/public/paises');
            if (paisesResponse.ok) {
                const paisesData = await paisesResponse.json();
                if (paisesData.success) {
                    this.populateSelect('paisSelector', paisesData.data, 'Todos los países');
                }
            }
        } catch (error) {
            console.error('Error loading filters:', error);
        }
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
            });
        }

        // Province filter
        const provinciaSelector = document.getElementById('provinciaSelector');
        if (provinciaSelector) {
            provinciaSelector.addEventListener('change', (e) => {
                this.filters.provincia = e.target.value;
                this.loadCiudades();
                this.applyFilters();
            });
        }

        // City filter
        const ciudadSelector = document.getElementById('ciudadSelector');
        if (ciudadSelector) {
            ciudadSelector.addEventListener('change', (e) => {
                this.filters.ciudad = e.target.value;
                this.applyFilters();
            });
        }
    }

    async loadProvincias() {
        if (!this.filters.pais) {
            this.populateSelect('provinciaSelector', [], 'Todas las provincias');
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        try {
            const response = await fetch(`/calendario-cultural/api/public/provincias?pais_id=${this.filters.pais}`);
            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    this.populateSelect('provinciaSelector', data.data, 'Todas las provincias');
                }
            }
        } catch (error) {
            console.error('Error loading provincias:', error);
        }
        this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
    }

    async loadCiudades() {
        if (!this.filters.provincia) {
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        try {
            const response = await fetch(`/calendario-cultural/api/public/ciudades?provincia_id=${this.filters.provincia}`);
            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    this.populateSelect('ciudadSelector', data.data, 'Todas las ciudades');
                }
            }
        } catch (error) {
            console.error('Error loading ciudades:', error);
        }
    }

    applyFilters() {
        this.filteredCentros = this.centros.filter(centro => {
            if (this.filters.pais && centro.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && centro.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && centro.ciudad_id != this.filters.ciudad) return false;
            return true;
        });
        this.renderCentros();
        this.updateMapMarkers();
    }

    renderCentros() {
        const container = document.getElementById('centrosContainer');
        if (!container) return;

        if (this.filteredCentros.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-building" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3">No hay centros culturales</h4>
                        <p class="text-muted">No se encontraron centros con los filtros seleccionados.</p>
                    </div>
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
document.addEventListener('DOMContentLoaded', () => {
    window.centrosApp = new CentrosCulturalesApp();
});