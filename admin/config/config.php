<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración básica (fallback si no existe environment.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'calendariocultural');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/calendario-cultural/admin/');
define('ASSETS_URL', 'http://localhost/calendario-cultural/admin/assets/');
define('API_URL', 'http://localhost/calendario-cultural/api');
define('WEB_URL', 'http://localhost/calendario-cultural');
define('REACT_URL', 'http://localhost:3000');
define('LOGO_URL', 'http://localhost/calendario-cultural/imgs/');
define('UPLOADS_URL', 'http://localhost/calendario-cultural');
define('SITE_NAME', 'Administrador Calendario Cultural');
define('LOG_ENABLED', true);
define('LOG_LEVEL', 'debug');

// Intentar cargar configuración de ambiente si existe
if (file_exists(__DIR__ . '/environment.php')) {
    require_once __DIR__ . '/environment.php';
    
    try {
        $config = AdminEnvironment::loadConfig();
        if ($config && is_array($config)) {
            $current = AdminEnvironment::current();
            
            // Sobrescribir con configuración de ambiente si está disponible
            if (isset($config['database'][$current])) {
                $dbConfig = $config['database'][$current];
                define('DB_HOST_ENV', $dbConfig['host'] ?? DB_HOST);
                define('DB_NAME_ENV', $dbConfig['name'] ?? DB_NAME);
                define('DB_USER_ENV', $dbConfig['username'] ?? DB_USER);
                define('DB_PASS_ENV', $dbConfig['password'] ?? DB_PASS);
            }
            
            if (isset($config['logs'][$current])) {
                $logConfig = $config['logs'][$current];
                define('LOG_ENABLED_ENV', $logConfig['enabled'] ?? LOG_ENABLED);
                define('LOG_LEVEL_ENV', $logConfig['level'] ?? LOG_LEVEL);
            }
        }
    } catch (Exception $e) {
        // Usar configuración por defecto si hay error
        error_log('Error loading environment config: ' . $e->getMessage());
    }
}

// Timezone
date_default_timezone_set('America/Guayaquil');

// Autoloader simple
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/../models/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Función helper para logs
function logMessage($message, $level = 'info') {
    $logEnabled = defined('LOG_ENABLED_ENV') ? LOG_ENABLED_ENV : LOG_ENABLED;
    if (!$logEnabled) return;
    
    $logFile = __DIR__ . '/../logs/' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [$level] $message" . PHP_EOL;
    
    if (!file_exists(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}