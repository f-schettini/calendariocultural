// News Detail JavaScript for Clean URLs
class NoticiaDetalleApp {
    constructor() {
        this.noticiaSlug = window.noticiaSlug || '';
        this.noticia = null;
        this.noticias = [];
        this.categorias = [];
        
        this.init();
    }

    async init() {
        if (!this.noticiaSlug) {
            this.showError();
            return;
        }

        await this.loadNoticia();
        await this.loadRecentNews();
        await this.loadCategorias();
        this.setupEventListeners();
    }

    async loadNoticia() {
        try {
            const apiUrl = '/calendario-cultural/api/public';
            let response = await fetch(`${apiUrl}/noticias/slug/${this.noticiaSlug}`);
            
            if (!response.ok && !isNaN(this.noticiaSlug)) {
                response = await fetch(`${apiUrl}/noticias/${this.noticiaSlug}`);
            }
            
            if (response.ok) {
                const data = await response.json();
                if (data.success && data.data) {
                    this.noticia = {
                        ...data.data,
                        imagen_principal: data.data.imagen_destacada || 'https://via.placeholder.com/800x400/007bff/ffffff?text=Noticia',
                        categoria_nombre: data.data.categoria_nombre || 'General',
                        autor: data.data.autor_nombre || data.data.autor || 'Redacción',
                        vistas: parseInt(data.data.vistas) || 0,
                        ciudad_nombre: data.data.ciudad_nombre || data.data.ciudad || ''
                    };
                    this.renderNoticia();
                    this.hideLoading();
                } else {
                    this.showError();
                }
            } else {
                this.showError();
            }
        } catch (error) {
            console.error('Error loading noticia:', error);
            this.showError();
        }
    }

    async loadRecentNews() {
        try {
            const apiUrl = '/calendario-cultural/api/public';
            const response = await fetch(`${apiUrl}/noticias?limit=5`);
            
            if (response.ok) {
                const data = await response.json();
                if (data.success && data.data) {
                    this.noticias = data.data.filter(n => (n.meta_slug || n.slug) != this.noticiaSlug).slice(0, 3);
                    this.renderRecentNews();
                }
            }
        } catch (error) {
            console.error('Error loading recent news:', error);
        }
    }

    async loadCategorias() {
        try {
            const apiUrl = '/calendario-cultural/api/public';
            const response = await fetch(`${apiUrl}/noticias?limit=50`);
            
            if (response.ok) {
                const data = await response.json();
                if (data.success && data.data) {
                    const uniqueCategories = [...new Set(data.data.map(n => n.categoria_nombre).filter(c => c))];
                    this.categorias = uniqueCategories.map((nombre, index) => ({ id: index + 1, nombre }));
                    this.renderCategorias();
                }
            }
        } catch (error) {
            console.error('Error loading categories:', error);
        }
    }

    renderNoticia() {
        const container = document.getElementById('noticiaContainer');
        if (!container || !this.noticia) return;

        const fecha = new Date(this.noticia.fecha_publicacion).toLocaleDateString('es-ES', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        const contenido = this.noticia.contenido || this.noticia.resumen || 'Contenido no disponible';

        container.innerHTML = `
            <div class="single_post">
                <img src="${this.noticia.imagen_principal}" alt="${this.noticia.titulo}" class="img-fluid">
                <div class="post_info clearfix">
                    <div class="post-left">
                        <ul>
                            <li><i class="bi bi-calendar"></i> ${fecha}</li>
                            ${this.noticia.categoria_nombre ? `<li><i class="bi bi-folder"></i> En ${this.noticia.categoria_nombre}</li>` : ''}
                            ${this.noticia.ciudad_nombre ? `<li><i class="bi bi-geo-alt"></i> ${this.noticia.ciudad_nombre}</li>` : ''}
                            ${this.noticia.autor ? `<li><i class="bi bi-person"></i> Por ${this.noticia.autor}</li>` : ''}
                        </ul>
                    </div>
                    <div class="post-right">
                        <i class="bi bi-eye"></i> ${this.noticia.vistas} vistas
                    </div>
                </div>
                <h1>${this.noticia.titulo}</h1>
                <div class="post-content">
                    ${contenido.split('\n').map(p => p.trim() ? `<p>${p}</p>` : '').join('')}
                </div>
                <div class="post-navigation mt-4">
                    <a href="../noticias" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Volver a noticias
                    </a>
                </div>
            </div>
        `;

        container.style.display = 'block';
        document.title = `${this.noticia.titulo} - Calendario Cultural`;
    }

    renderRecentNews() {
        const container = document.getElementById('recentNews');
        if (!container) return;

        let html = '';
        this.noticias.forEach(noticia => {
            const fecha = new Date(noticia.fecha_publicacion).toLocaleDateString('es-ES', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            html += `
                <li>
                    <i class="bi bi-calendar"></i> ${fecha}
                    <div><a href="/calendario-cultural/noticias/${noticia.meta_slug || noticia.slug}">${noticia.titulo}</a></div>
                </li>
            `;
        });

        container.innerHTML = html;
    }

    renderCategorias() {
        const container = document.getElementById('categoriasList');
        if (!container) return;

        let html = '<li><a href="../noticias">Todas las categorías</a></li>';
        
        this.categorias.forEach(categoria => {
            html += `<li><a href="../noticias?categoria=${encodeURIComponent(categoria.nombre)}">${categoria.nombre}</a></li>`;
        });

        container.innerHTML = html;
    }

    setupEventListeners() {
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
    }

    handleSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput && searchInput.value.trim()) {
            window.location.href = `../noticias?search=${encodeURIComponent(searchInput.value.trim())}`;
        }
    }

    hideLoading() {
        document.getElementById('loading').style.display = 'none';
    }

    showError() {
        document.getElementById('loading').style.display = 'none';
        document.getElementById('errorState').style.display = 'block';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new NoticiaDetalleApp();
});