<?php
// Configuración global de la aplicación
// Este archivo es usado por admin, api y frontend

// Detectar ambiente automáticamente
$isProduction = !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', 'localhost:8080']);

// Configuración por ambiente
$config = [
    'production' => $isProduction,
    
    'database' => [
        'development' => [
            'host' => 'localhost',
            'name' => 'calendariocultural',
            'user' => 'root',
            'pass' => ''
        ],
        'production' => [
            'host' => 'localhost',
            'name' => 'dbbpkilgtlussk',
            'user' => 'uotlhutztwbgj',
            'pass' => 'xgxmhw4ijkgh'
        ]
    ],
    
    'urls' => [
        'development' => [
            'base' => '/calendario-cultural',
            'admin' => '/calendario-cultural/admin',
            'api' => '/calendario-cultural/api'
        ],
        'production' => [
            'base' => '',
            'admin' => '/admin',
            'api' => '/api'
        ]
    ]
];

// Funciones helper
function getConfig() {
    global $config;
    return $config;
}

function isProduction() {
    global $config;
    return $config['production'];
}

function getDbConfig() {
    global $config;
    $env = $config['production'] ? 'production' : 'development';
    return $config['database'][$env];
}

function getBaseUrl() {
    global $config;
    $env = $config['production'] ? 'production' : 'development';
    return $config['urls'][$env]['base'];
}

// Función para limpiar cache de SiteGround
function clearSiteGroundCache() {
    if (isProduction() && function_exists('sg_cachepress_purge_cache')) {
        sg_cachepress_purge_cache();
        return true;
    }
    return false;
}

// Auto-limpiar cache en producción cuando se actualiza contenido
if (isProduction() && ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE')) {
    clearSiteGroundCache();
}

// Definir constantes globales
define('IS_PRODUCTION', $config['production']);
define('BASE_URL', $config['urls'][$config['production'] ? 'production' : 'development']['base']);

// Endpoint para limpiar cache manualmente
if (isset($_GET['clear_cache'])) {
    $result = clearSiteGroundCache();
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $result,
        'message' => $result ? 'Cache limpiado exitosamente' : 'No se pudo limpiar el cache'
    ]);
    exit;
}

// Exportar configuración para JavaScript
if (isset($_GET['js_config'])) {
    header('Content-Type: application/javascript');
    echo "window.APP_CONFIG = " . json_encode([
        'isProduction' => $config['production'],
        'baseUrl' => BASE_URL,
        'apiUrl' => BASE_URL . '/api'
    ]) . ";";
    exit;
}
?>