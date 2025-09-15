<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Pais.php';

class PaisController extends BaseController {
    
    public function __construct() {
        parent::__construct('Pais', 'paises');
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                header('Location: ' . BASE_URL . '?page=paises&success=created');
                exit;
            } catch (Exception $e) {
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->render('create');
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                header('Location: ' . BASE_URL . '?page=paises&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=paises&error=not_found');
            exit;
        }
        
        $this->render('edit', compact('item'));
    }
    
    public function index() {
        try {
            $items = $this->model->getAll();
            $this->render('index', compact('items'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function search() {
        $search = $_GET['search'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        $limit = (int)($_GET['limit'] ?? 10);
        $offset = ($page - 1) * $limit;
        
        if ($search) {
            $items = $this->model->search($search, $limit, $offset);
            $total = $this->model->count($search);
        } else {
            $items = $this->model->getAll($limit, $offset);
            $total = $this->model->count();
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'data' => $items,
            'total' => $total,
            'page' => $page,
            'pages' => ceil($total / $limit)
        ]);
        exit;
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=paises&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=paises&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=paises&error=delete_failed');
            exit;
        }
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
            'codigo_iso' => strtoupper(trim($data['codigo_iso'] ?? ''))
        ];
    }
}