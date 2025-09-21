// Noticias JavaScript
class NoticiasApp {
    constructor() {
        this.currentPage = 1;
        this.itemsPerPage = 6;
        this.currentCategory = '';
        this.searchTerm = '';
        this.noticias = [];
        this.categorias = [];
        
        this.init();
    }

    async init() {
        console.log('Initializing NoticiasApp...');
        this.showLoading();
        await this.loadNoticias();
        this.setupEventListeners();
        this.hideLoading();
    }

    async loadNoticias() {
        console.log('Loading noticias from API...');
        
        try {
            const apiUrl = '/calendario-cultural/api/public';
            const response = await fetch(`${apiUrl}/noticias?limit=50`);
            
            if (response.ok) {
                const data = await response.json();
                console.log('API Response:', data);
                
                if (data.success && data.data) {
                    this.noticias = data.data.map(noticia => ({
                        ...noticia,
                        imagen_principal: noticia.imagen_destacada || 'https://via.placeholder.com/600x300/007bff/ffffff?text=Noticia',
                        categoria_nombre: noticia.categoria_nombre || 'General',
                        autor: noticia.autor_nombre || noticia.autor || 'Redacción',
                        vistas: parseInt(noticia.vistas) || 0,
                        ciudad_nombre: noticia.ciudad_nombre || noticia.ciudad || ''
                    }));
                    
                    // Extract unique categories
                    const uniqueCategories = [...new Set(this.noticias.map(n => n.categoria_nombre).filter(c => c))];
                    this.categorias = uniqueCategories.map((nombre, index) => ({ id: index + 1, nombre }));
                    
                    console.log('Loaded noticias:', this.noticias.length);
                } else {
                    console.warn('No news data in response');
                    this.noticias = [];
                    this.categorias = [];
                }
            } else {
                console.error('API response not ok:', response.status);
                this.noticias = [];
                this.categorias = [];
            }
        } catch (error) {
            console.error('Error loading noticias from API:', error);
            this.noticias = [];
            this.categorias = [];
        }
        
        console.log('Rendering components...');
        this.renderCategorias();
        this.renderNoticias();
        this.renderRecentNews(this.noticias.slice(0, 3));
        console.log('Noticias loaded successfully');
    }

    renderCategorias() {
        const container = document.getElementById('categoriasList');
        if (!container) return;

        let html = '<li><a href="#" data-categoria="" class="active">Todas las categorías</a></li>';
        
        this.categorias.forEach(categoria => {
            html += `<li><a href="#" data-categoria="${categoria.id}">${categoria.nombre}</a></li>`;
        });

        container.innerHTML = html;
    }

