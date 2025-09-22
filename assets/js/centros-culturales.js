// Centros Culturales - Frontend

class CentrosCulturalesApp {
    constructor() {
        this.currentPage = 1;
        this.currentLimit = 12;
        this.currentPais = null;
        this.currentSearch = '';
        this.currentFilters = {};
        
        this.init();
    }

    async init() {
        await this.loadInitialData();
        this.bindEvents();
        await this.loadCentros();
    }

    async loadInitialData() {
        try {
            // Cargar países
            const paisesResponse = await calendarioAPI.getPaises();
            if (paisesResponse.success) {
                this.populatePaisSelector(paisesResponse.data);
            }

            // Cargar tipos de centros culturales (mock data for now)
            this.populateTiposFiltros([
                {id: 1, nombre: 'Museos'},
                {id: 2, nombre: 'Teatros'},
                {id: 3, nombre: 'Bibliotecas'},
                {id: 4, nombre: 'Galerías'},
                {id: 5, nombre: 'Cines'}
            ]);
        } catch (error) {
            console.error('Error loading initial data:', error);
        }
    }

    populatePaisSelector(paises) {
        const selector = document.getElementById('paisSelector');
        selector.innerHTML = '<option value="">Todos los países</option>';
        
        paises.forEach(pais => {
            const option = document.createElement('option');
            option.value = pais.id;
            option.textContent = pais.nombre;
            selector.appendChild(option);
        });
    }

    populateTiposFiltros(tipos) {
        // Update category navigation counts
        const catNav = document.getElementById('cat_nav');
        if (catNav) {
            const links = catNav.querySelectorAll('a');
            links.forEach((link, index) => {
                if (index > 0 && tipos[index - 1]) {
                    const span = link.querySelector('span');
                    if (span) span.textContent = '(0)';
                }
            });
        }
    }

    bindEvents() {
        // Selector de país
        const paisSelector = document.getElementById('paisSelector');
        if (paisSelector) {
            paisSelector.addEventListener('change', (e) => {
                this.currentPais = e.target.value || null;
                this.currentPage = 1;
                this.loadCentros();
            });
        }

        // Provincia selector
        const provinciaSelector = document.getElementById('provinciaSelector');
        if (provinciaSelector) {
            provinciaSelector.addEventListener('change', (e) => {
                this.loadCiudades(e.target.value);
            });
        }

        // Ciudad selector
        const ciudadSelector = document.getElementById('ciudadSelector');
        if (ciudadSelector) {
            ciudadSelector.addEventListener('change', (e) => {
                this.currentPage = 1;
                this.loadCentros();
            });
        }

        // Category navigation
        const catNav = document.getElementById('cat_nav');
        if (catNav) {
            catNav.addEventListener('click', (e) => {
                e.preventDefault();
                if (e.target.tagName === 'A') {
                    // Remove active class from all links
                    catNav.querySelectorAll('a').forEach(a => a.removeAttribute('id'));
                    // Add active class to clicked link
                    e.target.id = 'active';
                    this.loadCentros();
                }
            });
        }
    }

    async loadCiudades(provinciaId) {
        if (!provinciaId) return;
        
        try {
            const response = await calendarioAPI.getCiudades(provinciaId);
            if (response.success) {
                const ciudadSelector = document.getElementById('ciudadSelector');
                if (ciudadSelector) {
                    ciudadSelector.innerHTML = '<option value="">Todas las ciudades</option>';
                    response.data.forEach(ciudad => {
                        const option = document.createElement('option');
                        option.value = ciudad.id;
                        option.textContent = ciudad.nombre;
                        ciudadSelector.appendChild(option);
                    });
                }
            }
        } catch (error) {
            console.error('Error loading cities:', error);
        }
    }

    async loadProvincias(paisId) {
        if (!paisId) return;
        
        try {
            const response = await calendarioAPI.getProvincias(paisId);
            if (response.success) {
                const provinciaSelector = document.getElementById('provinciaSelector');
                if (provinciaSelector) {
                    provinciaSelector.innerHTML = '<option value="">Todas las provincias</option>';
                    response.data.forEach(provincia => {
                        const option = document.createElement('option');
                        option.value = provincia.id;
                        option.textContent = provincia.nombre;
                        provinciaSelector.appendChild(option);
                    });
                }
            }
        } catch (error) {
            console.error('Error loading provinces:', error);
        }
    }

