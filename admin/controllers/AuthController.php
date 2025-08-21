<?php

class AuthController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $usuario = new Usuario();
            $user = $usuario->authenticate($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['usuario'];
                $_SESSION['user_role'] = $user['rol_nombre'];
                $_SESSION['user_permissions'] = json_decode($user['permisos'], true);
                
                header('Location: ' . BASE_URL . 'dashboard');
                exit;
            } else {
                $error = 'Credenciales inválidas';
            }
        }
        
        include __DIR__ . '/../views/auth/login.php';
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . 'login');
        exit;
    }
    
    public static function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }
    
    public static function hasPermission($permission) {
        return isset($_SESSION['user_permissions']) && 
               in_array($permission, $_SESSION['user_permissions']);
    }
}