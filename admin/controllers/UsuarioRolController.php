<?php

class UsuarioRolController {
    private $rol;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->rol = new UsuarioRol();
    }
    
    public function index() {
        $roles = $this->rol->findAll();
        include __DIR__ . '/../views/roles/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $permisos = $_POST['permisos'] ?? [];
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'permisos' => json_encode($permisos)
            ];
            
            if ($this->rol->create($data)) {
                header('Location: ' . BASE_URL . 'roles?success=created');
                exit;
            }
        }
        
        include __DIR__ . '/../views/roles/create.php';
    }
    
    public function edit($id) {
        $rol = $this->rol->findById($id);
        if (!$rol) {
            header('Location: ' . BASE_URL . 'roles?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $permisos = $_POST['permisos'] ?? [];
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'permisos' => json_encode($permisos)
            ];
            
            if ($this->rol->update($id, $data)) {
                header('Location: ' . BASE_URL . 'roles?success=updated');
                exit;
            }
        }
        
        include __DIR__ . '/../views/roles/edit.php';
    }
    
    public function delete($id) {
        if ($this->rol->delete($id)) {
            header('Location: ' . BASE_URL . 'roles?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'roles?error=delete_failed');
        }
        exit;
    }
}