import { useState, useEffect } from 'react';
import Layout from '../components/Layout';
import BannerAd from '../components/BannerAd';
import EventCard from '../components/EventCard';
import CountrySelector from '../components/CountrySelector';
import { Evento, getEventosDestacados, getEventosPorPais } from '../lib/api';

export default function Home() {
  const [eventosDestacados, setEventosDestacados] = useState<Evento[]>([]);
  const [eventosPorPais, setEventosPorPais] = useState<Evento[]>([]);
  const [selectedCountry, setSelectedCountry] = useState<number | null>(null);
  const [loading, setLoading] = useState(true);
  const [loadingSidebar, setLoadingSidebar] = useState(false);

  // Cargar eventos destacados al inicio
  useEffect(() => {
    const fetchEventosDestacados = async () => {
      try {
        const data = await getEventosDestacados();
        setEventosDestacados(data.slice(0, 6)); // Mostrar solo 6 destacados
      } catch (error) {
        console.error('Error fetching featured events:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchEventosDestacados();
  }, []);

  // Cargar eventos por país cuando se selecciona
  useEffect(() => {
    if (selectedCountry) {
      const fetchEventosPorPais = async () => {
        setLoadingSidebar(true);
        try {
          const data = await getEventosPorPais(selectedCountry);
          // Ordenar por proximidad en fecha (más cercanos primero)
          const sortedData = data.sort((a, b) => 
            new Date(a.fecha_inicio).getTime() - new Date(b.fecha_inicio).getTime()
          );
          setEventosPorPais(sortedData.slice(0, 10)); // Mostrar solo 10
        } catch (error) {
          console.error('Error fetching events by country:', error);
        } finally {
          setLoadingSidebar(false);
        }
      };

      fetchEventosPorPais();
    } else {
      setEventosPorPais([]);
    }
  }, [selectedCountry]);

  return (
    <Layout 
      title="Calendario Cultural - Eventos Culturales"
      description="Descubre los mejores eventos culturales cerca de ti. Conciertos, teatro, exposiciones y más."
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        {/* Banner publicitario superior */}
        <BannerAd position="top" className="mb-8" />

        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          
          {/* Contenido principal */}
          <div className="lg:col-span-3">
            
            {/* Hero Section */}
            <div className="bg-gradient-to-r from-cultural-600 to-primary-600 rounded-lg p-8 text-white mb-8">
              <h1 className="text-4xl font-bold mb-4">
                Descubre la Cultura a tu Alrededor
              </h1>
              <p className="text-xl opacity-90">
                Encuentra eventos culturales únicos en tu ciudad y alrededor del mundo
              </p>
            </div>

            {/* Eventos Destacados */}
            <section className="mb-12">
              <div className="flex justify-between items-center mb-6">
                <h2 className="text-3xl font-bold text-gray-900">
                  Eventos Destacados
                </h2>
                <a 
                  href="/eventos" 
                  className="text-cultural-600 hover:text-cultural-700 font-medium"
                >
                  Ver todos →
                </a>
              </div>

              {loading ? (
                <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                  {[...Array(6)].map((_, i) => (
                    <div key={i} className="animate-pulse">
                      <div className="bg-gray-200 h-48 rounded-t-lg"></div>
                      <div className="bg-white p-4 rounded-b-lg">
                        <div className="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                        <div className="h-3 bg-gray-200 rounded w-1/2"></div>
                      </div>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                  {eventosDestacados.map((evento) => (
                    <EventCard 
                      key={evento.id} 
                      evento={evento} 
                      showCountry={true}
                    />
                  ))}
                </div>
              )}
            </section>

            {/* Banner publicitario en contenido */}
            <BannerAd position="content" className="mb-8" />

            {/* Sección adicional si no hay eventos destacados */}
            {!loading && eventosDestacados.length === 0 && (
              <div className="text-center py-12">
                <div className="text-gray-400 mb-4">
                  <svg className="w-16 h-16 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                  </svg>
                </div>
                <h3 className="text-lg font-medium text-gray-900 mb-2">
                  No hay eventos destacados disponibles
                </h3>
                <p className="text-gray-500">
                  Vuelve pronto para descubrir nuevos eventos culturales
                </p>
              </div>
            )}
          </div>

          {/* Sidebar derecho */}
          <div className="lg:col-span-1">
            
            {/* Selector de país */}
            <CountrySelector 
              selectedCountry={selectedCountry}
              onCountryChange={setSelectedCountry}
            />

            {/* Banner publicitario sidebar */}
            <BannerAd position="sidebar" className="mb-6" />

            {/* Eventos por país */}
            {selectedCountry && (
              <div className="sidebar-filter">
                <h3 className="font-semibold text-gray-900 mb-4">
                  Próximos Eventos
                </h3>
                
                {loadingSidebar ? (
                  <div className="space-y-4">
                    {[...Array(5)].map((_, i) => (
                      <div key={i} className="animate-pulse">
                        <div className="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                        <div className="h-3 bg-gray-200 rounded w-1/2 mb-2"></div>
                        <div className="h-3 bg-gray-200 rounded w-2/3"></div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <div className="space-y-4">
                    {eventosPorPais.map((evento) => (
                      <div key={evento.id} className="border-b border-gray-100 pb-3 last:border-b-0">
                        <a 
                          href={`/eventos/${evento.id}`}
                          className="block hover:text-cultural-600"
                        >
                          <h4 className="font-medium text-sm line-clamp-2 mb-1">
                            {evento.titulo}
                          </h4>
                          <p className="text-xs text-gray-500 mb-1">
                            {new Date(evento.fecha_inicio).toLocaleDateString('es-ES', {
                              day: 'numeric',
                              month: 'short',
                              hour: '2-digit',
                              minute: '2-digit'
                            })}
                          </p>
                          <p className="text-xs text-gray-400">
                            {evento.ciudad_nombre}
                          </p>
                        </a>
                      </div>
                    ))}
                    
                    {eventosPorPais.length === 0 && !loadingSidebar && (
                      <p className="text-sm text-gray-500 text-center py-4">
                        No hay eventos próximos en este país
                      </p>
                    )}
                  </div>
                )}
              </div>
            )}

            {/* Información adicional */}
            <div className="sidebar-filter">
              <h3 className="font-semibold text-gray-900 mb-3">
                ¿Organizas eventos?
              </h3>
              <p className="text-sm text-gray-600 mb-3">
                Publica tus eventos culturales y llega a más audiencia
              </p>
              <button className="w-full bg-cultural-600 text-white py-2 px-4 rounded-md hover:bg-cultural-700 transition-colors">
                Publicar Evento
              </button>
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
}