<?php
require_once __DIR__ . '/../app-config.php';
require_once 'config/database.php';

// Clear cache headers for admin
if (IS_PRODUCTION) {
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
}

// Router mejorado
$request = $_GET['page'] ?? null;
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Mapeo de rutas
$routes = [
    'eventos' => 'EventoController',
    'noticias' => 'NoticiaController',
    'centros' => 'CentroCulturalController',

    'usuarios' => 'UsuarioController',
    'paises' => 'PaisController',
    'provincias' => 'ProvinciaController',
    'ciudades' => 'CiudadController',
    'roles' => 'UsuarioRolController',
    'categorias-eventos' => 'CategoriaEventoController',
    'categorias-noticias' => 'CategoriaNoticiaController',
    'tipos-centros' => 'TipoCentroController',
    'eventos-recurrencia' => 'EventoRecurrenciaController',
    'imagenes' => 'ImagenController',
    'tags' => 'TagController'
];

// Verificar si hay sesión activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);

// Si no hay sesión y no es logout, mostrar login
if (!$isLoggedIn && $request !== 'logout') {
    require_once 'controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
    exit;
}

// Rutas públicas
if ($request === 'login') {
    require_once 'controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
    exit;
}

if ($request === 'logout') {
    require_once 'controllers/AuthController.php';
    $controller = new AuthController();
    $controller->logout();
    exit;
}

// Si está logueado y no hay página específica, ir al dashboard
if ($isLoggedIn && !$request) {
    $request = 'dashboard';
}

// Rutas protegidas
if ($request === 'dashboard' || !$request) {
    include 'views/dashboard.php';
} elseif (isset($routes[$request])) {
    $controllerClass = $routes[$request];
    $controllerFile = __DIR__ . '/controllers/' . $controllerClass . '.php';
    
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $controllerClass();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'duplicate':
                $controller->duplicate($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
    } else {
        logMessage("Controller file not found: $controllerFile", 'error');
        include 'views/dashboard.php';
    }
} else {
    // Fallback para rutas no encontradas
    include 'views/dashboard.php';
}

?>