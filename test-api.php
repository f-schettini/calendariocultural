<?php
// Archivo de prueba para verificar la API en producción

header('Content-Type: application/json');

echo json_encode([
    'status' => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
    'environment' => [
        'host' => $_SERVER['HTTP_HOST'],
        'uri' => $_SERVER['REQUEST_URI'],
        'method' => $_SERVER['REQUEST_METHOD'],
        'is_production' => !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']),
    ],
    'api_test' => [
        'url' => $_SERVER['HTTP_HOST'] . '/api/public/eventos',
        'full_url' => 'http://' . $_SERVER['HTTP_HOST'] . '/api/public/eventos'
    ]
], JSON_PRETTY_PRINT);
?>