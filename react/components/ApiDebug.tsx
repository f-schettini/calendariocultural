import { useState, useEffect } from 'react';
import { testConnection, API_BASE_URL, CONFIG } from '../lib/api';

export default function ApiDebug() {
  const [isConnected, setIsConnected] = useState<boolean | null>(null);
  const [isVisible, setIsVisible] = useState(false);

  useEffect(() => {
    const checkConnection = async () => {
      const connected = await testConnection();
      setIsConnected(connected);
    };

    checkConnection();
  }, []);

  if (process.env.NODE_ENV === 'production') {
    return null;
  }

  return (
    <div className="fixed bottom-4 right-4 z-50">
      <button
        onClick={() => setIsVisible(!isVisible)}
        className={`px-3 py-2 rounded-full text-white text-sm font-medium ${
          isConnected === null 
            ? 'bg-yellow-500' 
            : isConnected 
            ? 'bg-green-500' 
            : 'bg-red-500'
        }`}
      >
        API {isConnected === null ? '?' : isConnected ? '✓' : '✗'}
      </button>
      
      {isVisible && (
        <div className="absolute bottom-12 right-0 bg-white border border-gray-200 rounded-lg shadow-lg p-4 w-80">
          <h3 className="font-semibold mb-2">API Debug Info</h3>
          <div className="space-y-2 text-sm">
            <div>
              <strong>Environment:</strong> 
              <span className={`ml-2 px-2 py-1 rounded text-xs ${
                CONFIG.production ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'
              }`}>
                {CONFIG.production ? 'Production' : 'Development'}
              </span>
            </div>
            <div>
              <strong>API URL:</strong> {API_BASE_URL}
            </div>
            <div>
              <strong>Status:</strong> 
              <span className={`ml-2 ${
                isConnected === null 
                  ? 'text-yellow-600' 
                  : isConnected 
                  ? 'text-green-600' 
                  : 'text-red-600'
              }`}>
                {isConnected === null ? 'Testing...' : isConnected ? 'Connected' : 'Disconnected'}
              </span>
            </div>
            <div className="pt-2">
              <button
                onClick={async () => {
                  setIsConnected(null);
                  const connected = await testConnection();
                  setIsConnected(connected);
                }}
                className="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600"
              >
                Test Again
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}