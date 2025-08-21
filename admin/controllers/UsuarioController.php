<?php

class UsuarioController {
    private $usuario;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->usuario = new Usuario();
    }
    
    public function index() {
        $usuarios = $this->usuario->findAllWithRoles();
        include __DIR__ . '/../views/usuarios/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'usuario' => $_POST['usuario'],
                'email' => $_POST['email'],
                'clave' => password_hash($_POST['clave'], PASSWORD_DEFAULT),
                'usuarios_roles_id' => $_POST['usuarios_roles_id'],
                'estado' => isset($_POST['estado']) ? 1 : 0
            ];
            
            if ($this->usuario->create($data)) {
                header('Location: ' . BASE_URL . 'usuarios?success=created');
                exit;
            }
        }
        
        $this->loadRoles();
        include __DIR__ . '/../views/usuarios/create.php';
    }
    
    public function edit($id) {
        $usuario = $this->usuario->findById($id);
        if (!$usuario) {
            header('Location: ' . BASE_URL . 'usuarios?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'usuario' => $_POST['usuario'],
                'email' => $_POST['email'],
                'usuarios_roles_id' => $_POST['usuarios_roles_id'],
                'estado' => isset($_POST['estado']) ? 1 : 0
            ];
            
            if (!empty($_POST['clave'])) {
                $data['clave'] = password_hash($_POST['clave'], PASSWORD_DEFAULT);
            }
            
            if ($this->usuario->update($id, $data)) {
                header('Location: ' . BASE_URL . 'usuarios?success=updated');
                exit;
            }
        }
        
        $this->loadRoles();
        include __DIR__ . '/../views/usuarios/edit.php';
    }
    
    public function delete($id) {
        if ($this->usuario->delete($id)) {
            header('Location: ' . BASE_URL . 'usuarios?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'usuarios?error=delete_failed');
        }
        exit;
    }
    
    private function loadRoles() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM usuarios_roles ORDER BY nombre");
        $this->roles = $stmt->fetchAll();
    }
}