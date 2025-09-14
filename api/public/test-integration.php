<?php
// Archivo de prueba para verificar la integración API-Frontend

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../cors.php';

echo json_encode([
    'status' => 'success',
    'message' => 'API funcionando correctamente',
    'timestamp' => date('Y-m-d H:i:s'),
    'endpoints' => [
        'eventos' => '/eventos',
        'eventos_destacados' => '/eventos/destacados',
        'paises' => '/paises',
        'categorias' => '/categorias-eventos',
        'health' => '/health'
    ]
], JSON_PRETTY_PRINT);