<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController extends BaseController {
    
    public function __construct() {
        parent::__construct('Usuario', 'usuarios');
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                header('Location: ' . BASE_URL . '?page=usuarios&success=created');
                exit;
            } catch (Exception $e) {
                $roles = $this->getRoles();
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST, 'roles' => $roles]);
                return;
            }
        }
        
        $roles = $this->getRoles();
        $this->render('create', compact('roles'));
    }
    
    public function edit($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=usuarios&error=missing_id');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                header('Location: ' . BASE_URL . '?page=usuarios&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $roles = $this->getRoles();
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item, 'roles' => $roles]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=usuarios&error=not_found');
            exit;
        }
        
        $roles = $this->getRoles();
        $this->render('edit', compact('item', 'roles'));
    }
    
    private function getRoles() {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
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
        
        // Validar contraseña solo en creación
        if (empty($data['clave']) && !isset($_GET['id'])) {
            $errors[] = 'La contraseña es requerida';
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