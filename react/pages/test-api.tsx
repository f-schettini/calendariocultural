import { useState, useEffect } from 'react';
import Layout from '../components/Layout';
import { testConnection, getEventosDestacados, getPaises, getCategorias, API_BASE_URL, CONFIG } from '../lib/api';

export default function TestApi() {
  const [results, setResults] = useState<any>({});
  const [loading, setLoading] = useState(false);

  const runTests = async () => {
    setLoading(true);
    const testResults: any = {};

    // Test 1: Conectividad básica
    try {
      testResults.connectivity = await testConnection();
    } catch (error) {
      testResults.connectivity = false;
      testResults.connectivityError = error.message;
    }

    // Test 2: Obtener países
    try {
      const paises = await getPaises();
      testResults.paises = {
        success: true,
        count: paises.length,
        data: paises.slice(0, 3) // Solo mostrar los primeros 3
      };
    } catch (error) {
      testResults.paises = {
        success: false,
        error: error.message
      };
    }

    // Test 3: Obtener categorías
    try {
      const categorias = await getCategorias();
      testResults.categorias = {
        success: true,
        count: categorias.length,
        data: categorias.slice(0, 3)
      };
    } catch (error) {
      testResults.categorias = {
        success: false,
        error: error.message
      };
    }

    // Test 4: Obtener eventos destacados
    try {
      const eventos = await getEventosDestacados();
      testResults.eventos = {
        success: true,
        count: eventos.length,
        data: eventos.slice(0, 2)
      };
    } catch (error) {
      testResults.eventos = {
        success: false,
        error: error.message
      };
    }

    setResults(testResults);
    setLoading(false);
  };

  useEffect(() => {
    runTests();
  }, []);

  return (
    <Layout title="Test API - Calendario Cultural">
      <div className="max-w-4xl mx-auto px-4 py-8">
        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex justify-between items-center mb-6">
            <h1 className="text-2xl font-bold">API Integration Test</h1>
            <button
              onClick={runTests}
              disabled={loading}
              className="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:opacity-50"
            >
              {loading ? 'Testing...' : 'Run Tests'}
            </button>
          </div>

          <div className="space-y-6">
            {/* Configuración */}
            <div className="border rounded p-4">
              <h2 className="font-semibold mb-2">Configuration</h2>
              <div className="text-sm text-gray-600">
                <p><strong>Environment:</strong> 
                  <span className={`ml-2 px-2 py-1 rounded text-xs ${
                    CONFIG.production ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'
                  }`}>
                    {CONFIG.production ? 'Production' : 'Development'}
                  </span>
                </p>
                <p><strong>API Base URL:</strong> {API_BASE_URL}</p>
                <p><strong>Node Environment:</strong> {process.env.NODE_ENV}</p>
              </div>
            </div>

            {/* Test de conectividad */}
            <div className="border rounded p-4">
              <h2 className="font-semibold mb-2">Connectivity Test</h2>
              <div className={`text-sm ${results.connectivity ? 'text-green-600' : 'text-red-600'}`}>
                Status: {results.connectivity ? '✓ Connected' : '✗ Failed'}
                {results.connectivityError && (
                  <div className="text-red-500 mt-1">Error: {results.connectivityError}</div>
                )}
              </div>
            </div>

            {/* Test de países */}
            <div className="border rounded p-4">
              <h2 className="font-semibold mb-2">Countries Test</h2>
              {results.paises ? (
                <div className={`text-sm ${results.paises.success ? 'text-green-600' : 'text-red-600'}`}>
                  {results.paises.success ? (
                    <>
                      <p>✓ Success - Found {results.paises.count} countries</p>
                      <pre className="mt-2 text-xs bg-gray-100 p-2 rounded">
                        {JSON.stringify(results.paises.data, null, 2)}
                      </pre>
                    </>
                  ) : (
                    <p>✗ Failed - {results.paises.error}</p>
                  )}
                </div>
              ) : (
                <div className="text-gray-500">Not tested yet</div>
              )}
            </div>

            {/* Test de categorías */}
            <div className="border rounded p-4">
              <h2 className="font-semibold mb-2">Categories Test</h2>
              {results.categorias ? (
                <div className={`text-sm ${results.categorias.success ? 'text-green-600' : 'text-red-600'}`}>
                  {results.categorias.success ? (
                    <>
                      <p>✓ Success - Found {results.categorias.count} categories</p>
                      <pre className="mt-2 text-xs bg-gray-100 p-2 rounded">
                        {JSON.stringify(results.categorias.data, null, 2)}
                      </pre>
                    </>
                  ) : (
                    <p>✗ Failed - {results.categorias.error}</p>
                  )}
                </div>
              ) : (
                <div className="text-gray-500">Not tested yet</div>
              )}
            </div>

            {/* Test de eventos */}
            <div className="border rounded p-4">
              <h2 className="font-semibold mb-2">Featured Events Test</h2>
              {results.eventos ? (
                <div className={`text-sm ${results.eventos.success ? 'text-green-600' : 'text-red-600'}`}>
                  {results.eventos.success ? (
                    <>
                      <p>✓ Success - Found {results.eventos.count} featured events</p>
                      <pre className="mt-2 text-xs bg-gray-100 p-2 rounded">
                        {JSON.stringify(results.eventos.data, null, 2)}
                      </pre>
                    </>
                  ) : (
                    <p>✗ Failed - {results.eventos.error}</p>
                  )}
                </div>
              ) : (
                <div className="text-gray-500">Not tested yet</div>
              )}
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
}