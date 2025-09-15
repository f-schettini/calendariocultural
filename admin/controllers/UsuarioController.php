<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController extends BaseController {
    
    public function __construct() {
        parent::__construct('Usuario', 'usuarios');
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateInput($_POST);
            $this->model->update($id, $data);
            header('Location: ' . BASE_URL . '?page=usuarios&success=updated');
            exit;
        }
        
        $item = $this->model->findById($id);
        $roles = $this->getRoles();
        include __DIR__ . '/../views/usuarios/edit.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateInput($_POST);
            $this->model->create($data);
            header('Location: ' . BASE_URL . '?page=usuarios&success=created');
            exit;
        }
        
        $roles = $this->getRoles();
        include __DIR__ . '/../views/usuarios/create.php';
    }
    
    private function getRoles() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM usuarios_roles ORDER BY nombre");
        return $stmt->fetchAll();
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['usuario'])) {
            $errors[] = 'El nombre de usuario es requerido';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'El email es requerido';
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no es válido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        $result = [
            'usuario' => trim($data['usuario']),
            'email' => trim($data['email']),
            'usuarios_roles_id' => $data['usuarios_roles_id'] ?? 1,
            'estado' => isset($data['estado']) ? 1 : 0
        ];
        
        if (!empty($data['clave'])) {
            $result['clave'] = password_hash($data['clave'], PASSWORD_DEFAULT);
        }
        
        return $result;
    }
}