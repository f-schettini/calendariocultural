// Detectar ambiente y configurar URLs base
const isProduction = !window.location.hostname.includes('localhost') || 
                    !window.location.pathname.includes('/calendario-cultural/');

const BASE_URL = isProduction ? '' : '/calendario-cultural';

// Función para generar URLs correctas según el ambiente
function getUrl(path) {
    return BASE_URL + (path.startsWith('/') ? path : '/' + path);
}

// Configuración global
window.APP_CONFIG = window.APP_CONFIG || {};
window.APP_CONFIG.BASE_URL = BASE_URL;
window.APP_CONFIG.IS_PRODUCTION = isProduction;