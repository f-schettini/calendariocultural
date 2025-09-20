<?php
// Check if this is a clean URL request
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Remove base path
$basePath = '/calendario-cultural';
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}
$path = trim($path, '/');

// Route mapping
$routes = [
    '' => 'index.html',
    'nosotros' => 'nosotros.html',
    'centros-culturales' => 'centros-culturales.html',
    'publicidad' => 'publicidad.html',
    'contacto' => 'contacto.html'
];

// If it's a clean URL request and the route exists, serve the HTML file
if ($path && array_key_exists($path, $routes)) {
    $file = $routes[$path];
    if (file_exists($file)) {
        include $file;
        exit;
    }
}

// Otherwise, serve the regular index.html
if (file_exists('index.html')) {
    include 'index.html';
} else {
    echo "Error: index.html not found";
}
?>