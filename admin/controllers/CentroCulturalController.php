<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/CentroCultural.php';

class CentroCulturalController extends BaseController {
    
    public function __construct() {
        parent::__construct('CentroCultural', 'centros');
    }
    
    public function index() {
        $items = $this->model->getAll();
        include __DIR__ . '/../views/centros/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                autoClearCache('create');
                header('Location: ' . BASE_URL . '?page=centros&success=created');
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
                autoClearCache('update');
                header('Location: ' . BASE_URL . '?page=centros&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $this->loadFormData();
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=centros&error=not_found');
            exit;
        }
        
        $this->loadFormData();
        $this->render('edit', compact('item'));
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=centros&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            autoClearCache('delete');
            header('Location: ' . BASE_URL . '?page=centros&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=centros&error=delete_failed');
            exit;
        }
    }
    
    private function loadFormData() {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->query("SELECT * FROM tipos_centros ORDER BY nombre");
        $this->tipos_centros = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $this->provincias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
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
            'resumen' => trim($data['resumen'] ?? ''),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'direccion' => trim($data['direccion'] ?? ''),
            'telefono' => trim($data['telefono'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'sitio_web' => trim($data['sitio_web'] ?? ''),
            'latitud' => !empty($data['latitud']) ? (float)$data['latitud'] : null,
            'longitud' => !empty($data['longitud']) ? (float)$data['longitud'] : null,
            'logo' => trim($data['logo'] ?? ''),
            'tipo_centro_id' => !empty($data['tipo_centro_id']) ? (int)$data['tipo_centro_id'] : null,
            'ciudad_id' => !empty($data['ciudad_id']) ? (int)$data['ciudad_id'] : null,
            'provincia_id' => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'pais_id' => !empty($data['pais_id']) ? (int)$data['pais_id'] : null,
            'estado' => isset($data['estado']) ? 1 : 0,
            'destacado' => isset($data['destacado']) ? 1 : 0
        ];
    }
}