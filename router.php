<?php
// Simple PHP router for clean URLs
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = trim($path, '/');

// Remove base path if exists
$basePath = 'calendario-cultural';
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
    $path = trim($path, '/');
}

// Route mapping
$routes = [
    '' => 'index.html',
    'inicio' => 'index.html',
    'nosotros' => 'nosotros.html',
    'centros-culturales' => 'centros-culturales.html',
    'publicidad' => 'publicidad.html',
    'contacto' => 'contacto.html'
];

// Check if route exists
if (array_key_exists($path, $routes)) {
    $file = $routes[$path];
    if (file_exists($file)) {
        include $file;
        exit;
    }
}

// 404 - Not found
http_response_code(404);
echo "<!DOCTYPE html>
<html>
<head>
    <title>Página no encontrada - Calendario Cultural</title>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        h1 { color: #333; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h1>404 - Página no encontrada</h1>
    <p>La página que buscas no existe.</p>
    <a href='/calendario-cultural/'>Volver al inicio</a>
</body>
</html>";
?>