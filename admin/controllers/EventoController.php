<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Evento.php';

class EventoController extends BaseController {
    
    public function __construct() {
        parent::__construct('Evento', 'eventos');
    }
    
    public function index() {
        $items = $this->model->getAll();
        include __DIR__ . '/../views/eventos/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                header('Location: ' . BASE_URL . '?page=eventos&success=created');
                exit;
            } catch (Exception $e) {
                $this->loadFormData();
                $error = $e->getMessage();
                $data = $_POST;
                include __DIR__ . '/../views/eventos/create.php';
                return;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/eventos/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                header('Location: ' . BASE_URL . '?page=eventos&success=updated');
                exit;
            } catch (Exception $e) {
                $evento = $this->model->getById($id);
                $this->loadFormData();
                $error = $e->getMessage();
                $item = $evento;
                include __DIR__ . '/../views/eventos/edit.php';
                return;
            }
        }
        
        $evento = $this->model->getById($id);
        if (!$evento) {
            header('Location: ' . BASE_URL . '?page=eventos&error=not_found');
            exit;
        }
        
        $this->loadFormData();
        $item = $evento;
        include __DIR__ . '/../views/eventos/edit.php';
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=eventos&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=eventos&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=eventos&error=delete_failed');
            exit;
        }
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['titulo'])) {
            $errors[] = 'El título es requerido';
        }
        
        if (empty($data['fecha_inicio'])) {
            $errors[] = 'La fecha de inicio es requerida';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'titulo' => trim($data['titulo']),
            'resumen' => trim($data['resumen'] ?? ''),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'imagen_destacada' => trim($data['imagen_destacada'] ?? ''),
            'fecha_inicio' => $data['fecha_inicio'] ?? null,
            'fecha_fin' => $data['fecha_fin'] ?? null,
            'es_recurrente' => isset($data['es_recurrente']) ? 1 : 0,
            'precio' => !empty($data['precio']) ? (float)$data['precio'] : 0.00,
            'capacidad_maxima' => !empty($data['capacidad_maxima']) ? (int)$data['capacidad_maxima'] : null,
            'estado' => isset($data['estado']) ? 1 : 0,
            'destacado' => isset($data['destacado']) ? 1 : 0,
            'centro_cultural_id' => !empty($data['centro_cultural_id']) ? (int)$data['centro_cultural_id'] : null,
            'categoria_id' => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            'ciudad_id' => !empty($data['ciudad_id']) ? (int)$data['ciudad_id'] : null,
            'provincia_id' => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'pais_id' => !empty($data['pais_id']) ? (int)$data['pais_id'] : null
        ];
    }
    
    private function loadFormData() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT * FROM categorias_eventos WHERE estado = 1 ORDER BY nombre");
        $this->categorias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM centros_culturales WHERE estado = 1 ORDER BY nombre");
        $this->centros = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $this->provincias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
    }
}