import { useEffect, useRef } from 'react';
import { Evento } from '../lib/api';

interface EventMapProps {
  eventos: Evento[];
  selectedEvent?: Evento | null;
  onEventSelect?: (evento: Evento) => void;
  height?: string;
}

export default function EventMap({ 
  eventos, 
  selectedEvent, 
  onEventSelect, 
  height = '400px' 
}: EventMapProps) {
  const mapRef = useRef<HTMLDivElement>(null);
  const mapInstanceRef = useRef<any>(null);
  const markersRef = useRef<any[]>([]);

  useEffect(() => {
    // Cargar Leaflet dinámicamente
    const loadMap = async () => {
      if (typeof window === 'undefined') return;
      
      const L = (await import('leaflet')).default;
      
      // Fix para los iconos de Leaflet en Next.js
      delete (L.Icon.Default.prototype as any)._getIconUrl;
      L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
        iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
      });

      if (mapRef.current && !mapInstanceRef.current) {
        // Inicializar mapa
        mapInstanceRef.current = L.map(mapRef.current).setView([0, 0], 2);
        
        // Agregar tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '© OpenStreetMap contributors'
        }).addTo(mapInstanceRef.current);
      }

      // Limpiar marcadores existentes
      markersRef.current.forEach(marker => {
        mapInstanceRef.current.removeLayer(marker);
      });
      markersRef.current = [];

      // Agregar marcadores para eventos con coordenadas
      const eventosConCoordenadas = eventos.filter(evento => 
        evento.centro_cultural_nombre // Asumimos que tienen coordenadas si tienen centro cultural
      );

      if (eventosConCoordenadas.length > 0) {
        const group = L.featureGroup();

        eventosConCoordenadas.forEach((evento, index) => {
          // Coordenadas simuladas basadas en la ciudad (en producción vendrían de la API)
          const lat = -34.6037 + (Math.random() - 0.5) * 0.1; // Buenos Aires como base
          const lng = -58.3816 + (Math.random() - 0.5) * 0.1;

          const marker = L.marker([lat, lng])
            .bindPopup(`
              <div class="p-2 min-w-[200px]">
                <h3 class="font-semibold text-sm mb-1">${evento.titulo}</h3>
                <p class="text-xs text-gray-600 mb-2">${evento.ciudad_nombre}</p>
                <p class="text-xs mb-2">${new Date(evento.fecha_inicio).toLocaleDateString('es-ES')}</p>
                <button 
                  onclick="window.selectMapEvent(${evento.id})"
                  class="bg-cultural-600 text-white px-2 py-1 rounded text-xs hover:bg-cultural-700"
                >
                  Ver detalles
                </button>
              </div>
            `)
            .addTo(mapInstanceRef.current);

          group.addLayer(marker);
          markersRef.current.push(marker);

          // Evento click en marcador
          marker.on('click', () => {
            if (onEventSelect) {
              onEventSelect(evento);
            }
          });
        });

        // Ajustar vista para mostrar todos los marcadores
        if (group.getLayers().length > 0) {
          mapInstanceRef.current.fitBounds(group.getBounds(), { padding: [20, 20] });
        }
      }
    };

    loadMap();

    // Función global para seleccionar evento desde popup
    (window as any).selectMapEvent = (eventoId: number) => {
      const evento = eventos.find(e => e.id === eventoId);
      if (evento && onEventSelect) {
        onEventSelect(evento);
      }
    };

    return () => {
      if (mapInstanceRef.current) {
        mapInstanceRef.current.remove();
        mapInstanceRef.current = null;
      }
    };
  }, [eventos, onEventSelect]);

  // Resaltar evento seleccionado
  useEffect(() => {
    if (selectedEvent && mapInstanceRef.current) {
      // Aquí podrías resaltar el marcador del evento seleccionado
      // Por simplicidad, centramos el mapa en una ubicación simulada
      const lat = -34.6037 + (Math.random() - 0.5) * 0.1;
      const lng = -58.3816 + (Math.random() - 0.5) * 0.1;
      mapInstanceRef.current.setView([lat, lng], 15);
    }
  }, [selectedEvent]);

  return (
    <div className="relative">
      <div 
        ref={mapRef} 
        style={{ height, width: '100%' }}
        className="rounded-lg overflow-hidden shadow-sm"
      />
      
      {eventos.length === 0 && (
        <div className="absolute inset-0 flex items-center justify-center bg-gray-100 rounded-lg">
          <div className="text-center text-gray-500">
            <svg className="w-12 h-12 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
              <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
            </svg>
            <p>No hay eventos para mostrar en el mapa</p>
          </div>
        </div>
      )}
    </div>
  );
}