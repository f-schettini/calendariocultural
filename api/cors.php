<?php
// Archivo dedicado para manejar CORS
require_once __DIR__ . '/config/environment.php';

function handleCORS() {
    $allowed_origins = Environment::corsOrigins();
    
    // Asegurar que $allowed_origins es un array
    if (!is_array($allowed_origins)) {
        $allowed_origins = ['http://localhost:3000', 'http://localhost'];
    }
    
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (in_array($origin, $allowed_origins)) {
        header("Access-Control-Allow-Origin: $origin");
    } else {
        header("Access-Control-Allow-Origin: " . ($allowed_origins[0] ?? '*'));
    }
    
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Max-Age: 86400");
    
    // Manejar preflight OPTIONS
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'])) {
            header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH");
        }
        
        if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS'])) {
            header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
        } else {
            header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin, X-HTTP-Method-Override");
        }
        
        http_response_code(200);
        exit(0);
    }
    
    // Headers adicionales para todas las respuestas
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin, X-HTTP-Method-Override");
}

// Ejecutar automáticamente
handleCORS();