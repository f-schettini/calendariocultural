// Configuración de ambiente - Frontend React
// Importa desde el archivo de configuración único

const APP_CONFIG = require('../../app.config.js');

interface Config {
  production: boolean;
  baseUrl: string;
  webUrl: string;
  adminUrl: string;
  apiUrl: string;
  reactUrl: string;
  logConfig: any;
  cacheConfig: any;
}

const CONFIG: Config = {
  get production() {
    return APP_CONFIG.production;
  },
  
  get baseUrl() {
    return APP_CONFIG.baseUrl;
  },
  
  get webUrl() {
    return APP_CONFIG.webUrl;
  },
  
  get adminUrl() {
    return APP_CONFIG.adminUrl;
  },
  
  get apiUrl() {
    return APP_CONFIG.apiUrl;
  },
  
  get reactUrl() {
    return APP_CONFIG.reactUrl;
  },
  
  get logConfig() {
    return APP_CONFIG.log;
  },
  
  get cacheConfig() {
    return APP_CONFIG.cacheConfig;
  }
};

export { APP_CONFIG };
export default CONFIG;