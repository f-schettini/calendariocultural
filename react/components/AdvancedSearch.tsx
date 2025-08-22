import { useState, useEffect } from 'react';
import { Pais, CategoriaEvento, getPaises, getCategorias } from '../lib/api';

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

interface AdvancedSearchProps {
  onSearch: (filters: SearchFilters) => void;
  initialFilters?: Partial<SearchFilters>;
  isExpanded?: boolean;
}

export default function AdvancedSearch({ 
  onSearch, 
  initialFilters = {},
  isExpanded = false 
}: AdvancedSearchProps) {
  const [isOpen, setIsOpen] = useState(isExpanded);
  const [paises, setPaises] = useState<Pais[]>([]);
  const [categorias, setCategorias] = useState<CategoriaEvento[]>([]);
  
  const [filters, setFilters] = useState<SearchFilters>({
    searchTerm: '',
    country: null,
    category: null,
    dateFrom: '',
    dateTo: '',
    priceMin: null,
    priceMax: null,
    isFree: false,
    isHighlighted: false,
    ...initialFilters
  });

  useEffect(() => {
    const fetchData = async () => {
      try {
        const [paisesData, categoriasData] = await Promise.all([
          getPaises(),
          getCategorias()
        ]);
        setPaises(paisesData);
        setCategorias(categoriasData);
      } catch (error) {
        console.error('Error fetching search data:', error);
      }
    };

    fetchData();
  }, []);

  const handleFilterChange = (key: keyof SearchFilters, value: any) => {
    const newFilters = { ...filters, [key]: value };
    setFilters(newFilters);
  };

  const handleSearch = () => {
    onSearch(filters);
  };

  const handleReset = () => {
    const resetFilters: SearchFilters = {
      searchTerm: '',
      country: null,
      category: null,
      dateFrom: '',
      dateTo: '',
      priceMin: null,
      priceMax: null,
      isFree: false,
      isHighlighted: false
    };
    setFilters(resetFilters);
    onSearch(resetFilters);
  };

  const hasActiveFilters = Object.values(filters).some(value => 
    value !== null && value !== '' && value !== false
  );

  return (
    <div className="bg-white rounded-lg shadow-sm border border-gray-200">
      {/* Header */}
      <div className="p-4 border-b border-gray-200">
        <div className="flex items-center justify-between">
          <div className="flex items-center">
            <svg className="w-5 h-5 text-cultural-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path fillRule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clipRule="evenodd" />
            </svg>
            <h3 className="font-semibold text-gray-900">Búsqueda Avanzada</h3>
            {hasActiveFilters && (
              <span className="ml-2 bg-cultural-100 text-cultural-800 px-2 py-1 rounded-full text-xs">
                Filtros activos
              </span>
            )}
          </div>
          <button
            onClick={() => setIsOpen(!isOpen)}
            className="text-gray-500 hover:text-gray-700"
          >
            <svg 
              className={`w-5 h-5 transform transition-transform ${isOpen ? 'rotate-180' : ''}`} 
              fill="currentColor" 
              viewBox="0 0 20 20"
            >
              <path fillRule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clipRule="evenodd" />
            </svg>
          </button>
        </div>
      </div>

      {/* Búsqueda rápida (siempre visible) */}
      <div className="p-4">
        <div className="flex gap-2">
          <input
            type="text"
            placeholder="Buscar eventos por título, descripción o ubicación..."
            value={filters.searchTerm}
            onChange={(e) => handleFilterChange('searchTerm', e.target.value)}
            className="flex-1 p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
            onKeyPress={(e) => e.key === 'Enter' && handleSearch()}
          />
          <button
            onClick={handleSearch}
            className="bg-cultural-600 text-white px-6 py-3 rounded-md hover:bg-cultural-700 transition-colors font-medium"
          >
            Buscar
          </button>
        </div>
      </div>

      {/* Filtros avanzados (colapsables) */}
      {isOpen && (
        <div className="p-4 pt-0 border-t border-gray-100">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            
            {/* País */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                País
              </label>
              <select
                value={filters.country || ''}
                onChange={(e) => handleFilterChange('country', e.target.value ? parseInt(e.target.value) : null)}
                className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              >
                <option value="">Todos los países</option>
                {paises.map((pais) => (
                  <option key={pais.id} value={pais.id}>
                    {pais.nombre}
                  </option>
                ))}
              </select>
            </div>

            {/* Categoría */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Categoría
              </label>
              <select
                value={filters.category || ''}
                onChange={(e) => handleFilterChange('category', e.target.value ? parseInt(e.target.value) : null)}
                className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              >
                <option value="">Todas las categorías</option>
                {categorias.map((categoria) => (
                  <option key={categoria.id} value={categoria.id}>
                    {categoria.nombre}
                  </option>
                ))}
              </select>
            </div>

            {/* Fecha desde */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Fecha desde
              </label>
              <input
                type="date"
                value={filters.dateFrom}
                onChange={(e) => handleFilterChange('dateFrom', e.target.value)}
                className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              />
            </div>

            {/* Fecha hasta */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Fecha hasta
              </label>
              <input
                type="date"
                value={filters.dateTo}
                onChange={(e) => handleFilterChange('dateTo', e.target.value)}
                className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              />
            </div>

            {/* Precio mínimo */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Precio mínimo
              </label>
              <input
                type="number"
                placeholder="0"
                value={filters.priceMin || ''}
                onChange={(e) => handleFilterChange('priceMin', e.target.value ? parseFloat(e.target.value) : null)}
                className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              />
            </div>

            {/* Precio máximo */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Precio máximo
              </label>
              <input
                type="number"
                placeholder="1000"
                value={filters.priceMax || ''}
                onChange={(e) => handleFilterChange('priceMax', e.target.value ? parseFloat(e.target.value) : null)}
                className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
              />
            </div>
          </div>

          {/* Checkboxes */}
          <div className="flex flex-wrap gap-4 mb-4">
            <label className="flex items-center">
              <input
                type="checkbox"
                checked={filters.isFree}
                onChange={(e) => handleFilterChange('isFree', e.target.checked)}
                className="rounded border-gray-300 text-cultural-600 focus:ring-cultural-500"
              />
              <span className="ml-2 text-sm text-gray-700">Solo eventos gratuitos</span>
            </label>

            <label className="flex items-center">
              <input
                type="checkbox"
                checked={filters.isHighlighted}
                onChange={(e) => handleFilterChange('isHighlighted', e.target.checked)}
                className="rounded border-gray-300 text-cultural-600 focus:ring-cultural-500"
              />
              <span className="ml-2 text-sm text-gray-700">Solo eventos destacados</span>
            </label>
          </div>

          {/* Botones de acción */}
          <div className="flex gap-2">
            <button
              onClick={handleSearch}
              className="bg-cultural-600 text-white px-6 py-2 rounded-md hover:bg-cultural-700 transition-colors font-medium"
            >
              Aplicar Filtros
            </button>
            
            {hasActiveFilters && (
              <button
                onClick={handleReset}
                className="border border-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-50 transition-colors font-medium"
              >
                Limpiar Filtros
              </button>
            )}
          </div>
        </div>
      )}
    </div>
  );
}