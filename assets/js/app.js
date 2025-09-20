// Aplicación Principal - Calendario Cultural

class CalendarioApp {
    constructor() {
        this.currentPage = 1;
        this.currentLimit = 12;
        this.currentPais = null;
        this.currentMode = 'destacados'; // 'destacados' o 'todos'
        this.currentSearch = '';
        this.currentFilters = {};
        this.bannerConfig = null;
        
        this.init();
    }

    async init() {
        await this.loadInitialData();
        this.bindEvents();
        await this.loadEventos();
    }

    async loadInitialData() {
        try {
            // Cargar países
            const paisesResponse = await calendarioAPI.getPaises();
            if (paisesResponse.success) {
                this.populatePaisSelector(paisesResponse.data);
            }

            // Cargar categorías
            const categoriasResponse = await calendarioAPI.getCategoriasEventos();
            if (categoriasResponse.success) {
                this.populateCategoriasFiltros(categoriasResponse.data);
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

    populateCategoriasFiltros(categorias) {
        const container = document.getElementById('categoriasFiltros');
        container.innerHTML = '';
        
        categorias.forEach(categoria => {
            const div = document.createElement('div');
            div.className = 'form-check';
            div.innerHTML = `
                <input class="form-check-input categoria-filter" type="checkbox" value="${categoria.id}" id="cat${categoria.id}">
                <label class="form-check-label" for="cat${categoria.id}">
                    ${categoria.nombre}
                </label>
            `;
            container.appendChild(div);
        });
    }

    bindEvents() {
        // Selector de país
        document.getElementById('paisSelector').addEventListener('change', (e) => {
            this.currentPais = e.target.value || null;
            this.currentPage = 1;
            this.loadEventos();
        });

        // Botones de modo
        document.getElementById('btnDestacados').addEventListener('click', () => {
            this.setMode('destacados');
        });

        document.getElementById('btnTodos').addEventListener('click', () => {
            this.setMode('todos');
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

        // Filtros de categoría
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('categoria-filter')) {
                this.updateFilters();
            }
        });

        // Filtro de fecha
        document.getElementById('fechaFiltro').addEventListener('change', () => {
            this.updateFilters();
        });
    }

    setMode(mode) {
        this.currentMode = mode;
        this.currentPage = 1;
        
        // Update UI
        const btnDestacados = document.getElementById('btnDestacados');
        const btnTodos = document.getElementById('btnTodos');
        
        if (mode === 'destacados') {
            btnDestacados.className = 'btn btn-primary kt-btn active';
            btnTodos.className = 'btn btn-light kt-btn';
        } else {
            btnDestacados.className = 'btn btn-light kt-btn';
            btnTodos.className = 'btn btn-primary kt-btn active';
        }
        
        const titulo = mode === 'destacados' ? 'Eventos Destacados' : 'Todos los Eventos';
        document.getElementById('tituloSeccion').textContent = titulo;
        
        this.loadEventos();
    }

    performSearch() {
        this.currentSearch = document.getElementById('buscarInput').value.trim();
        this.currentPage = 1;
        this.loadEventos();
    }

    updateFilters() {
        // Categorías seleccionadas
        const categoriaCheckboxes = document.querySelectorAll('.categoria-filter:checked');
        const categorias = Array.from(categoriaCheckboxes).map(cb => cb.value);
        
        // Fecha seleccionada
        const fecha = document.getElementById('fechaFiltro').value;
        
        this.currentFilters = {
            categorias: categorias.length > 0 ? categorias : null,
            fecha: fecha || null
        };
        
        this.currentPage = 1;
        this.loadEventos();
    }

    async loadEventos() {
        this.showLoading(true);
        
        try {
            let response;
            const params = {
                page: this.currentPage,
                limit: this.currentLimit
            };

            // Agregar filtros
            if (this.currentFilters.categorias) {
                params.categoria_id = this.currentFilters.categorias[0]; // API solo soporta una categoría
            }

            if (this.currentSearch) {
                // Búsqueda
                response = await calendarioAPI.buscarEventos(this.currentSearch, params);
            } else if (this.currentMode === 'destacados') {
                // Eventos destacados
                if (this.currentPais) {
                    response = await calendarioAPI.getEventosPorPais(this.currentPais, { ...params, destacado: 1 });
                } else {
                    response = await calendarioAPI.getEventosDestacados(this.currentLimit);
                }
            } else {
                // Todos los eventos
                if (this.currentPais) {
                    response = await calendarioAPI.getEventosPorPais(this.currentPais, params);
                } else {
                    response = await calendarioAPI.getEventos(params);
                }
            }

            if (response.success) {
                this.renderEventos(response.data);
                if (response.pagination) {
                    this.renderPagination(response.pagination);
                }
            } else {
                this.showError('Error al cargar eventos');
            }
        } catch (error) {
            console.error('Error loading eventos:', error);
            this.showError('Error de conexión');
        } finally {
            this.showLoading(false);
        }
    }

    renderEventos(eventos) {
        const container = document.getElementById('eventosContainer');
        
        if (!eventos || eventos.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <h4>No hay eventos disponibles</h4>
                        <p>No se encontraron eventos que coincidan con los criterios seleccionados.</p>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = eventos.map(evento => this.createEventoCard(evento)).join('');
        
        // Actualizar contador
        document.getElementById('eventosCount').textContent = eventos.length;
        
        // Agregar animación
        container.querySelectorAll('.evento-card').forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('kt-animate');
            }, index * 100);
        });
    }

    createEventoCard(evento) {
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const dia = fecha.toLocaleDateString('es-ES', { day: '2-digit' });
        const mes = fecha.toLocaleDateString('es-ES', { month: 'short' }).toUpperCase();
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = evento.imagen_destacada 
            ? `${APP_CONFIG.baseUrl}/${evento.imagen_destacada}` 
            : 'https://via.placeholder.com/300x200?text=Evento';

        return `
            <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                <div class="evento-card" onclick="app.showEventoDetail(${evento.id})">
                    ${evento.destacado ? '<div class="evento-destacado"><i class="bi bi-star-fill me-1"></i>Destacado</div>' : ''}
                    
                    <div class="evento-image-container">
                        <img src="${imagenUrl}" class="evento-imagen" alt="${evento.titulo}">
                        <div class="evento-fecha-corner">
                            <div class="fecha-dia">${dia}</div>
                            <div class="fecha-mes">${mes}</div>
                            <div class="fecha-hora">${horaFormateada}</div>
                        </div>
                    </div>
                    
                    <div class="evento-content">
                        <div class="evento-header">
                            <h5 class="evento-titulo">${evento.titulo}</h5>
                            ${evento.categoria_nombre ? `<span class="evento-categoria-badge">${evento.categoria_nombre}</span>` : ''}
                        </div>
                        
                        ${evento.resumen ? `<p class="evento-descripcion">${this.truncateText(evento.resumen, 80)}</p>` : ''}
                        
                        <div class="evento-footer">
                            ${evento.centro_cultural_nombre ? `
                                <div class="evento-ubicacion">
                                    <i class="bi bi-building me-1"></i>${evento.centro_cultural_nombre}
                                </div>
                            ` : ''}
                            
                            ${evento.ciudad_nombre ? `
                                <div class="evento-ubicacion">
                                    <i class="bi bi-geo-alt me-1"></i>${evento.ciudad_nombre}${evento.pais_nombre ? ', ' + evento.pais_nombre : ''}
                                </div>
                            ` : ''}
                            
                            ${evento.categoria_nombre ? `
                                <div class="evento-tipo">
                                    <i class="bi bi-tag me-1"></i>${evento.categoria_nombre}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    renderPagination(pagination) {
        const container = document.getElementById('paginacionContainer');
        const paginationList = document.getElementById('paginacion');
        
        if (pagination.total_pages <= 1) {
            container.style.display = 'none';
            return;
        }

        container.style.display = 'block';
        paginationList.innerHTML = '';

        // Botón anterior
        if (pagination.current_page > 1) {
            paginationList.innerHTML += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="app.goToPage(${pagination.current_page - 1})">Anterior</a>
                </li>
            `;
        }

        // Páginas
        const startPage = Math.max(1, pagination.current_page - 2);
        const endPage = Math.min(pagination.total_pages, pagination.current_page + 2);

        for (let i = startPage; i <= endPage; i++) {
            const active = i === pagination.current_page ? 'active' : '';
            paginationList.innerHTML += `
                <li class="page-item ${active}">
                    <a class="page-link" href="#" onclick="app.goToPage(${i})">${i}</a>
                </li>
            `;
        }

        // Botón siguiente
        if (pagination.current_page < pagination.total_pages) {
            paginationList.innerHTML += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="app.goToPage(${pagination.current_page + 1})">Siguiente</a>
                </li>
            `;
        }
    }

    goToPage(page) {
        this.currentPage = page;
        this.loadEventos();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    showEventoDetail(eventoId) {
        // TODO: Implementar modal o página de detalle
        console.log('Mostrar detalle del evento:', eventoId);
    }

    showLoading(show) {
        document.getElementById('loading').style.display = show ? 'block' : 'none';
        document.getElementById('eventosContainer').style.display = show ? 'none' : 'block';
    }

    showError(message) {
        const container = document.getElementById('eventosContainer');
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

// Inicializar aplicación cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.app = new CalendarioApp();
});