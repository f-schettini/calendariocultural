<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Evento.php';
require_once __DIR__ . '/../models/Metatag.php';

class EventoController extends BaseController {
    
    public function __construct() {
        parent::__construct('Evento', 'eventos');
    }
    
    public function index() {
        $items = $this->model->getAllWithRelations();
        include __DIR__ . '/../views/eventos/index.php';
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
                $metatagModel->createOrUpdate('evento', $id, $metatagData);
                
                autoClearCache('create');
                header('Location: ' . BASE_URL . '?page=eventos&success=created');
                exit;
            } catch (Exception $e) {
                $this->loadFormData();
                $error = $e->getMessage();
                $data = $_POST;
                $metatags = $_POST; // Para mantener los datos del formulario
                include __DIR__ . '/../views/eventos/create.php';
                return;
            }
        }
        
        $this->loadFormData();
        $metatags = []; // Metatags vacíos para nuevo evento
        
        // Pasar datos a la vista
        $categorias = $this->categorias ?? [];
        $centros = $this->centros ?? [];
        $paises = $this->paises ?? [];
        $provincias = $this->provincias ?? [];
        $ciudades = $this->ciudades ?? [];
        
        include __DIR__ . '/../views/eventos/create.php';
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
                $metatagModel->createOrUpdate('evento', $id, $metatagData);
                
                autoClearCache('update');
                header('Location: ' . BASE_URL . '?page=eventos&success=updated');
                exit;
            } catch (Exception $e) {
                $evento = $this->model->getById($id);
                $this->loadFormData();
                $metatagModel = new Metatag();
                $metatags = $metatagModel->getByEntidad('evento', $id) ?: [];
                $error = $e->getMessage();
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
        $metatagModel = new Metatag();
        $metatags = $metatagModel->getByEntidad('evento', $id) ?: [];
        include __DIR__ . '/../views/eventos/edit.php';
    }
    
    public function duplicate($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=eventos&error=missing_id');
            exit;
        }
        
        try {
            $evento = $this->model->getById($id);
            if (!$evento) {
                header('Location: ' . BASE_URL . '?page=eventos&error=not_found');
                exit;
            }
            
            // Preparar datos para duplicar
            $data = $evento;
            unset($data['id']);
            $data['titulo'] = 'Copia de ' . $data['titulo'];
            $data['estado'] = 0; // Inactivo por defecto
            
            $newId = $this->model->create($data);
            
            // Duplicar metatags si existen
            $metatagModel = new Metatag();
            $metatags = $metatagModel->getByEntidad('evento', $id);
            if ($metatags) {
                $metatagData = [
                    'titulo' => 'Copia de ' . ($metatags['titulo'] ?? ''),
                    'descripcion' => $metatags['descripcion'] ?? null,
                    'keywords' => $metatags['keywords'] ?? null,
                    'slug' => null // Se generará automáticamente
                ];
                $metatagModel->createOrUpdate('evento', $newId, $metatagData);
            }
            
            autoClearCache('create');
            header('Location: ' . BASE_URL . '?page=eventos&action=edit&id=' . $newId . '&success=duplicated');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=eventos&error=duplicate_failed');
            exit;
        }
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=eventos&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            autoClearCache('delete');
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
        
        if (empty($data['categoria_id'])) {
            $errors[] = 'La categoría es requerida';
        }
        
        $tipoFecha = $data['tipo_fecha'] ?? 'unico';
        
        if ($tipoFecha === 'unico') {
            if (empty($data['fecha_inicio'])) {
                $errors[] = 'La fecha de inicio es requerida';
            }
        } else {
            // Para eventos recurrentes, usar fecha_inicio y fecha_fin como período
            if (empty($data['fecha_inicio']) || empty($data['fecha_fin'])) {
                $errors[] = 'Las fechas de inicio y fin del período son requeridas para eventos recurrentes';
            }
            if (empty($data['dias_semana'])) {
                $errors[] = 'Debe seleccionar al menos un día de la semana';
            }
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        $result = [
            'titulo' => trim($data['titulo']),
            'resumen' => trim($data['resumen'] ?? ''),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'imagen_destacada' => trim($data['imagen_destacada'] ?? ''),
            'precio' => trim($data['precio'] ?? ''),
            'estado' => isset($data['estado']) ? 1 : 0,
            'destacado' => isset($data['destacado']) ? 1 : 0,
            'centro_cultural_id' => !empty($data['centro_cultural_id']) ? (int)$data['centro_cultural_id'] : null,
            'categoria_id' => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            'ciudad_id' => !empty($data['ciudad_id']) ? (int)$data['ciudad_id'] : null,
            'provincia_id' => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'pais_id' => !empty($data['pais_id']) ? (int)$data['pais_id'] : null,
            'tipo_fecha' => $tipoFecha
        ];
        
        if ($tipoFecha === 'unico') {
            $fechaInicio = $data['fecha_inicio'] ?? null;
            $horaInicio = $data['hora_inicio'] ?? '00:00';
            $fechaFin = $data['fecha_fin'] ?? $fechaInicio;
            $horaFin = $data['hora_fin'] ?? '23:59';
            
            $result['fecha_inicio'] = $fechaInicio ? $fechaInicio . ' ' . $horaInicio . ':00' : null;
            $result['fecha_fin'] = $fechaFin ? $fechaFin . ' ' . $horaFin . ':00' : null;
            $result['es_recurrente'] = 0;
        } else {
            $result['dias_semana'] = json_encode($data['dias_semana']);
            $result['hora_inicio_recurrente'] = $data['hora_inicio'] ?? null;
            $result['hora_fin_recurrente'] = $data['hora_fin'] ?? null;
            $result['fecha_inicio_recurrente'] = $data['fecha_inicio'];
            $result['fecha_fin_recurrente'] = $data['fecha_fin'];
            $result['es_recurrente'] = 1;
            
            // Para eventos recurrentes, usar las fechas del período
            $horaInicio = $data['hora_inicio'] ?? '00:00';
            $horaFin = $data['hora_fin'] ?? '23:59';
            $result['fecha_inicio'] = $data['fecha_inicio'] . ' ' . $horaInicio . ':00';
            $result['fecha_fin'] = $data['fecha_fin'] . ' ' . $horaFin . ':00';
        }
        
        return $result;
    }
    
    private function loadFormData() {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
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