<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Ciudad.php';
require_once __DIR__ . '/../models/Pais.php';

class CiudadController extends BaseController {
    private $paisModel;
    
    public function __construct() {
        parent::__construct('Ciudad', 'ciudades');
        $this->paisModel = new Pais();
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                logMessage("Created ciudad with ID: $id");
                $this->redirect('?success=created');
            } catch (Exception $e) {
                $this->handleError($e);
                $this->renderForm('create', ['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->renderForm('create');
    }
    
    public function edit($id) {
        if (!$id) {
            $this->redirect('?error=missing_id');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                logMessage("Updated ciudad with ID: $id");
                $this->redirect('?success=updated');
            } catch (Exception $e) {
                $this->handleError($e);
                $ciudad = $this->model->getById($id);
                $this->renderForm('edit', ['error' => $e->getMessage(), 'ciudad' => $ciudad]);
                return;
            }
        }
        
        try {
            $ciudad = $this->model->getById($id);
            if (!$ciudad) {
                $this->redirect('?error=not_found');
                return;
            }
            $this->renderForm('edit', compact('ciudad'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    private function renderForm($view, $data = []) {
        $paises = $this->paisModel->getAll();
        $this->render($view, array_merge(compact('paises'), $data));
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['nombre'])) {
            $errors[] = 'El nombre es requerido';
        }
        
        if (empty($data['pais_id'])) {
            $errors[] = 'El país es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'nombre' => trim($data['nombre']),
            'pais_id' => (int)$data['pais_id'],
            'codigo_postal' => $data['codigo_postal'] ?? '',
            'latitud' => !empty($data['latitud']) ? (float)$data['latitud'] : null,
            'longitud' => !empty($data['longitud']) ? (float)$data['longitud'] : null
        ];
    }
}