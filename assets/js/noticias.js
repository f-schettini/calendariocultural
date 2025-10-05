// Noticias - Frontend
class NoticiasApp {
    constructor() {
        this.noticias = [
            {
                id: 1,
                titulo: 'Festival Internacional de Arte Contemporáneo 2024',
                resumen: 'El festival más importante de arte contemporáneo de la región llega con propuestas innovadoras.',
                fecha_publicacion: '2024-01-15',
                autor_nombre: 'María García',
                ciudad_nombre: 'Quito',
                ciudad_id: 1,
                provincia_nombre: 'Pichincha',
                provincia_id: 1,
                pais_nombre: 'Ecuador',
                pais_id: 1,
                categoria_nombre: 'Arte',
                categoria_id: 1
            },
            {
                id: 2,
                titulo: 'Nueva Biblioteca Municipal Inaugurada',
                resumen: 'La nueva biblioteca cuenta con tecnología de última generación y espacios modernos.',
                fecha_publicacion: '2024-01-10',
                autor_nombre: 'Carlos Mendoza',
                ciudad_nombre: 'Guayaquil',
                ciudad_id: 2,
                provincia_nombre: 'Guayas',
                provincia_id: 2,
                pais_nombre: 'Ecuador',
                pais_id: 1,
                categoria_nombre: 'Cultura',
                categoria_id: 2
            },
            {
                id: 3,
                titulo: 'Exposición de Fotografía en Buenos Aires',
                resumen: 'Una muestra que retrata la diversidad cultural argentina.',
                fecha_publicacion: '2024-01-08',
                autor_nombre: 'Ana Rodríguez',
                ciudad_nombre: 'Buenos Aires',
                ciudad_id: 3,
                provincia_nombre: 'Buenos Aires',
                provincia_id: 3,
                pais_nombre: 'Argentina',
                pais_id: 2,
                categoria_nombre: 'Arte',
                categoria_id: 1
            }
        ];
        this.filteredNoticias = [...this.noticias];
        this.filters = { pais: '', provincia: '', ciudad: '', categoria: '' };
        this.searchTerm = '';
        this.init();
    }

    async init() {
        this.loadFiltersFromNoticias();
        this.renderNoticias();
        this.bindEvents();
    }

