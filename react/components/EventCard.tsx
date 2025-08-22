import { Evento } from '../lib/api';
import Link from 'next/link';

interface EventCardProps {
  evento: Evento;
  showCountry?: boolean;
}

export default function EventCard({ evento, showCountry = false }: EventCardProps) {
  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  };

  const formatPrice = (price: number) => {
    return price === 0 ? 'Gratis' : `$${price.toLocaleString()}`;
  };

  return (
    <Link href={`/eventos/${evento.id}`}>
      <div className="event-card cursor-pointer">
        {/* Imagen del evento */}
        <div className="h-48 bg-gray-200 relative">
          {evento.imagen_principal ? (
            <img 
              src={evento.imagen_principal} 
              alt={evento.titulo}
              className="w-full h-full object-cover"
            />
          ) : (
            <div className="flex items-center justify-center h-full text-gray-400">
              <svg className="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                <path fillRule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clipRule="evenodd" />
              </svg>
            </div>
          )}
          
          {/* Badge de destacado */}
          {evento.destacado && (
            <div className="absolute top-2 right-2 bg-yellow-400 text-yellow-900 px-2 py-1 rounded-full text-xs font-medium">
              Destacado
            </div>
          )}
          
          {/* Badge de categoría */}
          <div 
            className="absolute top-2 left-2 px-2 py-1 rounded-full text-xs font-medium text-white"
            style={{ backgroundColor: evento.categoria_color }}
          >
            {evento.categoria_nombre}
          </div>
        </div>

        {/* Contenido */}
        <div className="p-4">
          <h3 className="font-semibold text-lg text-gray-900 mb-2 line-clamp-2">
            {evento.titulo}
          </h3>
          
          <p className="text-gray-600 text-sm mb-3 line-clamp-2">
            {evento.resumen}
          </p>

          {/* Información del evento */}
          <div className="space-y-2 text-sm text-gray-500">
            <div className="flex items-center">
              <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
              </svg>
              {formatDate(evento.fecha_inicio)}
            </div>
            
            <div className="flex items-center">
              <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
              </svg>
              {evento.ciudad_nombre}{showCountry && `, ${evento.pais_nombre}`}
            </div>

            {evento.centro_cultural_nombre && (
              <div className="flex items-center">
                <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                </svg>
                {evento.centro_cultural_nombre}
              </div>
            )}
          </div>

          {/* Precio */}
          <div className="mt-4 flex justify-between items-center">
            <span className="text-lg font-bold text-cultural-600">
              {formatPrice(evento.precio)}
            </span>
            
            {evento.organizador_nombre && (
              <span className="text-xs text-gray-400">
                por {evento.organizador_nombre}
              </span>
            )}
          </div>
        </div>
      </div>
    </Link>
  );
}