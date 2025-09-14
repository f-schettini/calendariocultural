<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'calendariocultural');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuración de la aplicación
define('BASE_URL', 'http://localhost/calendario-cultural/admin/');
define('ASSETS_URL', 'http://localhost/calendario-cultural/admin/assets/');
define('LOGO_URL', 'http://localhost/calendario-cultural/imgs/');
define('SITE_NAME', 'Administrador Calendario Cultural');

// Timezone
date_default_timezone_set('America/Guayaquil');

// Autoloader simple
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/../models/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});