    renderNoticias() {
        const container = document.getElementById('noticiasContainer');
        if (!container) return;

        if (this.filteredNoticias.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-newspaper" style="font-size: 3rem; color: #ccc;"></i>
                    <h4 class="mt-3">No hay noticias disponibles</h4>
                    <p class="text-muted">No se encontraron noticias con los filtros seleccionados.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = this.filteredNoticias.map(noticia => this.createNoticiaCard(noticia)).join('');
        this.updateCounts();
    }

    createNoticiaCard(noticia) {
        const fecha = new Date(noticia.fecha_publicacion);
        const fechaFormateada = fecha.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        const imagenUrl = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNiIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vdGljaWE8L3RleHQ+PC9zdmc+';

        return `
            <article class="blog_post">
                <div class="post_info clearfix">
                    <div class="post-left">
                        <ul>
                            <li><i class="bi bi-calendar"></i>${fechaFormateada}</li>
                            <li><i class="bi bi-person"></i>Por ${noticia.autor_nombre || 'Redacción'}</li>
                            ${noticia.ciudad_nombre ? `<li><i class="bi bi-geo-alt"></i>${noticia.ciudad_nombre}</li>` : ''}
                        </ul>
                    </div>
                </div>
                <h2>${noticia.titulo}</h2>
                <div class="post_content">
                    <div class="img_container">
                        <img src="${imagenUrl}" alt="${noticia.titulo}" class="img-fluid">
                    </div>
                    <p>${noticia.resumen}</p>
                    <p><a href="#" class="btn_1 outline" onclick="app.showNoticiaDetail(${noticia.id})">Leer más</a></p>
                </div>
            </article>
        `;
    }

    updateCounts() {
        const totalNoticias = document.getElementById('totalNoticias');
        if (totalNoticias) {
            totalNoticias.textContent = `(${this.filteredNoticias.length})`;
        }
    }

    loadFiltersFromNoticias() {
        // Get unique countries from noticias
        const paisesMap = new Map();
        this.noticias.forEach(n => {
            if (n.pais_id && n.pais_nombre) {
                paisesMap.set(n.pais_id, { id: n.pais_id, nombre: n.pais_nombre });
            }
        });
        const paisesConNoticias = Array.from(paisesMap.values());
        this.populateSelect('paisSelector', paisesConNoticias, 'Todos los países');
        
        this.updateCategoryNav();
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
        // Location filters
        const paisSelector = document.getElementById('paisSelector');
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
                    catNav.querySelectorAll('a').forEach(link => link.removeAttribute('id'));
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
    }

    loadProvincias() {
        if (!this.filters.pais) {
            this.populateSelect('provinciaSelector', [], 'Todas las provincias');
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        const provinciasMap = new Map();
        this.noticias
            .filter(n => n.pais_id == this.filters.pais)
            .forEach(n => {
                if (n.provincia_id && n.provincia_nombre) {
                    provinciasMap.set(n.provincia_id, { id: n.provincia_id, nombre: n.provincia_nombre });
                }
            });
        const provinciasConNoticias = Array.from(provinciasMap.values());
        
        this.populateSelect('provinciaSelector', provinciasConNoticias, 'Todas las provincias');
        this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
    }

    loadCiudades() {
        if (!this.filters.provincia) {
            this.populateSelect('ciudadSelector', [], 'Todas las ciudades');
            return;
        }

        const ciudadesMap = new Map();
        this.noticias
            .filter(n => n.provincia_id == this.filters.provincia)
            .forEach(n => {
                if (n.ciudad_id && n.ciudad_nombre) {
                    ciudadesMap.set(n.ciudad_id, { id: n.ciudad_id, nombre: n.ciudad_nombre });
                }
            });
        const ciudadesConNoticias = Array.from(ciudadesMap.values());
        
        this.populateSelect('ciudadSelector', ciudadesConNoticias, 'Todas las ciudades');
    }

    performSearch() {
        const searchInput = document.getElementById('searchInput');
        this.searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        this.applyFilters();
    }

    applyFilters() {
        this.filteredNoticias = this.noticias.filter(noticia => {
            // Location filters
            if (this.filters.pais && noticia.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && noticia.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && noticia.ciudad_id != this.filters.ciudad) return false;
            
            // Category filter
            if (this.filters.categoria && noticia.categoria_id != this.filters.categoria) return false;
            
            // Search filter
            if (this.searchTerm) {
                const searchFields = [
                    noticia.titulo,
                    noticia.resumen
                ].filter(field => field).join(' ').toLowerCase();
                
                if (!searchFields.includes(this.searchTerm)) return false;
            }
            
            return true;
        });
        
        this.renderNoticias();
        this.updateCategoryNav();
    }

    updateCategoryNav() {
        const catNav = document.getElementById('cat_nav');
        if (!catNav) return;

        // Get noticias filtered by location only
        const noticiasParaCategorias = this.noticias.filter(noticia => {
            if (this.filters.pais && noticia.pais_id != this.filters.pais) return false;
            if (this.filters.provincia && noticia.provincia_id != this.filters.provincia) return false;
            if (this.filters.ciudad && noticia.ciudad_id != this.filters.ciudad) return false;
            return true;
        });

        // Get categories with noticias for current location
        const categoriasConNoticias = new Map();
        noticiasParaCategorias.forEach(noticia => {
            if (noticia.categoria_id && noticia.categoria_nombre) {
                if (!categoriasConNoticias.has(noticia.categoria_id)) {
                    categoriasConNoticias.set(noticia.categoria_id, {
                        id: noticia.categoria_id,
                        nombre: noticia.categoria_nombre,
                        count: 0
                    });
                }
                categoriasConNoticias.get(noticia.categoria_id).count++;
            }
        });

        let navHTML = `<li><a href="#" id="active" style="color: #333 !important;"><i class="bi bi-newspaper"></i>Todas las noticias <span id="totalNoticias">(${noticiasParaCategorias.length})</span></a></li>`;
        
        Array.from(categoriasConNoticias.values()).forEach(categoria => {
            navHTML += `<li><a href="#" data-categoria="${categoria.id}" style="color: #333 !important;"><i class="bi bi-tag"></i>${categoria.nombre} <span>(${categoria.count})</span></a></li>`;
        });

        catNav.innerHTML = navHTML;
    }



    truncateText(text, maxLength) {
        if (!text || text.length <= maxLength) return text || '';
        return text.substring(0, maxLength) + '...';
    }

    showNoticiaDetail(noticiaId) {
        const noticia = this.noticias.find(n => n.id == noticiaId);
        if (!noticia) {
            alert('Noticia no encontrada');
            return;
        }
        
        alert(`Detalle de: ${noticia.titulo}\n\nFuncionalidad en desarrollo`);
    }
}

// Initialize app
document.addEventListener('DOMContentLoaded', () => {
    window.app = new NoticiasApp();
});