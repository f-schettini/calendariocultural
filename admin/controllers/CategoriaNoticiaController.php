<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/CategoriaNoticia.php';

class CategoriaNoticiaController extends BaseController {
    
    public function __construct() {
        parent::__construct('CategoriaNoticia', 'categorias-noticias');
    }
    
    public function index() {
        try {
            $items = $this->model->getAll();
            $this->render('index', compact('items'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                header('Location: ' . BASE_URL . '?page=categorias-noticias&success=created');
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
                header('Location: ' . BASE_URL . '?page=categorias-noticias&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=categorias-noticias&error=not_found');
            exit;
        }
        
        $this->render('edit', compact('item'));
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=categorias-noticias&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=categorias-noticias&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=categorias-noticias&error=delete_failed');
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
            'descripcion' => trim($data['descripcion'] ?? ''),
            'color' => $data['color'] ?? '#007bff'
        ];
    }
}