<?php



// Incluir manejo de CORS
require_once __DIR__ . '/../cors.php';

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Utils/Response.php';
require_once __DIR__ . '/../src/Utils/Cache.php';

// Inicializar cache
Cache::init();

// Autoloader simple
spl_autoload_register(function ($className) {
    $directories = [
        __DIR__ . '/../src/Controllers/',
        __DIR__ . '/../src/Models/',
        __DIR__ . '/../src/Middleware/',
        __DIR__ . '/../src/Services/',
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

// Router simple
class Router {
    public $routes = [];
    
    public function addRoute($method, $pattern, $controller, $action) {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Simplificar procesamiento de URI para producción
        if (isset($_SERVER['PATH_INFO'])) {
            $requestUri = $_SERVER['PATH_INFO'];
        } else {
            // Remover prefijos comunes
            $prefixes = [
                '/api/public/index.php',
                '/api/public',
                '/calendario-cultural/api/public/index.php',
                '/calendario-cultural/api/public',
                '/calendario-cultural/api'
            ];
            
            foreach ($prefixes as $prefix) {
                if (strpos($requestUri, $prefix) === 0) {
                    $requestUri = substr($requestUri, strlen($prefix));
                    break;
                }
            }
            
            // Asegurar que empiece con /
            if (empty($requestUri) || $requestUri[0] !== '/') {
                $requestUri = '/' . ltrim($requestUri, '/');
            }
        }
        
        // Debug automático para diagnosticar problemas
        error_log("API Request - URI: $requestUri, Method: $requestMethod");
        
        // Debug: mostrar rutas y URI procesada
        if (isset($_GET['debug_routes']) || isset($_GET['debug'])) {
            echo json_encode([
                'original_uri' => $_SERVER['REQUEST_URI'],
                'cleaned_uri' => $requestUri,
                'method' => $requestMethod,
                'routes_count' => count($this->routes),
                'centros_route_exists' => in_array('/centros-culturales', array_column($this->routes, 'pattern')),
                'all_patterns' => array_column($this->routes, 'pattern')
            ], JSON_PRETTY_PRINT);
            exit;
        }
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }
            
            $pattern = '#^' . $route['pattern'] . '$#';
            
            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remover el match completo
                
                $controllerName = $route['controller'];
                $actionName = $route['action'];
                
                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    
                    if (method_exists($controller, $actionName)) {
                        call_user_func_array([$controller, $actionName], $matches);
                        return;
                    }
                }
                
                Response::error('Método no encontrado', 404);
            }
        }
        
        // Debug final antes del error
        if (isset($_GET['debug_final'])) {
            echo json_encode([
                'error' => 'No route matched',
                'uri' => $requestUri,
                'method' => $requestMethod,
                'all_patterns' => array_column($this->routes, 'pattern')
            ], JSON_PRETTY_PRINT);
            exit;
        }
        
        Response::error('Ruta no encontrada', 404);
    }
}

// Configurar rutas
$router = new Router();

// Debug: verificar que las rutas se están registrando
if (isset($_GET['debug_setup'])) {
    echo "Registrando rutas...\n";
}

// Rutas de autenticación
$router->addRoute('POST', '/auth/login', 'AuthController', 'login');
$router->addRoute('POST', '/auth/logout', 'AuthController', 'logout');
$router->addRoute('POST', '/auth/refresh', 'AuthController', 'refresh');
$router->addRoute('GET', '/auth/me', 'AuthController', 'me');

