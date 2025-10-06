<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/CategoriaEvento.php';

class CategoriaEventoController extends BaseController {
    
    public function __construct() {
        parent::__construct('CategoriaEvento', 'categorias-eventos');
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['nombre'])) {
            $errors[] = 'El nombre es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'nombre' => trim($data['nombre']),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'categoria_padre_id' => !empty($data['categoria_padre_id']) ? (int)$data['categoria_padre_id'] : null,
            'color' => $data['color'] ?? '#007bff',
            'icono' => trim($data['icono'] ?? ''),
            'estado' => isset($data['estado']) ? 1 : 0
        ];
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                header('Location: ' . BASE_URL . '?page=categorias-eventos&success=created');
                exit;
            } catch (Exception $e) {
                $this->loadFormData();
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->loadFormData();
        $this->render('create');
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                header('Location: ' . BASE_URL . '?page=categorias-eventos&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $this->loadFormData($id);
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=categorias-eventos&error=not_found');
            exit;
        }
        
        $this->loadFormData($id);
        $this->render('edit', compact('item'));
    }
    
    private function loadFormData($excludeId = null) {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        // Cargar categorías padre (solo las que no tienen padre y excluir la actual en edición)
        $sql = "SELECT * FROM categorias_eventos WHERE categoria_padre_id IS NULL";
        if ($excludeId) {
            $sql .= " AND id != ?"; 
            $stmt = $db->prepare($sql);
            $stmt->execute([$excludeId]);
        } else {
            $stmt = $db->prepare($sql);
            $stmt->execute();
        }
        
        $this->categorias_padre = $stmt->fetchAll();
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=categorias-eventos&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=categorias-eventos&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=categorias-eventos&error=delete_failed');
            exit;
        }
    }
}