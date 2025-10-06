<?php
// Configuración global mínima
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isProduction = $httpHost === 'calendariocultural.org' || $httpHost === 'www.calendariocultural.org';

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
    ]
];

function getDbConfig() {
    global $config;
    if (!isset($config) || !isset($config['database'])) {
        error_log('Config not set, using defaults');
        return [
            'host' => 'localhost',
            'name' => 'calendariocultural',
            'user' => 'root',
            'pass' => ''
        ];
    }
    $env = $config['production'] ? 'production' : 'development';
    error_log('Using ' . $env . ' database config');
    return $config['database'][$env];
}

if (!defined('IS_PRODUCTION')) {
    define('IS_PRODUCTION', $isProduction);
}
if (!defined('BASE_URL')) {
    define('BASE_URL', $isProduction ? '/admin/' : '/calendario-cultural/admin/');
}
if (!defined('AJAX_URL')) {
    define('AJAX_URL', $isProduction ? '/admin/ajax/' : '/calendario-cultural/admin/ajax/');
}

// SiteGround Cache Management
function clearSiteGroundCache() {
    if (!IS_PRODUCTION) return false;
    
    try {
        // Method 1: SiteGround Optimizer plugin hook
        if (function_exists('sg_cachepress_purge_cache')) {
            sg_cachepress_purge_cache();
            return true;
        }
        
        // Method 2: Direct file system cache clear
        $cacheDir = $_SERVER['DOCUMENT_ROOT'] . '/cache';
        if (is_dir($cacheDir)) {
            $files = glob($cacheDir . '/*');
            foreach ($files as $file) {
                if (is_file($file)) unlink($file);
            }
        }
        
        // Method 3: HTTP headers to bypass cache
        if (!headers_sent()) {
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('Pragma: no-cache');
            header('Expires: 0');
        }
        
        return true;
    } catch (Exception $e) {
        error_log('Cache clear error: ' . $e->getMessage());
        return false;
    }
}

// Auto-clear cache on data changes
function autoClearCache($operation = 'update') {
    if (IS_PRODUCTION && in_array($operation, ['create', 'update', 'delete'])) {
        clearSiteGroundCache();
    }
}
?>