// Rutas de eventos
$router->addRoute('GET', '/eventos', 'EventoController', 'index');
$router->addRoute('GET', '/eventos/destacados', 'EventoController', 'destacados');
$router->addRoute('GET', '/eventos/recurrentes', 'EventoController', 'recurrentes');
$router->addRoute('GET', '/eventos/search', 'EventoController', 'search');
$router->addRoute('GET', '/eventos/pais/(\d+)', 'EventoController', 'porPais');
$router->addRoute('GET', '/eventos/provincia/(\d+)', 'EventoController', 'porProvincia');
$router->addRoute('GET', '/eventos/ciudad/(\d+)', 'EventoController', 'porCiudad');
$router->addRoute('GET', '/eventos/slug/([a-z0-9-]+)', 'EventoController', 'bySlug');
$router->addRoute('GET', '/eventos/(\d+)', 'EventoController', 'show');
$router->addRoute('POST', '/eventos', 'EventoController', 'create');
$router->addRoute('PUT', '/eventos/(\d+)', 'EventoController', 'update');
$router->addRoute('DELETE', '/eventos/(\d+)', 'EventoController', 'delete');

// Rutas de noticias
$router->addRoute('GET', '/noticias', 'NoticiaController', 'index');
$router->addRoute('GET', '/noticias/destacadas', 'NoticiaController', 'destacadas');
$router->addRoute('GET', '/noticias/search', 'NoticiaController', 'search');
$router->addRoute('GET', '/noticias/slug/([a-z0-9-]+)', 'NoticiaController', 'showBySlug');
$router->addRoute('GET', '/noticias/destacadas/pais/(\d+)', 'NoticiaController', 'destacadasPorPais');
$router->addRoute('GET', '/noticias/pais/(\d+)', 'NoticiaController', 'porPais');
$router->addRoute('GET', '/noticias/provincia/(\d+)', 'NoticiaController', 'porProvincia');
$router->addRoute('GET', '/noticias/ciudad/(\d+)', 'NoticiaController', 'porCiudad');
$router->addRoute('GET', '/noticias/(\d+)', 'NoticiaController', 'show');
$router->addRoute('POST', '/noticias', 'NoticiaController', 'create');
$router->addRoute('PUT', '/noticias/(\d+)', 'NoticiaController', 'update');
$router->addRoute('DELETE', '/noticias/(\d+)', 'NoticiaController', 'delete');

// Rutas de categorías
$router->addRoute('GET', '/categorias-eventos', 'CategoriaController', 'eventosIndex');
$router->addRoute('GET', '/categorias-noticias', 'CategoriaController', 'noticiasIndex');

// Rutas geográficas
$router->addRoute('GET', '/paises', 'GeografiaController', 'paises');
$router->addRoute('GET', '/paises/(\d+)/provincias', 'GeografiaController', 'provincias');
$router->addRoute('GET', '/provincias/(\d+)/ciudades', 'GeografiaController', 'ciudades');



// Rutas de centros culturales
$router->addRoute('GET', '/centros-culturales', 'CentroCulturalController', 'index');
$router->addRoute('GET', '/centros-culturales/destacados', 'CentroCulturalController', 'destacados');
$router->addRoute('GET', '/centros-culturales/destacados/pais/(\d+)', 'CentroCulturalController', 'destacadosPorPais');
$router->addRoute('GET', '/centros-culturales/pais/(\d+)', 'CentroCulturalController', 'porPais');
$router->addRoute('GET', '/centros-culturales/provincia/(\d+)', 'CentroCulturalController', 'porProvincia');
$router->addRoute('GET', '/centros-culturales/ciudad/(\d+)', 'CentroCulturalController', 'porCiudad');
$router->addRoute('GET', '/centros-culturales/(\d+)', 'CentroCulturalController', 'show');

// Ruta de salud
$router->addRoute('GET', '/health', 'HealthController', 'check');

// Ruta de documentación
$router->addRoute('GET', '/docs', 'DocsController', 'index');

// Rutas de cache
$router->addRoute('POST', '/cache/flush', 'CacheController', 'flush');
$router->addRoute('GET', '/cache/status', 'CacheController', 'status');

try {
    $router->dispatch();
} catch (Exception $e) {
    error_log("Error en router: " . $e->getMessage());
    Response::error('Error interno del servidor');
}