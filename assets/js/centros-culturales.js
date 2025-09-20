// Centros Culturales App
class CentrosCulturalesApp {
    constructor() {
        this.centros = [];
        this.filteredCentros = [];
        this.currentPage = 1;
        this.itemsPerPage = 12;
        this.currentView = 'list';
        this.map = null;
        this.markers = [];
        this.filters = {
            pais: '',
            provincia: '',
            ciudad: '',
            tipo: '',
            destacados: true
        };
        
        this.init();
    }

    async init() {
        try {
            await this.loadCentros();
            this.setupEventListeners();
            this.loadLocationFilters();
            this.applyFilters();
            this.hidePreloader();
        } catch (error) {
            console.error('Error initializing app:', error);
            this.hidePreloader();
        }
    }

    async loadCentros() {
        try {
            const apiUrl = window.APP_CONFIG?.apiUrl || (window.APP_CONFIG?.BASE_URL + '/api') || '/calendario-cultural/api';
            const response = await fetch(`${apiUrl}/centros-culturales`);
            
            if (response.ok) {
                const data = await response.json();
                console.log('API Response:', data);
                
                // Handle different API response formats
                if (data.success && data.data) {
                    this.centros = data.data;
                } else if (Array.isArray(data)) {
                    this.centros = data;
                } else if (data.centros) {
                    this.centros = data.centros;
                } else {
                    this.centros = [];
                }
                
                // Process centros data
                this.centros = this.centros.map(centro => ({
                    ...centro,
                    imagen: centro.logo || centro.imagen || `https://via.placeholder.com/400x250/007bff/ffffff?text=${encodeURIComponent(centro.nombre)}`,
                    rating: parseFloat(centro.rating) || 4.0,
                    destacado: parseInt(centro.destacado) || 0,
                    tipo: centro.tipo_centro_nombre || centro.tipo || 'Centro Cultural',
                    ciudad: centro.ciudad_nombre || centro.ciudad || '',
                    provincia: centro.provincia_nombre || centro.provincia || '',
                    pais: centro.pais_nombre || centro.pais || ''
                }));
                
            } else {
                console.warn('API response not ok:', response.status);
                this.centros = this.getMockData();
            }
        } catch (error) {
            console.error('Error loading centros:', error);
            this.centros = this.getMockData();
        }
    }

    getMockData() {
        return [
            {
                id: 1,
                nombre: "Museo Nacional de Arte",
                descripcion: "El museo más importante del país con una colección excepcional de arte contemporáneo y clásico.",
                direccion: "Av. Principal 123",
                telefono: "+593 2 234 5678",
                email: "info@museonacional.ec",
                sitio_web: "https://museonacional.ec",
                pais: "Ecuador",
                provincia: "Pichincha",
                ciudad: "Quito",
                tipo: "Museo",
                latitud: -0.2201641,
                longitud: -78.5123274,
                destacado: 1,
                rating: 4.8,
                imagen: "https://via.placeholder.com/400x250/007bff/ffffff?text=Museo+Nacional"
            },
            {
                id: 2,
                nombre: "Teatro Nacional Sucre",
                descripcion: "Teatro histórico con más de 150 años de tradición cultural y espectáculos de clase mundial.",
                direccion: "Plaza del Teatro s/n",
                telefono: "+593 2 257 2323",
                email: "contacto@teatrosucre.ec",
                sitio_web: "https://teatrosucre.ec",
                pais: "Ecuador",
                provincia: "Pichincha",
                ciudad: "Quito",
                tipo: "Teatro",
                latitud: -0.2186142,
                longitud: -78.5097894,
                destacado: 1,
                rating: 4.7,
                imagen: "https://via.placeholder.com/400x250/28a745/ffffff?text=Teatro+Sucre"
            },
            {
                id: 3,
                nombre: "Biblioteca Municipal",
                descripcion: "Espacio moderno de lectura y cultura con amplia colección de libros y eventos literarios.",
                direccion: "Calle García Moreno 456",
                telefono: "+593 2 298 7654",
                email: "biblioteca@quito.gob.ec",
                pais: "Ecuador",
                provincia: "Pichincha",
                ciudad: "Quito",
                tipo: "Biblioteca",
                latitud: -0.2201641,
                longitud: -78.5123274,
                destacado: 0,
                rating: 4.3,
                imagen: "https://via.placeholder.com/400x250/17a2b8/ffffff?text=Biblioteca"
            }
        ];
    }

