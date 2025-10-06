<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Load required files
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/../src/Utils/Response.php';
    require_once __DIR__ . '/../src/Utils/Cache.php';
    
    // Initialize cache
    Cache::init();
    
    // Simple autoloader
    spl_autoload_register(function ($className) {
        $directories = [
            __DIR__ . '/../src/Controllers/',
            __DIR__ . '/../src/Models/',
            __DIR__ . '/../src/Utils/'
        ];
        
        foreach ($directories as $directory) {
            $file = $directory . $className . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    });
    
    // Test EventoController
    $controller = new EventoController();
    $controller->index();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ]);
}
?>