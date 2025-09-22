// Noticias - Frontend

class NoticiasApp {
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
        await this.loadNoticias();
    }

    async loadInitialData() {
        try {
            // Cargar países
            const paisesResponse = await calendarioAPI.getPaises();
            if (paisesResponse.success) {
                this.populatePaisSelector(paisesResponse.data);
            }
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

    bindEvents() {
        // Selector de país
        document.getElementById('paisSelector').addEventListener('change', (e) => {
            this.currentPais = e.target.value || null;
            this.currentPage = 1;
            this.loadNoticias();
        });

        // Búsqueda
        document.getElementById('btnBuscar').addEventListener('click', () => {
            this.performSearch();
        });

        document.getElementById('buscarInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.performSearch();
            }
        });

        // Filtro de fecha
        document.getElementById('fechaFiltro').addEventListener('change', () => {
            this.updateFilters();
        });
    }

    performSearch() {
        this.currentSearch = document.getElementById('buscarInput').value.trim();
        this.currentPage = 1;
        this.loadNoticias();
    }

    updateFilters() {
        const fecha = document.getElementById('fechaFiltro').value;
        
        this.currentFilters = {
            fecha: fecha || null
        };
        
        this.currentPage = 1;
        this.loadNoticias();
    }

    async loadNoticias() {
        this.showLoading(true);
        
        try {
            const params = {
                page: this.currentPage,
                limit: this.currentLimit
            };

            if (this.currentFilters.fecha) {
                params.fecha = this.currentFilters.fecha;
            }

            let response;
            if (this.currentSearch) {
                response = await calendarioAPI.buscarNoticias(this.currentSearch, params);
            } else {
                response = await calendarioAPI.getNoticias(params);
            }

            if (response.success) {
                this.renderNoticias(response.data);
            } else {
                this.showError('Error al cargar noticias');
            }
        } catch (error) {
            console.error('Error loading noticias:', error);
            this.showError('Error de conexión');
        } finally {
            this.showLoading(false);
        }
    }

    renderNoticias(noticias) {
        const container = document.getElementById('noticiasContainer');
        
        if (!noticias || noticias.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-newspaper"></i>
                        <h4>No hay noticias disponibles</h4>
                        <p>No se encontraron noticias que coincidan con los criterios seleccionados.</p>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = noticias.map(noticia => this.createNoticiaCard(noticia)).join('');
        
        document.getElementById('noticiasCount').textContent = noticias.length;
        
        container.querySelectorAll('.noticia-card').forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('kt-animate');
            }, index * 100);
        });
    }

    createNoticiaCard(noticia) {
        const fecha = new Date(noticia.fecha_publicacion);
        const fechaFormateada = fecha.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        const imagenUrl = noticia.imagen_destacada 
            ? `${APP_CONFIG.baseUrl}/${noticia.imagen_destacada}` 
            : 'https://via.placeholder.com/300x200?text=Noticia';

        return `
            <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                <div class="noticia-card" onclick="app.showNoticiaDetail(${noticia.id})">
                    <div class="noticia-image-container">
                        <img src="${imagenUrl}" class="noticia-imagen" alt="${noticia.titulo}">
                        <div class="noticia-fecha-corner">
                            <div class="fecha-publicacion">${fechaFormateada}</div>
                        </div>
                    </div>
                    
                    <div class="noticia-content">
                        <div class="noticia-header">
                            <h5 class="noticia-titulo">${noticia.titulo}</h5>
                        </div>
                        
                        ${noticia.resumen ? `<p class="noticia-descripcion">${this.truncateText(noticia.resumen, 100)}</p>` : ''}
                        
                        <div class="noticia-footer">
                            ${noticia.autor ? `
                                <div class="noticia-autor">
                                    <i class="bi bi-person me-1"></i>${noticia.autor}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    showNoticiaDetail(noticiaId) {
        console.log('Mostrar detalle de la noticia:', noticiaId);
    }

    showLoading(show) {
        document.getElementById('loading').style.display = show ? 'block' : 'none';
        document.getElementById('noticiasContainer').style.display = show ? 'none' : 'block';
    }

    showError(message) {
        const container = document.getElementById('noticiasContainer');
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

// Inicializar aplicación
document.addEventListener('DOMContentLoaded', () => {
    window.app = new NoticiasApp();
});