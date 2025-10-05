<?php
// Detectar ambiente automáticamente
$isProduction = !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', 'localhost:8080']) && 
                !strpos($_SERVER['REQUEST_URI'], '/calendario-cultural/');

$baseUrl = $isProduction ? '' : '/calendario-cultural';

define('BASE_URL', $baseUrl);
define('IS_PRODUCTION', $isProduction);

// Debug para verificar ambiente
if (isset($_GET['debug_env'])) {
    echo json_encode([
        'host' => $_SERVER['HTTP_HOST'],
        'uri' => $_SERVER['REQUEST_URI'],
        'is_production' => $isProduction,
        'base_url' => $baseUrl
    ]);
    exit;
}
?>