    setupEventListeners() {
        // Filtros de ubicación
        document.getElementById('paisSelector').addEventListener('change', (e) => {
            this.filters.pais = e.target.value;
            this.loadProvincias();
            this.applyFilters();
            this.updateMapIfVisible();
        });

        document.getElementById('provinciaSelector').addEventListener('change', (e) => {
            this.filters.provincia = e.target.value;
            this.loadCiudades();
            this.applyFilters();
            this.updateMapIfVisible();
        });

        document.getElementById('ciudadSelector').addEventListener('change', (e) => {
            this.filters.ciudad = e.target.value;
            this.applyFilters();
            this.updateMapIfVisible();
        });

        // Botones destacados/todos
        document.getElementById('btnDestacados').addEventListener('click', () => {
            this.filters.destacados = true;
            this.updateActiveButton('btnDestacados');
            this.applyFilters();
        });

        document.getElementById('btnTodos').addEventListener('click', () => {
            this.filters.destacados = false;
            this.updateActiveButton('btnTodos');
            this.applyFilters();
        });
    }

    loadLocationFilters() {
        const paises = [...new Set(this.centros.map(c => c.pais))].sort();
        const paisSelector = document.getElementById('paisSelector');
        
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
        
        // Limpiar selectores
        provinciaSelector.innerHTML = '<option value="">Todas las provincias</option>';
        ciudadSelector.innerHTML = '<option value="">Todas las ciudades</option>';
        
        if (this.filters.pais) {
            const provincias = [...new Set(
                this.centros
                    .filter(c => c.pais === this.filters.pais)
                    .map(c => c.provincia)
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
                this.centros
                    .filter(c => c.pais === this.filters.pais && c.provincia === this.filters.provincia)
                    .map(c => c.ciudad)
            )].sort();
            
            ciudades.forEach(ciudad => {
                const option = document.createElement('option');
                option.value = ciudad;
                option.textContent = ciudad;
                ciudadSelector.appendChild(option);
            });
        }
    }

    applyFilters() {
        this.filteredCentros = this.centros.filter(centro => {
            if (this.filters.destacados && !centro.destacado) return false;
            if (this.filters.pais && centro.pais !== this.filters.pais) return false;
            if (this.filters.provincia && centro.provincia !== this.filters.provincia) return false;
            if (this.filters.ciudad && centro.ciudad !== this.filters.ciudad) return false;
            return true;
        });

        this.currentPage = 1;
        this.updateResultCount();
        this.renderCentros();
        this.renderPagination();
    }

    updateResultCount() {
        document.getElementById('resultCount').textContent = this.filteredCentros.length;
        document.getElementById('totalCentros').textContent = `(${this.centros.length})`;
    }

