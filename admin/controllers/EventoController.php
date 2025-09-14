<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Evento.php';
require_once __DIR__ . '/../models/CategoriaEvento.php';
require_once __DIR__ . '/../models/Ciudad.php';
require_once __DIR__ . '/../models/CentroCultural.php';
require_once __DIR__ . '/../models/Organizador.php';

class EventoController extends BaseController {
    private $categoriaModel;
    private $ciudadModel;
    private $centroModel;
    private $organizadorModel;
    
    public function __construct() {
        parent::__construct('Evento', 'eventos');
        $this->categoriaModel = new CategoriaEvento();
        $this->ciudadModel = new Ciudad();
        $this->centroModel = new CentroCultural();
        $this->organizadorModel = new Organizador();
    }
    
    public function index() {
        try {
            $eventos = $this->model->getAllWithRelations();
            $this->render('index', compact('eventos'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                
                // Manejar subida de imagen
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
                    $data['imagen_url'] = $this->uploadImage($_FILES['imagen']);
                }
                
                $id = $this->model->create($data);
                logMessage("Created evento with ID: $id");
                $this->redirect('?success=created');
            } catch (Exception $e) {
                $this->handleError($e);
                $this->renderCreateForm(['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->renderCreateForm();
    }
    
    public function edit($id) {
        if (!$id) {
            $this->redirect('?error=missing_id');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                
                // Manejar subida de imagen
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
                    $data['imagen_url'] = $this->uploadImage($_FILES['imagen']);
                }
                
                $this->model->update($id, $data);
                logMessage("Updated evento with ID: $id");
                $this->redirect('?success=updated');
            } catch (Exception $e) {
                $this->handleError($e);
                $evento = $this->model->getById($id);
                $this->renderEditForm(['error' => $e->getMessage(), 'evento' => $evento]);
                return;
            }
        }
        
        try {
            $evento = $this->model->getById($id);
            if (!$evento) {
                $this->redirect('?error=not_found');
                return;
            }
            $this->renderEditForm(compact('evento'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    private function renderCreateForm($data = []) {
        $categorias = $this->categoriaModel->getAll();
        $ciudades = $this->ciudadModel->getAll();
        $centros = $this->centroModel->getAll();
        $organizadores = $this->organizadorModel->getAll();
        
        $this->render('create', array_merge(compact('categorias', 'ciudades', 'centros', 'organizadores'), $data));
    }
    
    private function renderEditForm($data = []) {
        $categorias = $this->categoriaModel->getAll();
        $ciudades = $this->ciudadModel->getAll();
        $centros = $this->centroModel->getAll();
        $organizadores = $this->organizadorModel->getAll();
        
        $this->render('edit', array_merge(compact('categorias', 'ciudades', 'centros', 'organizadores'), $data));
    }
    
    private function uploadImage($file) {
        $uploadDir = __DIR__ . '/../../uploads/eventos/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception('Tipo de archivo no permitido');
        }
        
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            throw new Exception('El archivo es demasiado grande');
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('evento_') . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception('Error al subir el archivo');
        }
        
        return 'uploads/eventos/' . $filename;
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['titulo'])) {
            $errors[] = 'El título es requerido';
        }
        
        if (empty($data['descripcion'])) {
            $errors[] = 'La descripción es requerida';
        }
        
        if (empty($data['fecha_inicio'])) {
            $errors[] = 'La fecha de inicio es requerida';
        }
        
        if (empty($data['categoria_evento_id'])) {
            $errors[] = 'La categoría es requerida';
        }
        
        if (empty($data['ciudad_id'])) {
            $errors[] = 'La ciudad es requerida';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'titulo' => trim($data['titulo']),
            'descripcion' => trim($data['descripcion']),
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'] ?: null,
            'hora_inicio' => $data['hora_inicio'] ?: null,
            'hora_fin' => $data['hora_fin'] ?: null,
            'categoria_evento_id' => (int)$data['categoria_evento_id'],
            'ciudad_id' => (int)$data['ciudad_id'],
            'centro_cultural_id' => !empty($data['centro_cultural_id']) ? (int)$data['centro_cultural_id'] : null,
            'organizador_id' => !empty($data['organizador_id']) ? (int)$data['organizador_id'] : null,
            'direccion' => trim($data['direccion'] ?? ''),
            'precio' => !empty($data['precio']) ? (float)$data['precio'] : null,
            'capacidad_maxima' => !empty($data['capacidad_maxima']) ? (int)$data['capacidad_maxima'] : null,
            'estado' => isset($data['estado']) ? 1 : 0,
            'destacado' => isset($data['destacado']) ? 1 : 0,
            'tags' => $data['tags'] ?? '',
            'url_externa' => $data['url_externa'] ?? '',
            'contacto_email' => $data['contacto_email'] ?? '',
            'contacto_telefono' => $data['contacto_telefono'] ?? ''
        ];
    }
}