import { useEffect, useRef, useState } from 'react';
import { Evento } from '../lib/api';

interface EventCalendarProps {
  eventos: Evento[];
  onEventClick?: (evento: Evento) => void;
  onDateSelect?: (date: Date) => void;
  initialView?: 'dayGridMonth' | 'timeGridWeek' | 'timeGridDay';
  height?: string;
}

export default function EventCalendar({ 
  eventos, 
  onEventClick, 
  onDateSelect,
  initialView = 'dayGridMonth',
  height = '600px'
}: EventCalendarProps) {
  const calendarRef = useRef<HTMLDivElement>(null);
  const calendarInstanceRef = useRef<any>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    const loadCalendar = async () => {
      if (typeof window === 'undefined') return;
      
      try {
        // Cargar FullCalendar dinámicamente
        const { Calendar } = await import('@fullcalendar/core');
        const dayGridPlugin = (await import('@fullcalendar/daygrid')).default;
        const timeGridPlugin = (await import('@fullcalendar/timegrid')).default;
        const interactionPlugin = (await import('@fullcalendar/interaction')).default;

        if (calendarRef.current && !calendarInstanceRef.current) {
          // Convertir eventos al formato de FullCalendar
          const calendarEvents = eventos.map(evento => ({
            id: evento.id.toString(),
            title: evento.titulo,
            start: evento.fecha_inicio,
            end: evento.fecha_fin || evento.fecha_inicio,
            backgroundColor: evento.categoria_color || '#3b82f6',
            borderColor: evento.categoria_color || '#3b82f6',
            textColor: '#ffffff',
            extendedProps: {
              evento: evento,
              precio: evento.precio,
              ciudad: evento.ciudad_nombre,
              destacado: evento.destacado
            }
          }));

          // Inicializar calendario
          calendarInstanceRef.current = new Calendar(calendarRef.current, {
            plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
            initialView: initialView,
            headerToolbar: {
              left: 'prev,next today',
              center: 'title',
              right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            locale: 'es',
            events: calendarEvents,
            selectable: true,
            selectMirror: true,
            dayMaxEvents: true,
            weekends: true,
            height: height,
            
            // Configuración de idioma
            buttonText: {
              today: 'Hoy',
              month: 'Mes',
              week: 'Semana',
              day: 'Día'
            },
            
            // Eventos del calendario
            eventClick: (info) => {
              const evento = info.event.extendedProps.evento;
              if (onEventClick && evento) {
                onEventClick(evento);
              }
            },
            
            select: (info) => {
              if (onDateSelect) {
                onDateSelect(info.start);
              }
            },
            
            // Personalizar la visualización de eventos
            eventContent: (arg) => {
              const evento = arg.event.extendedProps.evento;
              const isSmallView = arg.view.type === 'dayGridMonth';
              
              return {
                html: `
                  <div class="fc-event-content p-1">
                    <div class="fc-event-title font-medium text-xs ${isSmallView ? 'truncate' : ''}">
                      ${evento.destacado ? '⭐ ' : ''}${arg.event.title}
                    </div>
                    ${!isSmallView ? `
                      <div class="fc-event-details text-xs opacity-90 mt-1">
                        <div>${evento.ciudad}</div>
                        <div>${evento.precio === 0 ? 'Gratis' : '$' + evento.precio}</div>
                      </div>
                    ` : ''}
                  </div>
                `
              };
            },
            
            // Tooltip personalizado
            eventMouseEnter: (info) => {
              const evento = info.event.extendedProps.evento;
              const tooltip = document.createElement('div');
              tooltip.className = 'calendar-tooltip';
              tooltip.innerHTML = `
                <div class="bg-gray-900 text-white p-3 rounded-lg shadow-lg max-w-sm z-50">
                  <h3 class="font-semibold mb-2">${evento.titulo}</h3>
                  <p class="text-sm mb-1">📍 ${evento.ciudad_nombre}</p>
                  <p class="text-sm mb-1">🕒 ${new Date(evento.fecha_inicio).toLocaleString('es-ES')}</p>
                  <p class="text-sm mb-1">💰 ${evento.precio === 0 ? 'Gratis' : '$' + evento.precio}</p>
                  ${evento.resumen ? `<p class="text-xs text-gray-300 mt-2">${evento.resumen.substring(0, 100)}...</p>` : ''}
                </div>
              `;
              
              document.body.appendChild(tooltip);
              
              const rect = info.el.getBoundingClientRect();
              tooltip.style.position = 'fixed';
              tooltip.style.left = rect.left + 'px';
              tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
              tooltip.style.zIndex = '1000';
            },
            
            eventMouseLeave: () => {
              const tooltips = document.querySelectorAll('.calendar-tooltip');
              tooltips.forEach(tooltip => tooltip.remove());
            }
          });

          calendarInstanceRef.current.render();
          setIsLoading(false);
        }
      } catch (error) {
        console.error('Error loading calendar:', error);
        setIsLoading(false);
      }
    };

    loadCalendar();

    return () => {
      if (calendarInstanceRef.current) {
        calendarInstanceRef.current.destroy();
        calendarInstanceRef.current = null;
      }
      // Limpiar tooltips
      const tooltips = document.querySelectorAll('.calendar-tooltip');
      tooltips.forEach(tooltip => tooltip.remove());
    };
  }, []);

  // Actualizar eventos cuando cambien
  useEffect(() => {
    if (calendarInstanceRef.current) {
      const calendarEvents = eventos.map(evento => ({
        id: evento.id.toString(),
        title: evento.titulo,
        start: evento.fecha_inicio,
        end: evento.fecha_fin || evento.fecha_inicio,
        backgroundColor: evento.categoria_color || '#3b82f6',
        borderColor: evento.categoria_color || '#3b82f6',
        textColor: '#ffffff',
        extendedProps: {
          evento: evento,
          precio: evento.precio,
          ciudad: evento.ciudad_nombre,
          destacado: evento.destacado
        }
      }));

      // Remover eventos existentes y agregar nuevos
      calendarInstanceRef.current.removeAllEvents();
      calendarInstanceRef.current.addEventSource(calendarEvents);
    }
  }, [eventos]);

  if (isLoading) {
    return (
      <div 
        className="flex items-center justify-center bg-gray-100 rounded-lg"
        style={{ height }}
      >
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-cultural-600 mx-auto mb-4"></div>
          <p className="text-gray-600">Cargando calendario...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="bg-white rounded-lg shadow-sm overflow-hidden">
      {/* Header con información */}
      <div className="p-4 bg-gray-50 border-b border-gray-200">
        <div className="flex items-center justify-between">
          <div>
            <h3 className="font-semibold text-gray-900">Calendario de Eventos</h3>
            <p className="text-sm text-gray-600">
              {eventos.length} eventos programados
            </p>
          </div>
          
          {/* Leyenda */}
          <div className="flex items-center gap-4 text-xs">
            <div className="flex items-center">
              <div className="w-3 h-3 bg-cultural-600 rounded mr-1"></div>
              <span>Eventos</span>
            </div>
            <div className="flex items-center">
              <span className="mr-1">⭐</span>
              <span>Destacados</span>
            </div>
          </div>
        </div>
      </div>

      {/* Calendario */}
      <div ref={calendarRef} className="p-4" />
      
      {eventos.length === 0 && !isLoading && (
        <div className="absolute inset-0 flex items-center justify-center bg-gray-50 bg-opacity-90">
          <div className="text-center text-gray-500">
            <svg className="w-12 h-12 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
              <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
            </svg>
            <p>No hay eventos para mostrar</p>
          </div>
        </div>
      )}
    </div>
  );
}