import { GetServerSideProps } from 'next';
import { useState } from 'react';
import Layout from '../../components/Layout';
import BannerAd from '../../components/BannerAd';
import { Evento, getEvento } from '../../lib/api';

interface EventoDetailProps {
  evento: Evento;
}

export default function EventoDetail({ evento }: EventoDetailProps) {
  const [showFullDescription, setShowFullDescription] = useState(false);

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  };

  const formatPrice = (price: number) => {
    return price === 0 ? 'Entrada Gratuita' : `$${price.toLocaleString()}`;
  };

  return (
    <Layout 
      title={`${evento.titulo} - Calendario Cultural`}
      description={evento.resumen || evento.descripcion?.substring(0, 160)}
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        {/* Banner publicitario superior */}
        <BannerAd position="top" className="mb-8" />

        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          
          {/* Contenido principal */}
          <div className="lg:col-span-3">
            
            {/* Imagen principal */}
            <div className="relative h-96 bg-gray-200 rounded-lg overflow-hidden mb-6">
              {evento.imagen_principal ? (
                <img 
                  src={evento.imagen_principal} 
                  alt={evento.titulo}
                  className="w-full h-full object-cover"
                />
              ) : (
                <div className="flex items-center justify-center h-full text-gray-400">
                  <svg className="w-24 h-24" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clipRule="evenodd" />
                  </svg>
                </div>
              )}
              
              {/* Badges */}
              <div className="absolute top-4 left-4 flex gap-2">
                <span 
                  className="px-3 py-1 rounded-full text-sm font-medium text-white"
                  style={{ backgroundColor: evento.categoria_color }}
                >
                  {evento.categoria_nombre}
                </span>
                {evento.destacado && (
                  <span className="bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-sm font-medium">
                    Destacado
                  </span>
                )}
              </div>
            </div>

            {/* Título y información básica */}
            <div className="mb-6">
              <h1 className="text-4xl font-bold text-gray-900 mb-4">
                {evento.titulo}
              </h1>
              
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-600">
                <div className="flex items-center">
                  <svg className="w-5 h-5 mr-3 text-cultural-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                  </svg>
                  <div>
                    <p className="font-medium">Fecha y Hora</p>
                    <p>{formatDate(evento.fecha_inicio)}</p>
                    {evento.fecha_fin && (
                      <p className="text-sm">Hasta: {formatDate(evento.fecha_fin)}</p>
                    )}
                  </div>
                </div>
                
                <div className="flex items-center">
                  <svg className="w-5 h-5 mr-3 text-cultural-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                  </svg>
                  <div>
                    <p className="font-medium">Ubicación</p>
                    <p>{evento.ciudad_nombre}, {evento.pais_nombre}</p>
                    {evento.centro_cultural_nombre && (
                      <p className="text-sm">{evento.centro_cultural_nombre}</p>
                    )}
                  </div>
                </div>
                
                <div className="flex items-center">
                  <svg className="w-5 h-5 mr-3 text-cultural-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clipRule="evenodd" />
                  </svg>
                  <div>
                    <p className="font-medium">Precio</p>
                    <p className="text-2xl font-bold text-cultural-600">
                      {formatPrice(evento.precio)}
                    </p>
                  </div>
                </div>
                
                {evento.organizador_nombre && (
                  <div className="flex items-center">
                    <svg className="w-5 h-5 mr-3 text-cultural-600" fill="currentColor" viewBox="0 0 20 20">
                      <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                    </svg>
                    <div>
                      <p className="font-medium">Organizador</p>
                      <p>{evento.organizador_nombre}</p>
                    </div>
                  </div>
                )}
              </div>
            </div>

            {/* Banner publicitario en contenido */}
            <BannerAd position="content" className="mb-6" />

            {/* Descripción */}
            <div className="bg-white rounded-lg p-6 shadow-sm">
              <h2 className="text-2xl font-bold text-gray-900 mb-4">
                Sobre este evento
              </h2>
              
              {evento.resumen && (
                <div className="mb-4 p-4 bg-cultural-50 rounded-lg">
                  <p className="text-lg text-cultural-800 font-medium">
                    {evento.resumen}
                  </p>
                </div>
              )}
              
              {evento.descripcion && (
                <div className="prose max-w-none">
                  <div 
                    className={`text-gray-700 leading-relaxed ${
                      !showFullDescription ? 'line-clamp-6' : ''
                    }`}
                  >
                    {evento.descripcion.split('\n').map((paragraph, index) => (
                      <p key={index} className="mb-4">
                        {paragraph}
                      </p>
                    ))}
                  </div>
                  
                  {evento.descripcion.length > 300 && (
                    <button
                      onClick={() => setShowFullDescription(!showFullDescription)}
                      className="mt-4 text-cultural-600 hover:text-cultural-700 font-medium"
                    >
                      {showFullDescription ? 'Ver menos' : 'Ver más'}
                    </button>
                  )}
                </div>
              )}
            </div>

            {/* Botones de acción */}
            <div className="mt-6 flex flex-wrap gap-4">
              <button className="bg-cultural-600 text-white px-6 py-3 rounded-lg hover:bg-cultural-700 transition-colors font-medium">
                Compartir Evento
              </button>
              <button className="border border-cultural-600 text-cultural-600 px-6 py-3 rounded-lg hover:bg-cultural-50 transition-colors font-medium">
                Agregar al Calendario
              </button>
            </div>
          </div>

          {/* Sidebar derecho */}
          <div className="lg:col-span-1">
            
            {/* Banner publicitario sidebar */}
            <BannerAd position="sidebar" className="mb-6" />

            {/* Información adicional */}
            <div className="bg-white rounded-lg p-6 shadow-sm mb-6">
              <h3 className="font-semibold text-gray-900 mb-4">
                Información del Evento
              </h3>
              
              <div className="space-y-3 text-sm">
                <div>
                  <span className="font-medium text-gray-700">Categoría:</span>
                  <span className="ml-2">{evento.categoria_nombre}</span>
                </div>
                
                <div>
                  <span className="font-medium text-gray-700">Estado:</span>
                  <span className={`ml-2 px-2 py-1 rounded-full text-xs ${
                    new Date(evento.fecha_inicio) > new Date() 
                      ? 'bg-green-100 text-green-800' 
                      : 'bg-gray-100 text-gray-800'
                  }`}>
                    {new Date(evento.fecha_inicio) > new Date() ? 'Próximo' : 'Finalizado'}
                  </span>
                </div>
                
                {evento.fecha_fin && (
                  <div>
                    <span className="font-medium text-gray-700">Duración:</span>
                    <span className="ml-2">
                      {Math.ceil((new Date(evento.fecha_fin).getTime() - new Date(evento.fecha_inicio).getTime()) / (1000 * 60 * 60 * 24))} días
                    </span>
                  </div>
                )}
              </div>
            </div>

            {/* Eventos relacionados */}
            <div className="bg-white rounded-lg p-6 shadow-sm">
              <h3 className="font-semibold text-gray-900 mb-4">
                Eventos Similares
              </h3>
              <p className="text-sm text-gray-500">
                Próximamente: eventos relacionados por categoría y ubicación
              </p>
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
}

export const getServerSideProps: GetServerSideProps = async ({ params }) => {
  try {
    const id = parseInt(params?.id as string);
    const evento = await getEvento(id);
    
    return {
      props: {
        evento,
      },
    };
  } catch (error) {
    return {
      notFound: true,
    };
  }
};