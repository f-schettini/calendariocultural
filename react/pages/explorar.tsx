import { useState, useEffect } from 'react';
import Layout from '../components/Layout';
import BannerAd from '../components/BannerAd';
import EventCard from '../components/EventCard';
import EventMap from '../components/EventMap';
import AdvancedSearch from '../components/AdvancedSearch';
import EventCalendar from '../components/EventCalendar';
import { Evento, getEventosPorPais } from '../lib/api';

type ViewMode = 'grid' | 'calendar' | 'map';

interface SearchFilters {
  searchTerm: string;
  country: number | null;
  category: number | null;
  dateFrom: string;
  dateTo: string;
  priceMin: number | null;
  priceMax: number | null;
  isFree: boolean;
  isHighlighted: boolean;
}

export default function ExplorarPage() {
  const [eventos, setEventos] = useState<Evento[]>([]);
  const [filteredEventos, setFilteredEventos] = useState<Evento[]>([]);
  const [loading, setLoading] = useState(true);
  const [viewMode, setViewMode] = useState<ViewMode>('grid');
  const [selectedEvent, setSelectedEvent] = useState<Evento | null>(null);

  useEffect(() => {
    const fetchEventos = async () => {
      try {
        const data = await getEventosPorPais(0); // Todos los países
        setEventos(data);
        setFilteredEventos(data);
      } catch (error) {
        console.error('Error fetching events:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchEventos();
  }, []);

  const handleSearch = (filters: SearchFilters) => {
    let filtered = [...eventos];

    // Aplicar filtros
    if (filters.searchTerm) {
      const searchLower = filters.searchTerm.toLowerCase();
      filtered = filtered.filter(evento =>
        evento.titulo.toLowerCase().includes(searchLower) ||
        evento.descripcion?.toLowerCase().includes(searchLower) ||
        evento.ciudad_nombre.toLowerCase().includes(searchLower) ||
        evento.organizador_nombre?.toLowerCase().includes(searchLower)
      );
    }

    if (filters.country) {
      filtered = filtered.filter(evento => evento.pais_nombre === 
        eventos.find(e => e.id === filters.country)?.pais_nombre
      );
    }

    if (filters.category) {
      filtered = filtered.filter(evento => evento.categoria_nombre === 
        eventos.find(e => e.id === filters.category)?.categoria_nombre
      );
    }

    if (filters.dateFrom) {
      filtered = filtered.filter(evento => 
        new Date(evento.fecha_inicio) >= new Date(filters.dateFrom)
      );
    }

    if (filters.dateTo) {
      filtered = filtered.filter(evento => 
        new Date(evento.fecha_inicio) <= new Date(filters.dateTo)
      );
    }

    if (filters.priceMin !== null) {
      filtered = filtered.filter(evento => evento.precio >= filters.priceMin!);
    }

    if (filters.priceMax !== null) {
      filtered = filtered.filter(evento => evento.precio <= filters.priceMax!);
    }

    if (filters.isFree) {
      filtered = filtered.filter(evento => evento.precio === 0);
    }

    if (filters.isHighlighted) {
      filtered = filtered.filter(evento => evento.destacado);
    }

    setFilteredEventos(filtered);
  };

  const handleEventSelect = (evento: Evento) => {
    setSelectedEvent(evento);
    // Scroll al evento seleccionado si está en vista grid
    if (viewMode === 'grid') {
      const eventElement = document.getElementById(`event-${evento.id}`);
      if (eventElement) {
        eventElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }
  };

  const ViewModeButton = ({ mode, icon, label }: { mode: ViewMode; icon: string; label: string }) => (
    <button
      onClick={() => setViewMode(mode)}
      className={`flex items-center px-4 py-2 rounded-md font-medium transition-colors ${
        viewMode === mode
          ? 'bg-cultural-600 text-white'
          : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
      }`}
    >
      <span className="mr-2">{icon}</span>
      {label}
    </button>
  );

  return (
    <Layout 
      title="Explorar Eventos - Calendario Cultural"
      description="Explora eventos culturales con nuestras herramientas avanzadas: búsqueda, mapa interactivo y calendario."
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        {/* Banner publicitario superior */}
        <BannerAd position="top" className="mb-8" />

        {/* Header */}
        <div className="mb-8">
          <h1 className="text-4xl font-bold text-gray-900 mb-4">
            Explorar Eventos Culturales
          </h1>
          <p className="text-xl text-gray-600">
            Descubre eventos usando nuestras herramientas de búsqueda, mapa y calendario
          </p>
        </div>

        {/* Búsqueda avanzada */}
        <div className="mb-8">
          <AdvancedSearch onSearch={handleSearch} isExpanded={false} />
        </div>

        {/* Controles de vista */}
        <div className="flex items-center justify-between mb-6">
          <div className="flex items-center gap-2">
            <ViewModeButton mode="grid" icon="⊞" label="Cuadrícula" />
            <ViewModeButton mode="calendar" icon="📅" label="Calendario" />
            <ViewModeButton mode="map" icon="🗺️" label="Mapa" />
          </div>
          
          <div className="text-sm text-gray-600">
            {loading ? 'Cargando...' : `${filteredEventos.length} eventos encontrados`}
          </div>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          
          {/* Contenido principal */}
          <div className="lg:col-span-3">
            
            {/* Vista Grid */}
            {viewMode === 'grid' && (
              <>
                {loading ? (
                  <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    {[...Array(9)].map((_, i) => (
                      <div key={i} className="animate-pulse">
                        <div className="bg-gray-200 h-48 rounded-t-lg"></div>
                        <div className="bg-white p-4 rounded-b-lg">
                          <div className="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                          <div className="h-3 bg-gray-200 rounded w-1/2"></div>
                        </div>
                      </div>
                    ))}
                  </div>
                ) : filteredEventos.length > 0 ? (
                  <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    {filteredEventos.map((evento) => (
                      <div 
                        key={evento.id} 
                        id={`event-${evento.id}`}
                        className={`transition-all duration-300 ${
                          selectedEvent?.id === evento.id ? 'ring-2 ring-cultural-500 ring-offset-2' : ''
                        }`}
                      >
                        <EventCard evento={evento} showCountry={true} />
                      </div>
                    ))}
                  </div>
                ) : (
                  <div className="text-center py-12">
                    <div className="text-gray-400 mb-4">
                      <svg className="w-16 h-16 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clipRule="evenodd" />
                      </svg>
                    </div>
                    <h3 className="text-lg font-medium text-gray-900 mb-2">
                      No se encontraron eventos
                    </h3>
                    <p className="text-gray-500">
                      Intenta ajustar tus filtros de búsqueda
                    </p>
                  </div>
                )}
              </>
            )}

            {/* Vista Calendario */}
            {viewMode === 'calendar' && (
              <EventCalendar 
                eventos={filteredEventos}
                onEventClick={handleEventSelect}
                height="700px"
              />
            )}

            {/* Vista Mapa */}
            {viewMode === 'map' && (
              <div className="space-y-6">
                <EventMap 
                  eventos={filteredEventos}
                  selectedEvent={selectedEvent}
                  onEventSelect={handleEventSelect}
                  height="500px"
                />
                
                {/* Lista de eventos debajo del mapa */}
                {filteredEventos.length > 0 && (
                  <div>
                    <h3 className="text-lg font-semibold text-gray-900 mb-4">
                      Eventos en el mapa
                    </h3>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      {filteredEventos.slice(0, 6).map((evento) => (
                        <div 
                          key={evento.id}
                          className={`cursor-pointer transition-all duration-300 ${
                            selectedEvent?.id === evento.id ? 'ring-2 ring-cultural-500 ring-offset-2' : ''
                          }`}
                          onClick={() => handleEventSelect(evento)}
                        >
                          <EventCard evento={evento} showCountry={true} />
                        </div>
                      ))}
                    </div>
                    
                    {filteredEventos.length > 6 && (
                      <div className="text-center mt-4">
                        <button 
                          onClick={() => setViewMode('grid')}
                          className="text-cultural-600 hover:text-cultural-700 font-medium"
                        >
                          Ver todos los {filteredEventos.length} eventos →
                        </button>
                      </div>
                    )}
                  </div>
                )}
              </div>
            )}

            {/* Banner publicitario en contenido */}
            <BannerAd position="content" className="mt-8" />
          </div>

          {/* Sidebar derecho */}
          <div className="lg:col-span-1">
            
            {/* Banner publicitario sidebar */}
            <BannerAd position="sidebar" className="mb-6" />

            {/* Evento seleccionado */}
            {selectedEvent && (
              <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
                <h3 className="font-semibold text-gray-900 mb-4">
                  Evento Seleccionado
                </h3>
                <div className="space-y-3">
                  <h4 className="font-medium text-cultural-600">
                    {selectedEvent.titulo}
                  </h4>
                  <p className="text-sm text-gray-600">
                    📍 {selectedEvent.ciudad_nombre}, {selectedEvent.pais_nombre}
                  </p>
                  <p className="text-sm text-gray-600">
                    📅 {new Date(selectedEvent.fecha_inicio).toLocaleDateString('es-ES')}
                  </p>
                  <p className="text-sm text-gray-600">
                    💰 {selectedEvent.precio === 0 ? 'Gratis' : `$${selectedEvent.precio}`}
                  </p>
                  <a 
                    href={`/eventos/${selectedEvent.id}`}
                    className="block w-full bg-cultural-600 text-white text-center py-2 px-4 rounded-md hover:bg-cultural-700 transition-colors text-sm font-medium"
                  >
                    Ver Detalles
                  </a>
                </div>
              </div>
            )}

            {/* Estadísticas rápidas */}
            <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
              <h3 className="font-semibold text-gray-900 mb-4">
                Estadísticas
              </h3>
              <div className="space-y-3 text-sm">
                <div className="flex justify-between">
                  <span className="text-gray-600">Total eventos:</span>
                  <span className="font-medium">{eventos.length}</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-600">Filtrados:</span>
                  <span className="font-medium">{filteredEventos.length}</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-600">Gratuitos:</span>
                  <span className="font-medium">
                    {filteredEventos.filter(e => e.precio === 0).length}
                  </span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-600">Destacados:</span>
                  <span className="font-medium">
                    {filteredEventos.filter(e => e.destacado).length}
                  </span>
                </div>
              </div>
            </div>

            {/* Tips de búsqueda */}
            <div className="bg-cultural-50 rounded-lg p-6">
              <h3 className="font-semibold text-cultural-900 mb-3">
                💡 Tips de Búsqueda
              </h3>
              <ul className="text-sm text-cultural-800 space-y-2">
                <li>• Usa el mapa para encontrar eventos cerca de ti</li>
                <li>• El calendario te muestra la distribución temporal</li>
                <li>• Filtra por precio para encontrar eventos gratuitos</li>
                <li>• Los eventos destacados suelen ser muy populares</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
}