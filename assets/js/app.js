// Aplicación Principal - Calendario Cultural

class CalendarioApp {
    constructor() {
        this.currentPage = 1;
        this.currentLimit = 12;
        this.currentPais = null;
        this.currentMode = 'destacados'; // 'destacados' o 'todos'
        this.currentSearch = '';
        this.currentFilters = {};
        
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
        document.getElementById('btnDestacados').classList.toggle('active', mode === 'destacados');
        document.getElementById('btnTodos').classList.toggle('active', mode === 'todos');
        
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
        
        // Agregar animación
        container.querySelectorAll('.evento-card').forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('fade-in');
            }, index * 100);
        });
    }

    createEventoCard(evento) {
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const fechaFormateada = fecha.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: 'short'
        });
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = evento.imagen_destacada 
            ? `uploads/${evento.imagen_destacada}` 
            : 'https://via.placeholder.com/300x200?text=Evento';

        return `
            <div class="col-md-6 col-lg-4">
                <div class="card evento-card h-100" onclick="this.showEventoDetail(${evento.id})">
                    ${evento.destacado ? '<div class="evento-destacado"><i class="bi bi-star-fill"></i> Destacado</div>' : ''}
                    
                    <img src="${imagenUrl}" class="card-img-top evento-imagen" alt="${evento.titulo}">
                    
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="evento-fecha">
                                <div>${fechaFormateada}</div>
                                <small class="evento-hora">${horaFormateada}</small>
                            </div>
                            ${evento.categoria_nombre ? `<span class="badge evento-categoria">${evento.categoria_nombre}</span>` : ''}
                        </div>
                        
                        <h5 class="evento-titulo">${evento.titulo}</h5>
                        
                        ${evento.resumen ? `<p class="evento-descripcion flex-grow-1">${this.truncateText(evento.resumen, 100)}</p>` : ''}
                        
                        <div class="mt-auto">
                            ${evento.centro_cultural_nombre ? `
                                <div class="evento-ubicacion mb-2">
                                    <i class="bi bi-building"></i> ${evento.centro_cultural_nombre}
                                </div>
                            ` : ''}
                            
                            ${evento.ciudad_nombre ? `
                                <div class="evento-ubicacion">
                                    <i class="bi bi-geo-alt"></i> ${evento.ciudad_nombre}${evento.pais_nombre ? ', ' + evento.pais_nombre : ''}
                                </div>
                            ` : ''}
                            
                            ${evento.tipo_fecha === 'recurrente' ? `
                                <span class="badge badge-recurrente mt-2">
                                    <i class="bi bi-arrow-repeat"></i> Recurrente
                                </span>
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