<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UsuarioRol.php';

class UsuarioRolController extends BaseController {
    
    public function __construct() {
        parent::__construct('UsuarioRol', 'roles');
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'nombre' => trim($_POST['nombre']),
                    'descripcion' => trim($_POST['descripcion'] ?? ''),
                    'permisos' => json_encode($_POST['permisos'] ?? [])
                ];
                
                if (empty($data['nombre'])) {
                    throw new Exception('El nombre es requerido');
                }
                
                $id = $this->model->create($data);
                $this->redirect('?success=created');
            } catch (Exception $e) {
                include __DIR__ . '/../views/roles/create.php';
                return;
            }
        }
        
        include __DIR__ . '/../views/roles/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'nombre' => trim($_POST['nombre']),
                    'descripcion' => trim($_POST['descripcion'] ?? ''),
                    'permisos' => json_encode($_POST['permisos'] ?? [])
                ];
                
                if (empty($data['nombre'])) {
                    throw new Exception('El nombre es requerido');
                }
                
                $this->model->update($id, $data);
                $this->redirect('?success=updated');
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                include __DIR__ . '/../views/roles/edit.php';
                return;
            }
        }
        
        $item = $this->model->getById($id);
        include __DIR__ . '/../views/roles/edit.php';
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=roles&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=roles&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=roles&error=delete_failed');
            exit;
        }
    }
    
    protected function validateInput($data) {
        return $data;
    }
}