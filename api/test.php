<?php
// Archivo de prueba simple
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

echo json_encode([
    'success' => true,
    'message' => 'API funcionando correctamente',
    'timestamp' => date('Y-m-d H:i:s'),
    'server_info' => [
        'REQUEST_URI' => $_SERVER['REQUEST_URI'],
        'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'],
        'DOCUMENT_ROOT' => $_SERVER['DOCUMENT_ROOT'],
        'SCRIPT_NAME' => $_SERVER['SCRIPT_NAME']
    ]
]);