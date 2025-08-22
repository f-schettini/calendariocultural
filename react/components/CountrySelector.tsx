import { useState, useEffect } from 'react';
import { Pais, getPaises } from '../lib/api';

interface CountrySelectorProps {
  selectedCountry: number | null;
  onCountryChange: (countryId: number | null) => void;
}

export default function CountrySelector({ selectedCountry, onCountryChange }: CountrySelectorProps) {
  const [paises, setPaises] = useState<Pais[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchPaises = async () => {
      try {
        const data = await getPaises();
        setPaises(data);
      } catch (error) {
        console.error('Error fetching countries:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchPaises();
  }, []);

  if (loading) {
    return (
      <div className="sidebar-filter">
        <div className="animate-pulse">
          <div className="h-4 bg-gray-200 rounded w-3/4 mb-3"></div>
          <div className="h-10 bg-gray-200 rounded"></div>
        </div>
      </div>
    );
  }

  return (
    <div className="sidebar-filter">
      <h3 className="font-semibold text-gray-900 mb-3">Filtrar por País</h3>
      
      <select
        value={selectedCountry || ''}
        onChange={(e) => onCountryChange(e.target.value ? parseInt(e.target.value) : null)}
        className="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-cultural-500 focus:border-cultural-500"
      >
        <option value="">Todos los países</option>
        {paises.map((pais) => (
          <option key={pais.id} value={pais.id}>
            {pais.nombre}
          </option>
        ))}
      </select>
      
      {selectedCountry && (
        <button
          onClick={() => onCountryChange(null)}
          className="mt-2 text-sm text-cultural-600 hover:text-cultural-700"
        >
          Limpiar filtro
        </button>
      )}
    </div>
  );
}