import { useState, useEffect } from 'react';
import Layout from '../../components/Layout';
import BannerAd from '../../components/BannerAd';
import EventCard from '../../components/EventCard';
import { Evento, getEventos, getPaises, getCategorias, Pais, CategoriaEvento } from '../../lib/api';

export default function EventosPage() {
  const [eventos, setEventos] = useState<Evento[]>([]);
  const [filteredEventos, setFilteredEventos] = useState<Evento[]>([]);
  const [paises, setPaises] = useState<Pais[]>([]);
  const [categorias, setCategorias] = useState<CategoriaEvento[]>([]);
  const [loading, setLoading] = useState(true);
  
  // Filtros
  const [selectedCountry, setSelectedCountry] = useState<number | null>(null);
  const [selectedCategory, setSelectedCategory] = useState<number | null>(null);
  const [searchTerm, setSearchTerm] = useState('');
  const [sortBy, setSortBy] = useState<'fecha' | 'precio' | 'nombre'>('fecha');

  useEffect(() => {
    const fetchData = async () => {
      try {
        const params = selectedCountry ? { pais_id: selectedCountry } : {};
        const [eventosData, paisesData, categoriasData] = await Promise.all([
          getEventos(params),
          getPaises(),
          getCategorias()
        ]);
        
        setEventos(eventosData);
        setPaises(paisesData);
        setCategorias(categoriasData);
      } catch (error) {
        console.error('Error fetching data:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, [selectedCountry]);

  // Aplicar filtros
  useEffect(() => {
    let filtered = [...eventos];

    // Filtro por búsqueda
    if (searchTerm) {
      filtered = filtered.filter(evento =>
        evento.titulo.toLowerCase().includes(searchTerm.toLowerCase()) ||
        evento.descripcion?.toLowerCase().includes(searchTerm.toLowerCase()) ||
        evento.ciudad_nombre.toLowerCase().includes(searchTerm.toLowerCase())
      );
    }

    // Filtro por categoría
    if (selectedCategory) {
      filtered = filtered.filter(evento => evento.categoria_nombre === 
        categorias.find(c => c.id === selectedCategory)?.nombre
      );
    }

    // Ordenamiento
    filtered.sort((a, b) => {
      switch (sortBy) {
        case 'fecha':
          return new Date(a.fecha_inicio).getTime() - new Date(b.fecha_inicio).getTime();
        case 'precio':
          return a.precio - b.precio;
        case 'nombre':
          return a.titulo.localeCompare(b.titulo);
        default:
          return 0;
      }
    });

    setFilteredEventos(filtered);
  }, [eventos, searchTerm, selectedCategory, sortBy, categorias]);

  return (
    <Layout 
      title="Todos los Eventos - Calendario Cultural"
      description="Explora todos los eventos culturales disponibles. Filtra por país, categoría y encuentra el evento perfecto para ti."
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        {/* Banner publicitario superior */}
        <BannerAd position="top" className="mb-8" />

        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          
          {/* Sidebar de filtros */}
          <div className="lg:col-span-1">
            
            {/* Búsqueda */}
            <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
              <h3 className="font-semibold text-gray-900 mb-4">Buscar Eventos</h3>
              <input
                type="text"
                placeholder="Buscar por título, descripción o ciudad..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              />
            </div>

            {/* Filtro por país */}
            <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
              <h3 className="font-semibold text-gray-900 mb-4">Filtrar por País</h3>
              <select
                value={selectedCountry || ''}
                onChange={(e) => setSelectedCountry(e.target.value ? parseInt(e.target.value) : null)}
                className="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              >
                <option value="">Todos los países</option>
                {paises.map((pais) => (
                  <option key={pais.id} value={pais.id}>
                    {pais.nombre}
                  </option>
                ))}
              </select>
            </div>

            {/* Filtro por categoría */}
            <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
              <h3 className="font-semibold text-gray-900 mb-4">Filtrar por Categoría</h3>
              <select
                value={selectedCategory || ''}
                onChange={(e) => setSelectedCategory(e.target.value ? parseInt(e.target.value) : null)}
                className="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              >
                <option value="">Todas las categorías</option>
                {categorias.map((categoria) => (
                  <option key={categoria.id} value={categoria.id}>
                    {categoria.nombre}
                  </option>
                ))}
              </select>
            </div>

            {/* Ordenamiento */}
            <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
              <h3 className="font-semibold text-gray-900 mb-4">Ordenar por</h3>
              <select
                value={sortBy}
                onChange={(e) => setSortBy(e.target.value as 'fecha' | 'precio' | 'nombre')}
                className="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              >
                <option value="fecha">Fecha (más próximos)</option>
                <option value="precio">Precio (menor a mayor)</option>
                <option value="nombre">Nombre (A-Z)</option>
              </select>
            </div>

            {/* Banner publicitario sidebar */}
            <BannerAd position="sidebar" />
          </div>

          {/* Contenido principal */}
          <div className="lg:col-span-3">
            
            {/* Header con resultados */}
            <div className="flex justify-between items-center mb-6">
              <div>
                <h1 className="text-3xl font-bold text-gray-900">
                  Eventos Culturales
                </h1>
                <p className="text-gray-600 mt-2">
                  {loading ? 'Cargando...' : `${filteredEventos.length} eventos encontrados`}
                </p>
              </div>
              
              {/* Botón limpiar filtros */}
              {(selectedCountry || selectedCategory || searchTerm) && (
                <button
                  onClick={() => {
                    setSelectedCountry(null);
                    setSelectedCategory(null);
                    setSearchTerm('');
                  }}
                  className="text-cultural-600 hover:text-cultural-700 font-medium"
                >
                  Limpiar filtros
                </button>
              )}
            </div>

            {/* Grid de eventos */}
            {loading ? (
              <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                {[...Array(9)].map((_, i) => (
                  <div key={i} className="animate-pulse">
                    <div className="bg-gray-200 h-48 rounded-t-lg"></div>
                    <div className="bg-white p-4 rounded-b-lg">
                      <div className="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                      <div className="h-3 bg-gray-200 rounded w-1/2 mb-2"></div>
                      <div className="h-3 bg-gray-200 rounded w-2/3"></div>
                    </div>
                  </div>
                ))}
              </div>
            ) : filteredEventos.length > 0 ? (
              <>
                <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                  {filteredEventos.map((evento) => (
                    <EventCard 
                      key={evento.id} 
                      evento={evento} 
                      showCountry={!selectedCountry}
                    />
                  ))}
                </div>
                
                {/* Banner publicitario en contenido */}
                <BannerAd position="content" className="mb-8" />
              </>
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
                <p className="text-gray-500 mb-4">
                  Intenta ajustar tus filtros de búsqueda
                </p>
                <button
                  onClick={() => {
                    setSelectedCountry(null);
                    setSelectedCategory(null);
                    setSearchTerm('');
                  }}
                  className="bg-cultural-600 text-white px-6 py-2 rounded-md hover:bg-cultural-700 transition-colors"
                >
                  Ver todos los eventos
                </button>
              </div>
            )}
          </div>
        </div>
      </div>
    </Layout>
  );
}