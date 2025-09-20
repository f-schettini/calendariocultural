<?php
require_once __DIR__ . '/../models/Metatag.php';

class CentroController extends BaseController {
    protected $modelName = 'CentroCultural';
    protected $viewPath = 'centros';
    
    public function __construct() {
        parent::__construct('CentroCultural', 'centros');
    }
    
    protected function getValidationRules() {
        return [
            'nombre' => ['required', 'max:255']
        ];
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                
                // Guardar metatags
                $metatagModel = new Metatag();
                $metatagData = [
                    'titulo' => $_POST['meta_titulo'] ?? null,
                    'descripcion' => $_POST['meta_descripcion'] ?? null,
                    'keywords' => $_POST['meta_keywords'] ?? null,
                    'slug' => $_POST['meta_slug'] ?? null
                ];
                $metatagModel->createOrUpdate('centro_cultural', $id, $metatagData);
                
                header('Location: ' . BASE_URL . '?page=centros&success=created');
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
                $data = $_POST;
                $metatags = $_POST;
                include __DIR__ . '/../views/centros/create.php';
                return;
            }
        }
        
        $metatags = [];
        include __DIR__ . '/../views/centros/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                
                // Actualizar metatags
                $metatagModel = new Metatag();
                $metatagData = [
                    'titulo' => $_POST['meta_titulo'] ?? null,
                    'descripcion' => $_POST['meta_descripcion'] ?? null,
                    'keywords' => $_POST['meta_keywords'] ?? null,
                    'slug' => $_POST['meta_slug'] ?? null
                ];
                $metatagModel->createOrUpdate('centro_cultural', $id, $metatagData);
                
                header('Location: ' . BASE_URL . '?page=centros&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $metatagModel = new Metatag();
                $metatags = $metatagModel->getByEntidad('centro_cultural', $id) ?: [];
                $error = $e->getMessage();
                include __DIR__ . '/../views/centros/edit.php';
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=centros&error=not_found');
            exit;
        }
        
        $metatagModel = new Metatag();
        $metatags = $metatagModel->getByEntidad('centro_cultural', $id) ?: [];
        include __DIR__ . '/../views/centros/edit.php';
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['nombre'])) {
            $errors[] = 'El nombre es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return $data;
    }
}