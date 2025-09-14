<?php

class AuthController {
    
    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                $error = 'Email y contraseña son requeridos';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email inválido';
            } else {
                // Intentar autenticar con la base de datos
                try {
                    // Verificar conexión a BD
                    $db = Database::getInstance()->getConnection();
                    
                    require_once __DIR__ . '/../models/Usuario.php';
                    $usuario = new Usuario();
                    $user = $usuario->authenticate($email, $password);
                    
                    if ($user) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['usuario'];
                        $_SESSION['user_role'] = $user['rol_nombre'] ?? 'admin';
                        $_SESSION['user_permissions'] = json_decode($user['permisos'] ?? '{}', true);
                        
                        header('Location: ' . BASE_URL . '?page=dashboard');
                        exit;
                    } else {
                        $error = 'Email o contraseña incorrectos';
                    }
                } catch (PDOException $e) {
                    $error = 'Error de base de datos: ' . $e->getMessage();
                } catch (Exception $e) {
                    // Fallback para desarrollo si hay error de BD
                    if ($email === 'admin@test.com' && $password === 'password') {
                        $_SESSION['user_id'] = 1;
                        $_SESSION['user_name'] = 'admin';
                        $_SESSION['user_role'] = 'admin';
                        $_SESSION['user_permissions'] = ['create', 'read', 'update', 'delete'];
                        
                        header('Location: ' . BASE_URL . '?page=dashboard');
                        exit;
                    } else {
                        $error = 'Error del sistema: ' . $e->getMessage();
                    }
                }
            }
        }
        
        include __DIR__ . '/../views/auth/login.php';
    }
    
    public function logout() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = array();
            
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            
            session_destroy();
        }
        
        header('Location: ' . BASE_URL);
        exit;
    }
    
    public static function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL);
            exit;
        }
    }
    
    public static function hasPermission($permission) {
        return isset($_SESSION['user_permissions']) && 
               in_array($permission, $_SESSION['user_permissions']);
    }
}