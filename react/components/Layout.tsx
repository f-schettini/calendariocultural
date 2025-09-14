import Head from 'next/head';
import { ReactNode } from 'react';
import ApiDebug from './ApiDebug';

interface LayoutProps {
  children: ReactNode;
  title?: string;
  description?: string;
}

export default function Layout({ 
  children, 
  title = 'Calendario Cultural',
  description = 'Descubre eventos culturales cerca de ti'
}: LayoutProps) {
  return (
    <>
      <Head>
        <title>{title}</title>
        <meta name="description" content={description} />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="icon" href="http://localhost/calendario-cultural/imgs/favicon.ico" />
        <link rel="manifest" href="/manifest.json" />
        <meta name="theme-color" content="#3b82f6" />
      </Head>

      <div className="min-h-screen bg-gray-50">
        {/* Header */}
        <header className="bg-white shadow-sm border-b">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="flex justify-between items-center h-16">
              <div className="flex items-center">
                <img 
                  src="http://localhost/calendario-cultural/imgs/logo-rectangular.png" 
                  alt="Calendario Cultural" 
                  className="h-8 mr-3"
                  onError={(e) => {
                    e.currentTarget.style.display = 'none';
                    e.currentTarget.nextElementSibling.style.display = 'block';
                  }}
                />
                <h1 className="text-2xl font-bold text-cultural-600 hidden">
                  Calendario Cultural
                </h1>
              </div>
              <nav className="hidden md:flex space-x-8">
                <a href="/" className="text-gray-700 hover:text-cultural-600">Inicio</a>
                <a href="/eventos" className="text-gray-700 hover:text-cultural-600">Eventos</a>
                <a href="/explorar" className="text-gray-700 hover:text-cultural-600">Explorar</a>
                <a href="/centros" className="text-gray-700 hover:text-cultural-600">Centros</a>
                <a href="/noticias" className="text-gray-700 hover:text-cultural-600">Noticias</a>
              </nav>
            </div>
          </div>
        </header>

        {/* Main Content */}
        <main>{children}</main>

        {/* Footer */}
        <footer className="bg-gray-800 text-white mt-16">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div className="text-center">
              <p>&copy; 2024 Calendario Cultural. Todos los derechos reservados.</p>
            </div>
          </div>
        </footer>
        
        {/* API Debug Component */}
        <ApiDebug />
      </div>
    </>
  );
}