    renderNoticias() {
        const container = document.getElementById('noticiasContainer');
        if (!container) return;

        if (this.noticias.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-newspaper"></i>
                    <h3>No se encontraron noticias</h3>
                    <p>No hay noticias disponibles en este momento.</p>
                </div>
            `;
            return;
        }

        let html = '';
        this.noticias.forEach((noticia, index) => {
            const fecha = new Date(noticia.fecha_publicacion).toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            const imagenUrl = noticia.imagen_principal || 'https://via.placeholder.com/600x300/007bff/ffffff?text=Noticia';
            const resumen = noticia.resumen || 'Sin resumen disponible';

            html += `
                <div class="post">
                    <a href="noticias/${noticia.meta_slug || noticia.slug}" title="${noticia.titulo}">
                        <img src="${imagenUrl}" alt="${noticia.titulo}" class="img-fluid">
                    </a>
                    <div class="post_info clearfix">
                        <div class="post-left">
                            <ul>
                                <li><i class="bi bi-calendar"></i> ${fecha}</li>
                                ${noticia.categoria_nombre ? `<li><i class="bi bi-folder"></i> En <a href="#" data-categoria="${noticia.categoria_id || ''}">${noticia.categoria_nombre}</a></li>` : ''}
                                ${noticia.ciudad_nombre ? `<li><i class="bi bi-geo-alt"></i> ${noticia.ciudad_nombre}</li>` : ''}
                                ${noticia.autor ? `<li><i class="bi bi-person"></i> Por ${noticia.autor}</li>` : ''}
                            </ul>
                        </div>
                        <div class="post-right">
                            <i class="bi bi-eye"></i> ${noticia.vistas || 0} vistas
                        </div>
                    </div>
                    <h2><a href="noticias/${noticia.meta_slug || noticia.slug}">${noticia.titulo}</a></h2>
                    <p>${resumen}</p>
                    <a href="noticias/${noticia.meta_slug || noticia.slug}" class="btn_1" title="${noticia.titulo}">Leer más</a>
                </div>
            `;

            if (index < this.noticias.length - 1) {
                html += '<hr>';
            }
        });

        container.innerHTML = html;
    }

    renderRecentNews(noticias) {
        const container = document.getElementById('recentNews');
        if (!container) return;

        let html = '';
        noticias.forEach(noticia => {
            const fecha = new Date(noticia.fecha_publicacion).toLocaleDateString('es-ES', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            html += `
                <li>
                    <i class="bi bi-calendar"></i> ${fecha}
                    <div><a href="noticias/${noticia.meta_slug || noticia.slug}">${noticia.titulo}</a></div>
                </li>
            `;
        });

        container.innerHTML = html;
    }

    setupEventListeners() {
        // Search functionality
        const searchBtn = document.getElementById('searchBtn');
        const searchInput = document.getElementById('searchInput');
        
        if (searchBtn) {
            searchBtn.addEventListener('click', () => this.handleSearch());
        }
        
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.handleSearch();
                }
            });
        }

        // Category filters
        document.addEventListener('click', (e) => {
            if (e.target.matches('#categoriasList a')) {
                e.preventDefault();
                this.handleCategoryFilter(e.target);
            }
        });
    }

    handleSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            this.searchTerm = searchInput.value.trim().toLowerCase();
            this.currentPage = 1;
            this.currentCategory = ''; // Reset category when searching
            // Update active category
            document.querySelectorAll('#categoriasList a').forEach(a => a.classList.remove('active'));
            document.querySelector('#categoriasList a[data-categoria=""]').classList.add('active');
            this.filterAndRenderNoticias();
        }
    }

    handleCategoryFilter(element) {
        // Update active state
        document.querySelectorAll('#categoriasList a').forEach(a => a.classList.remove('active'));
        element.classList.add('active');
        
        this.currentCategory = element.dataset.categoria;
        this.currentPage = 1;
        this.searchTerm = ''; // Reset search when filtering by category
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
        this.filterAndRenderNoticias();
    }

    filterAndRenderNoticias() {
        let filteredNoticias = [...this.noticias];
        
        // Apply search filter
        if (this.searchTerm) {
            filteredNoticias = filteredNoticias.filter(noticia => 
                noticia.titulo.toLowerCase().includes(this.searchTerm) ||
                noticia.resumen.toLowerCase().includes(this.searchTerm) ||
                noticia.categoria_nombre.toLowerCase().includes(this.searchTerm)
            );
        }
        
        // Apply category filter
        if (this.currentCategory) {
            const categoryName = this.categorias.find(c => c.id == this.currentCategory)?.nombre;
            if (categoryName) {
                filteredNoticias = filteredNoticias.filter(noticia => 
                    noticia.categoria_nombre === categoryName
                );
            }
        }
        
        // Update noticias for rendering
        const originalNoticias = this.noticias;
        this.noticias = filteredNoticias;
        this.renderNoticias();
        this.noticias = originalNoticias; // Restore original data
    }

    showLoading() {
        const loading = document.getElementById('loading');
        if (loading) loading.style.display = 'block';
    }

    hideLoading() {
        const loading = document.getElementById('loading');
        if (loading) loading.style.display = 'none';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing NoticiasApp...');
    new NoticiasApp();
});