    async loadCentros() {
        this.showLoading(true);
        
        try {
            const params = {
                page: this.currentPage,
                limit: this.currentLimit
            };

            if (this.currentFilters.tipos) {
                params.tipo_id = this.currentFilters.tipos[0];
            }

            let response;
            // Mock data for now
            response = {
                success: true,
                data: [
                    {
                        id: 1,
                        nombre: 'Museo Nacional',
                        tipo_nombre: 'Museo',
                        descripcion: 'Museo con las mejores colecciones de arte nacional',
                        direccion: 'Av. Principal 123',
                        ciudad_nombre: 'Quito',
                        pais_nombre: 'Ecuador',
                        telefono: '+593 2 123-4567',
                        logo: null
                    },
                    {
                        id: 2,
                        nombre: 'Teatro Nacional',
                        tipo_nombre: 'Teatro',
                        descripcion: 'El teatro más importante de la ciudad',
                        direccion: 'Calle del Arte 456',
                        ciudad_nombre: 'Guayaquil',
                        pais_nombre: 'Ecuador',
                        telefono: '+593 4 987-6543',
                        logo: null
                    }
                ]
            };

            if (response.success) {
                this.renderCentros(response.data);
            } else {
                this.showError('Error al cargar centros culturales');
            }
        } catch (error) {
            console.error('Error loading centros:', error);
            this.showError('Error de conexión');
        } finally {
            this.showLoading(false);
        }
    }

    renderCentros(centros) {
        const container = document.getElementById('centrosContainer');
        
        if (!centros || centros.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-building-x"></i>
                        <h4>No hay centros culturales disponibles</h4>
                        <p>No se encontraron centros que coincidan con los criterios seleccionados.</p>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = centros.map(centro => this.createCentroCard(centro)).join('');
        
        const centrosCount = document.getElementById('totalCentros');
        if (centrosCount) {
            centrosCount.textContent = `(${centros.length})`;
        }
        
        const resultCount = document.getElementById('resultCount');
        if (resultCount) {
            resultCount.textContent = centros.length;
        }
        
        container.querySelectorAll('.centro-card').forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('kt-animate');
            }, index * 100);
        });
    }

    createCentroCard(centro) {
        const imagenUrl = centro.logo 
            ? `${APP_CONFIG.baseUrl}/${centro.logo}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkNlbnRybyBDdWx0dXJhbDwvdGV4dD48L3N2Zz4=';

        return `
            <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                <div class="centro-card" onclick="app.showCentroDetail(${centro.id})">
                    <div class="centro-image-container">
                        <img src="${imagenUrl}" class="centro-imagen" alt="${centro.nombre}">
                    </div>
                    
                    <div class="centro-content">
                        <div class="centro-header">
                            <h5 class="centro-titulo">${centro.nombre}</h5>
                            ${centro.tipo_nombre ? `<span class="centro-tipo-badge">${centro.tipo_nombre}</span>` : ''}
                        </div>
                        
                        ${centro.descripcion ? `<p class="centro-descripcion">${this.truncateText(centro.descripcion, 80)}</p>` : ''}
                        
                        <div class="centro-footer">
                            ${centro.direccion ? `
                                <div class="centro-ubicacion">
                                    <i class="bi bi-geo-alt me-1"></i>${centro.direccion}
                                </div>
                            ` : ''}
                            
                            ${centro.ciudad_nombre ? `
                                <div class="centro-ubicacion">
                                    <i class="bi bi-map me-1"></i>${centro.ciudad_nombre}${centro.pais_nombre ? ', ' + centro.pais_nombre : ''}
                                </div>
                            ` : ''}
                            
                            ${centro.telefono ? `
                                <div class="centro-contacto">
                                    <i class="bi bi-telephone me-1"></i>${centro.telefono}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    showCentroDetail(centroId) {
        console.log('Mostrar detalle del centro:', centroId);
    }

    showLoading(show) {
        document.getElementById('loading').style.display = show ? 'block' : 'none';
        document.getElementById('centrosContainer').style.display = show ? 'none' : 'block';
    }

    showError(message) {
        const container = document.getElementById('centrosContainer');
        container.innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger text-center">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Error:</strong> ${message}
                </div>
            </div>
        `;
    }

    truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }
}

// Global functions
window.toggleViewMode = function(mode) {
    const gridBtn = document.querySelector('[data-view="grid"]');
    const listBtn = document.querySelector('[data-view="list"]');
    const container = document.getElementById('centrosContainer');
    
    if (gridBtn && listBtn && container) {
        // Update button states
        gridBtn.classList.toggle('active', mode === 'grid');
        listBtn.classList.toggle('active', mode === 'list');
        
        // Update container class
        container.className = mode === 'grid' ? 'row g-4' : 'list-view';
    }
};

// Inicializar aplicación
document.addEventListener('DOMContentLoaded', () => {
    window.app = new CentrosCulturalesApp();
});