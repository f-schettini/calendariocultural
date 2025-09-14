<?php
require_once 'config/config.php';
require_once 'config/database.php';

// Router simple
$request = $_GET['page'] ?? null;
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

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
switch ($request) {
    case 'dashboard':
        include 'views/dashboard.php';
        break;
        
    case 'eventos':
        require_once 'controllers/EventoController.php';
        $controller = new EventoController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'noticias':
        require_once 'controllers/NoticiaController.php';
        $controller = new NoticiaController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'centros':
        require_once 'controllers/CentroCulturalController.php';
        $controller = new CentroCulturalController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'organizadores':
        require_once 'controllers/OrganizadorController.php';
        $controller = new OrganizadorController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'usuarios':
        require_once 'controllers/UsuarioController.php';
        $controller = new UsuarioController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'paises':
        require_once 'controllers/PaisController.php';
        $controller = new PaisController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'provincias':
        require_once 'controllers/ProvinciaController.php';
        $controller = new ProvinciaController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'ciudades':
        require_once 'controllers/CiudadController.php';
        $controller = new CiudadController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'roles':
        require_once 'controllers/UsuarioRolController.php';
        $controller = new UsuarioRolController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'categorias-eventos':
        require_once 'controllers/CategoriaEventoController.php';
        $controller = new CategoriaEventoController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'tipos-centros':
        require_once 'controllers/TipoCentroController.php';
        $controller = new TipoCentroController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'eventos-recurrencia':
        require_once 'controllers/EventoRecurrenciaController.php';
        $controller = new EventoRecurrenciaController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'imagenes':
        require_once 'controllers/ImagenController.php';
        $controller = new ImagenController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'categorias-noticias':
        require_once 'controllers/CategoriaNoticiaController.php';
        $controller = new CategoriaNoticiaController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'tags':
        require_once 'controllers/TagController.php';
        $controller = new TagController();
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
        
    default:
        if ($isLoggedIn) {
            include 'views/dashboard.php';
        } else {
            require_once 'controllers/AuthController.php';
            $controller = new AuthController();
            $controller->login();
        }
}
?>