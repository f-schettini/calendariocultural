// Aplicación Simple - Calendario Cultural
console.log('App Simple loading...');

class CalendarioAppSimple {
    constructor() {
        console.log('CalendarioAppSimple constructor');
        this.eventos = [];
        this.init();
    }

    async init() {
        console.log('CalendarioAppSimple init started');
        
        // Ensure content is visible first
        this.ensureContentVisible();
        
        try {
            // Load events
            await this.loadEventos();
            
            // Render events
            this.renderEventos();
            
            console.log('CalendarioAppSimple init completed successfully');
        } catch (error) {
            console.error('Error in CalendarioAppSimple init:', error);
            this.showError();
        }
    }

    ensureContentVisible() {
        console.log('Ensuring content visibility...');
        
        // Hide preloader
        const preloader = document.getElementById('preloader');
        if (preloader) {
            preloader.style.display = 'none';
        }
        
        // Hide layer
        const layer = document.querySelector('.layer');
        if (layer) {
            layer.style.display = 'none';
        }
        
        // Show main elements
        const elements = ['header', '.container', 'footer', 'main'];
        elements.forEach(selector => {
            const els = document.querySelectorAll(selector);
            els.forEach(el => {
                el.style.visibility = 'visible';
                el.style.opacity = '1';
                if (el.style.display === 'none') {
                    el.style.display = '';
                }
            });
        });
        
        // Show body
        document.body.style.visibility = 'visible';
        document.body.style.opacity = '1';
        
        console.log('Content visibility ensured');
    }

    async loadEventos() {
        console.log('Loading eventos...');
        
        try {
            const response = await fetch('/calendario-cultural/api/public/eventos?limit=20');
            
            if (response.ok) {
                const data = await response.json();
                console.log('API Response:', data);
                
                if (data.success && data.data) {
                    this.eventos = data.data;
                    console.log('Loaded', this.eventos.length, 'eventos');
                } else {
                    console.warn('No events data in response');
                    this.eventos = [];
                }
            } else {
                console.error('API response not ok:', response.status);
                this.eventos = [];
            }
        } catch (error) {
            console.error('Error loading eventos:', error);
            this.eventos = [];
        }
    }

    renderEventos() {
        console.log('Rendering eventos...');
        
        const container = document.getElementById('eventosContainer');
        if (!container) {
            console.error('eventosContainer not found');
            return;
        }

        if (this.eventos.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                    <h4 class="mt-3">No hay eventos disponibles</h4>
                    <p class="text-muted">No se encontraron eventos en este momento.</p>
                </div>
            `;
            return;
        }

        // Simple event cards
        const eventosHTML = this.eventos.map(evento => this.createSimpleEventCard(evento)).join('');
        container.innerHTML = eventosHTML;
        
        console.log('Eventos rendered successfully');
    }

    createSimpleEventCard(evento) {
        const fecha = new Date(evento.evento_fecha || evento.fecha_inicio);
        const fechaFormateada = fecha.toLocaleDateString('es-ES');
        const horaFormateada = fecha.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const imagenUrl = evento.imagen_destacada 
            ? `/calendario-cultural/${evento.imagen_destacada}` 
            : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkV2ZW50bzwvdGV4dD48L3N2Zz4=';

        return `
            <div class="strip_all_tour_list mb-4">
                <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <div class="img_list">
                            <img src="${imagenUrl}" alt="${evento.titulo}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="tour_list_desc">
                            <h3><strong>${evento.titulo}</strong></h3>
                            <p>${this.truncateText(evento.resumen || evento.descripcion || 'Descripción del evento cultural', 120)}</p>
                            <ul class="add_info">
                                <li><i class="bi bi-calendar"></i> ${fechaFormateada}</li>
                                <li><i class="bi bi-clock"></i> ${horaFormateada}</li>
                                ${evento.centro_cultural_nombre ? `<li><i class="bi bi-building"></i> ${evento.centro_cultural_nombre}</li>` : ''}
                                ${evento.categoria_nombre ? `<li><i class="bi bi-tag"></i> ${evento.categoria_nombre}</li>` : ''}
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <div class="price_list">
                            <div>
                                ${evento.precio ? `<sup>$</sup>${evento.precio}` : '<span style="color: #28a745; font-weight: 600;">GRATIS</span>'}
                                <p><a href="#" class="btn btn-primary btn-sm">Ver Detalles</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    truncateText(text, maxLength) {
        if (!text || text.length <= maxLength) return text || '';
        return text.substring(0, maxLength) + '...';
    }

    showError() {
        const container = document.getElementById('eventosContainer');
        if (container) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                    <h4 class="mt-3">Error al cargar eventos</h4>
                    <p class="text-muted">Hubo un problema al conectar con el servidor.</p>
                    <button class="btn btn-primary" onclick="location.reload()">Recargar página</button>
                </div>
            `;
        }
    }
}

// Initialize immediately when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM ready, initializing app...');
        window.app = new CalendarioAppSimple();
    });
} else {
    console.log('DOM already ready, initializing app immediately...');
    window.app = new CalendarioAppSimple();
}

console.log('App Simple script loaded');