    renderCentros() {
        const container = document.getElementById('centrosContainer');
        const startIndex = (this.currentPage - 1) * this.itemsPerPage;
        const endIndex = startIndex + this.itemsPerPage;
        const centrosToShow = this.filteredCentros.slice(startIndex, endIndex);

        if (centrosToShow.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-building" style="font-size: 3rem; color: #ccc;"></i>
                    <h4 class="mt-3">No se encontraron centros culturales</h4>
                    <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
                </div>
            `;
            return;
        }

        if (this.currentView === 'grid') {
            container.className = '';
            container.innerHTML = `<div class="row">${centrosToShow.map(centro => this.createCentroGridCard(centro)).join('')}</div>`;
        } else {
            container.className = '';
            container.innerHTML = centrosToShow.map(centro => this.createCentroListCard(centro)).join('');
        }
    }

    createCentroListCard(centro) {
        const rating = this.createRatingStars(centro.rating || 0);
        const destacadoBadge = centro.destacado ? '<span class="ribbon_3 popular">Destacado</span>' : '';
        const telefono = centro.telefono || 'No disponible';
        const direccion = centro.direccion || 'Dirección no disponible';
        const descripcion = centro.descripcion || centro.resumen || 'Sin descripción disponible';
        const tipo = centro.tipo;
        const sitioWeb = centro.sitio_web || '#';
        
        return `
            <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
                ${destacadoBadge}
                <div class="row">
                    <div class="col-lg-4 col-md-4 position-relative">
                        <div class="img_list">
                            <a href="${sitioWeb !== '#' ? sitioWeb : 'javascript:void(0)'}" ${sitioWeb !== '#' ? 'target="_blank"' : ''}>
                                <img src="${centro.imagen}" alt="${centro.nombre}" onerror="this.src='https://via.placeholder.com/400x250/007bff/ffffff?text=${encodeURIComponent(centro.nombre)}'">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="tour_list_desc">
                            <div class="rating">${rating}</div>
                            <h3><strong>${centro.nombre}</strong></h3>
                            <p>${descripcion}</p>
                            <ul class="add_info">
                                <li><div class="tooltip_styled tooltip-effect-4">
                                    <span class="tooltip-item"><i class="bi bi-geo-alt"></i></span>
                                    <div class="tooltip-content">${direccion}, ${centro.ciudad}</div>
                                </div></li>
                                <li><div class="tooltip_styled tooltip-effect-4">
                                    <span class="tooltip-item"><i class="bi bi-telephone"></i></span>
                                    <div class="tooltip-content">${telefono}</div>
                                </div></li>
                                <li><div class="tooltip_styled tooltip-effect-4">
                                    <span class="tooltip-item"><i class="bi bi-tag"></i></span>
                                    <div class="tooltip-content">${tipo}</div>
                                </div></li>
                                ${centro.email ? `<li><div class="tooltip_styled tooltip-effect-4">
                                    <span class="tooltip-item"><i class="bi bi-envelope"></i></span>
                                    <div class="tooltip-content">${centro.email}</div>
                                </div></li>` : ''}
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <div class="price_list">
                            <div><span class="normal_price_list">${tipo}</span></div>
                            <p><a href="${sitioWeb !== '#' ? sitioWeb : 'javascript:void(0)'}" ${sitioWeb !== '#' ? 'target="_blank"' : ''} class="btn_1 outline">Ver detalles</a></p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    createRatingStars(rating) {
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 !== 0;
        let stars = '';
        
        for (let i = 0; i < fullStars; i++) {
            stars += '<i class="bi bi-star-fill voted"></i>';
        }
        
        if (hasHalfStar) {
            stars += '<i class="bi bi-star-half voted"></i>';
        }
        
        const emptyStars = 5 - Math.ceil(rating);
        for (let i = 0; i < emptyStars; i++) {
            stars += '<i class="bi bi-star"></i>';
        }
        
        return stars;
    }

    renderPagination() {
        const totalPages = Math.ceil(this.filteredCentros.length / this.itemsPerPage);
        const paginationContainer = document.getElementById('paginacionContainer');
        const pagination = document.getElementById('paginacion');

        if (totalPages <= 1) {
            paginationContainer.style.display = 'none';
            return;
        }

        paginationContainer.style.display = 'block';
        pagination.innerHTML = '';

        // Previous button
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${this.currentPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link" href="#" data-page="${this.currentPage - 1}">Anterior</a>`;
        pagination.appendChild(prevLi);

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement('li');
            li.className = `page-item ${i === this.currentPage ? 'active' : ''}`;
            li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
            pagination.appendChild(li);
        }

        // Next button
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${this.currentPage === totalPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link" href="#" data-page="${this.currentPage + 1}">Siguiente</a>`;
        pagination.appendChild(nextLi);

        // Add event listeners
        pagination.addEventListener('click', (e) => {
            e.preventDefault();
            if (e.target.classList.contains('page-link') && !e.target.parentElement.classList.contains('disabled')) {
                this.currentPage = parseInt(e.target.dataset.page);
                this.renderCentros();
                this.renderPagination();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }

    updateActiveButton(activeId) {
        document.querySelectorAll('#tools .btn').forEach(btn => {
            btn.classList.remove('btn-primary', 'active');
            btn.classList.add('btn-light');
        });
        
        const activeBtn = document.getElementById(activeId);
        activeBtn.classList.remove('btn-light');
        activeBtn.classList.add('btn-primary', 'active');
    }

    initMap() {
        if (!this.map) {
            this.map = L.map('map').setView([-0.2201641, -78.5123274], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(this.map);
        }
        
        // Clear existing markers
        this.markers.forEach(marker => this.map.removeLayer(marker));
        this.markers = [];
        
        // Add markers for filtered centers
        this.filteredCentros.forEach(centro => {
            const lat = parseFloat(centro.latitud || centro.latitude || centro.lat);
            const lng = parseFloat(centro.longitud || centro.longitude || centro.lng);
            
            if (lat && lng && !isNaN(lat) && !isNaN(lng)) {
                const telefono = centro.telefono || centro.phone || 'No disponible';
                const direccion = centro.direccion || centro.address || 'Dirección no disponible';
                const tipo = centro.tipo || centro.type || 'Centro Cultural';
                
                const marker = L.marker([lat, lng])
                    .bindPopup(`
                        <div class="map-popup">
                            <h6>${centro.nombre}</h6>
                            <p class="mb-1">${tipo}</p>
                            <p class="mb-1"><i class="bi bi-geo-alt"></i> ${direccion}</p>
                            <p class="mb-0"><i class="bi bi-telephone"></i> ${telefono}</p>
                            ${centro.sitio_web ? `<p class="mb-0"><a href="${centro.sitio_web}" target="_blank">Visitar sitio web</a></p>` : ''}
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
            // Default view if no markers
            this.map.setView([-0.2201641, -78.5123274], 6);
        }
    }

    createCentroGridCard(centro) {
        const rating = this.createRatingStars(centro.rating || 0);
        const destacadoBadge = centro.destacado ? '<span class="ribbon_3 popular">Destacado</span>' : '';
        const telefono = centro.telefono || 'No disponible';
        const direccion = centro.direccion || 'Dirección no disponible';
        const descripcion = centro.descripcion || centro.resumen || 'Sin descripción disponible';
        const tipo = centro.tipo;
        const sitioWeb = centro.sitio_web || '#';
        
        return `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="box_grid wow fadeIn" data-wow-delay="0.1s">
                    ${destacadoBadge}
                    <figure>
                        <a href="${sitioWeb !== '#' ? sitioWeb : 'javascript:void(0)'}" ${sitioWeb !== '#' ? 'target="_blank"' : ''}>
                            <img src="${centro.imagen}" class="img-fluid" alt="${centro.nombre}" onerror="this.src='https://via.placeholder.com/300x200/007bff/ffffff?text=${encodeURIComponent(centro.nombre)}'">
                        </a>
                    </figure>
                    <div class="wrapper">
                        <div class="cat_nav">
                            <div class="cat_nav_item">
                                <a href="#"><i class="bi bi-tag"></i> ${tipo}</a>
                            </div>
                        </div>
                        <h3><a href="${sitioWeb !== '#' ? sitioWeb : 'javascript:void(0)'}" ${sitioWeb !== '#' ? 'target="_blank"' : ''}>${centro.nombre}</a></h3>
                        <p>${descripcion.substring(0, 100)}${descripcion.length > 100 ? '...' : ''}</p>
                        <span class="price"><i class="bi bi-geo-alt"></i> ${centro.ciudad}</span>
                    </div>
                    <ul>
                        <li><i class="bi bi-telephone"></i> ${telefono}</li>
                        <li><div class="score"><span>Rating<em>${centro.rating || 4.0}</em></span><strong class="score_val">${rating}</strong></div></li>
                    </ul>
                </div>
            </div>
        `;
    }

    updateMapIfVisible() {
        const mapContainer = document.getElementById('mapContainer');
        if (mapContainer && mapContainer.style.display !== 'none' && this.map) {
            setTimeout(() => this.initMap(), 100);
        }
    }

    hidePreloader() {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.style.display = 'none';
        }
    }
}

// Toggle view mode function
function toggleViewMode(mode) {
    const app = window.centrosApp;
    const mapContainer = document.getElementById('mapContainer');
    const centrosContainer = document.getElementById('centrosContainer');
    const paginacionContainer = document.getElementById('paginacionContainer');
    
    // Update active button
    document.querySelectorAll('.bt_filters').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-view="${mode}"]`).classList.add('active');
    
    app.currentView = mode;
    
    if (mode === 'map') {
        mapContainer.style.display = 'block';
        centrosContainer.style.display = 'none';
        paginacionContainer.style.display = 'none';
        setTimeout(() => app.initMap(), 100);
    } else {
        mapContainer.style.display = 'none';
        centrosContainer.style.display = 'block';
        paginacionContainer.style.display = 'block';
        
        // Update container class based on view mode
        if (mode === 'grid') {
            centrosContainer.className = 'row';
        } else {
            centrosContainer.className = '';
            centrosContainer.id = 'centrosContainer';
        }
        
        app.renderCentros();
        app.renderPagination();
    }
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.centrosApp = new CentrosCulturalesApp();
});