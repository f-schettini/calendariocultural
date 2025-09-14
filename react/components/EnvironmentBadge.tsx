import React, { useState } from 'react';
import CONFIG from '../lib/config';

const EnvironmentBadge: React.FC = () => {
  const [showDetails, setShowDetails] = useState(false);
  
  const isProduction = CONFIG.production;
  const environment = isProduction ? 'PRODUCTION' : 'DEVELOPMENT';
  
  return (
    <div 
      className={`fixed bottom-4 right-4 z-50 cursor-pointer transition-all duration-200 ${
        isProduction 
          ? 'bg-red-500 hover:bg-red-600' 
          : 'bg-green-500 hover:bg-green-600'
      } text-white px-3 py-2 rounded shadow-lg font-mono text-xs`}
      onClick={() => setShowDetails(!showDetails)}
    >
      <div className="font-bold">{environment}</div>
      
      {showDetails && (
        <div className="mt-2 text-xs space-y-1 min-w-max">
          <div>Base: {CONFIG.baseUrl}</div>
          <div>API: {CONFIG.apiUrl}</div>
          <div>Admin: {CONFIG.adminUrl}</div>
          <div>React: {CONFIG.reactUrl}</div>
        </div>
      )}
    </div>
  );
};

export default EnvironmentBadge;