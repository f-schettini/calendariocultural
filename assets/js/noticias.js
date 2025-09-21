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
        await this.loadCategorias();
        await this.loadNoticias();
        this.setupEventListeners();
    }

    async loadCategorias() {
        try {
            const response = await fetch(`${API_BASE_URL}/categorias-noticias`);
            if (response.ok) {
                this.categorias = await response.json();
                this.renderCategorias();
            }
        } catch (error) {
            console.error('Error loading categorias:', error);
        }
    }

    async loadNoticias() {
        this.showLoading();
        
        try {
            let url = `${API_BASE_URL}/noticias?page=${this.currentPage}&limit=${this.itemsPerPage}`;
            
            if (this.currentCategory) {
                url += `&categoria_id=${this.currentCategory}`;
            }

            const response = await fetch(url);
            if (response.ok) {
                const data = await response.json();
                this.noticias = data.data || [];
                this.renderNoticias();
                this.renderPagination(data.meta?.total_items || 0);
                this.loadRecentNews();
            } else {
                this.showError('Error al cargar las noticias');
            }
        } catch (error) {
            console.error('Error loading noticias:', error);
            this.showError('Error de conexión');
        } finally {
            this.hideLoading();
        }
    }

    async loadRecentNews() {
        try {
            const response = await fetch(`${API_BASE_URL}/noticias?limit=5`);
            if (response.ok) {
                const data = await response.json();
                this.renderRecentNews(data.data || []);
            }
        } catch (error) {
            console.error('Error loading recent news:', error);
        }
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

            const imagenUrl = noticia.imagen_principal || 'imgs/default-news.jpg';
            const resumen = noticia.resumen || (noticia.contenido ? noticia.contenido.substring(0, 200) + '...' : 'Sin resumen disponible');

            html += `
                <div class="post">
                    <a href="#" title="${noticia.titulo}">
                        <img src="${imagenUrl}" alt="${noticia.titulo}" class="img-fluid">
                    </a>
                    <div class="post_info clearfix">
                        <div class="post-left">
                            <ul>
                                <li><i class="bi bi-calendar"></i> ${fecha}</li>
                                ${noticia.categoria_nombre ? `<li><i class="bi bi-folder"></i> En <a href="#" data-categoria="${noticia.categoria_id}">${noticia.categoria_nombre}</a></li>` : ''}
                                ${noticia.ciudad_nombre ? `<li><i class="bi bi-geo-alt"></i> ${noticia.ciudad_nombre}</li>` : ''}
                                ${noticia.autor_nombre ? `<li><i class="bi bi-person"></i> Por ${noticia.autor_nombre}</li>` : ''}
                            </ul>
                        </div>
                        <div class="post-right">
                            <i class="bi bi-eye"></i> ${noticia.vistas || 0} vistas
                        </div>
                    </div>
                    <h2><a href="#">${noticia.titulo}</a></h2>
                    <p>${resumen}</p>
                    <a href="#" class="btn_1" title="${noticia.titulo}">Leer más</a>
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
                    <div><a href="#">${noticia.titulo}</a></div>
                </li>
            `;
        });

        container.innerHTML = html;
    }

    renderPagination(total) {
        const container = document.getElementById('paginacionContainer');
        const pagination = document.getElementById('paginacion');
        
        if (!container || !pagination) return;

        const totalPages = Math.ceil(total / this.itemsPerPage);
        
        if (totalPages <= 1) {
            container.style.display = 'none';
            return;
        }

        container.style.display = 'block';

        let html = '';
        
        // Previous button
        if (this.currentPage > 1) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${this.currentPage - 1}" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            `;
        }

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === this.currentPage) {
                html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
            }
        }

        // Next button
        if (this.currentPage < totalPages) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${this.currentPage + 1}" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            `;
        }

        pagination.innerHTML = html;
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
            
            if (e.target.matches('.pagination a')) {
                e.preventDefault();
                const page = parseInt(e.target.dataset.page);
                if (page) {
                    this.currentPage = page;
                    this.loadNoticias();
                }
            }
        });
    }

    handleSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            this.searchTerm = searchInput.value.trim();
            this.currentPage = 1;
            this.loadNoticias();
        }
    }

    handleCategoryFilter(element) {
        // Update active state
        document.querySelectorAll('#categoriasList a').forEach(a => a.classList.remove('active'));
        element.classList.add('active');
        
        this.currentCategory = element.dataset.categoria;
        this.currentPage = 1;
        this.loadNoticias();
    }

    showLoading() {
        const loading = document.getElementById('loading');
        if (loading) loading.style.display = 'block';
    }

    hideLoading() {
        const loading = document.getElementById('loading');
        if (loading) loading.style.display = 'none';
    }

    showError(message) {
        const container = document.getElementById('noticiasContainer');
        if (container) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-exclamation-triangle"></i>
                    <h3>Error</h3>
                    <p>${message}</p>
                </div>
            `;
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new NoticiasApp();
});