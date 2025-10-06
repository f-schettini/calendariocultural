<?php

require_once __DIR__ . '/../Models/EventoModel.php';
require_once __DIR__ . '/../Utils/Response.php';
require_once __DIR__ . '/../Utils/Validator.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';


class EventoController {
    
    private $eventoModel;
    
    public function __construct() {
        $this->eventoModel = new EventoModel();
    }
    
    public function index() {
        try {
            $limit = min((int)($_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT), PAGINATION_MAX_LIMIT);
            $page = max(1, (int)($_GET['page'] ?? 1));
            $offset = ($page - 1) * $limit;
            
            $filters = [];
            if (isset($_GET['categoria_id'])) $filters['e.categoria_id'] = $_GET['categoria_id'];
            if (isset($_GET['ciudad_id'])) $filters['e.ciudad_id'] = $_GET['ciudad_id'];
            if (isset($_GET['pais_id'])) $filters['e.pais_id'] = $_GET['pais_id'];
            if (isset($_GET['estado'])) $filters['e.estado'] = $_GET['estado'];
            
            // Debug para verificar parámetros
            if (isset($_GET['debug'])) {
                error_log("EventoController::index - Params: limit=$limit, page=$page, offset=$offset");
                error_log("EventoController::index - Filters: " . json_encode($filters));
            }
            
            $eventos = $this->eventoModel->findAllWithDetails($limit, $offset, $filters);
            $total = $this->eventoModel->countWithFilters($filters);
            
            // Debug para verificar resultados
            if (isset($_GET['debug'])) {
                error_log("EventoController::index - Found " . count($eventos) . " eventos, total: $total");
            }
            
            $pagination = [
                'current_page' => $page,
                'total_pages' => ceil($total / $limit),
                'total_items' => $total,
                'items_per_page' => $limit
            ];
            
            Response::success($eventos, 'Eventos obtenidos exitosamente', $pagination);
            
        } catch (Exception $e) {
            error_log("Error en index eventos: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            Response::error('Error al obtener eventos: ' . $e->getMessage());
        }
    }
    
    public function show($id) {
        try {
            $evento = $this->eventoModel->findByIdWithDetails($id);
            
            if (!$evento) {
                Response::notFound('Evento no encontrado');
            }
            
            // Obtener imágenes del evento
            $evento['imagenes'] = $this->eventoModel->getEventImages($id);
            
            // Obtener datos de recurrencia si aplica
            if ($evento['tipo_fecha'] === 'recurrente') {
                $evento['recurrencia'] = $this->eventoModel->getRecurrenceData($id);
            }
            
            Response::success($evento, 'Evento obtenido exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en show evento: " . $e->getMessage());
            Response::error('Error al obtener evento');
        }
    }
    
    public function destacados() {
        try {
            $limit = min((int)($_GET['limit'] ?? 10), 50);
            $eventos = $this->eventoModel->findDestacados($limit);
            
            Response::success($eventos, 'Eventos destacados obtenidos exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en eventos destacados: " . $e->getMessage());
            Response::error('Error al obtener eventos destacados');
        }
    }
    
    public function porCiudad($ciudadId) {
        try {
            $limit = min((int)($_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT), PAGINATION_MAX_LIMIT);
            $page = max(1, (int)($_GET['page'] ?? 1));
            $offset = ($page - 1) * $limit;
            
            $eventos = $this->eventoModel->findByCiudad($ciudadId, $limit, $offset);
            $total = $this->eventoModel->countWithFilters(['e.ciudad_id' => $ciudadId, 'e.estado' => 1]);
            
            $pagination = [
                'current_page' => $page,
                'total_pages' => ceil($total / $limit),
                'total_items' => $total,
                'items_per_page' => $limit
            ];
            
            Response::success($eventos, 'Eventos por ciudad obtenidos exitosamente', $pagination);
            
        } catch (Exception $e) {
            error_log("Error en eventos por ciudad: " . $e->getMessage());
            Response::error('Error al obtener eventos por ciudad');
        }
    }
    
    public function porPais($paisId) {
        try {
            $limit = min((int)($_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT), PAGINATION_MAX_LIMIT);
            $page = max(1, (int)($_GET['page'] ?? 1));
            $offset = ($page - 1) * $limit;
            
            $eventos = $this->eventoModel->findByPais($paisId, $limit, $offset);
            $total = $this->eventoModel->countWithFilters(['e.pais_id' => $paisId, 'e.estado' => 1]);
            
            $pagination = [
                'current_page' => $page,
                'total_pages' => ceil($total / $limit),
                'total_items' => $total,
                'items_per_page' => $limit
            ];
            
            Response::success($eventos, 'Eventos por país obtenidos exitosamente', $pagination);
            
        } catch (Exception $e) {
            error_log("Error en eventos por país: " . $e->getMessage());
            Response::error('Error al obtener eventos por país');
        }
    }
    
    public function porProvincia($provinciaId) {
        try {
            $limit = min((int)($_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT), PAGINATION_MAX_LIMIT);
            $page = max(1, (int)($_GET['page'] ?? 1));
            $offset = ($page - 1) * $limit;
            
            $eventos = $this->eventoModel->findByProvincia($provinciaId, $limit, $offset);
            $total = $this->eventoModel->countWithFilters(['e.provincia_id' => $provinciaId, 'e.estado' => 1]);
            
            $pagination = [
                'current_page' => $page,
                'total_pages' => ceil($total / $limit),
                'total_items' => $total,
                'items_per_page' => $limit
            ];
            
            Response::success($eventos, 'Eventos por provincia obtenidos exitosamente', $pagination);
            
        } catch (Exception $e) {
            error_log("Error en eventos por provincia: " . $e->getMessage());
            Response::error('Error al obtener eventos por provincia');
        }
    }
    
    public function search() {
        try {
            $searchTerm = $_GET['q'] ?? '';
            
            if (empty(trim($searchTerm))) {
                Response::badRequest('Término de búsqueda requerido');
            }
            
            $limit = min((int)($_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT), PAGINATION_MAX_LIMIT);
            $page = max(1, (int)($_GET['page'] ?? 1));
            $offset = ($page - 1) * $limit;
            
            $eventos = $this->eventoModel->search($searchTerm, $limit, $offset);
            
            Response::success($eventos, 'Búsqueda completada exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en búsqueda de eventos: " . $e->getMessage());
            Response::error('Error en la búsqueda');
        }
    }
    
    public function create() {
        try {
            $user = AuthMiddleware::checkPermission('create');
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                Response::badRequest('Datos JSON inválidos');
            }
            
            $errors = Validator::validateEventData($input);
            if (!empty($errors)) {
                Response::badRequest(implode(', ', $errors));
            }
            
            // Sanitizar datos
            $data = [
                'titulo' => Validator::sanitizeString($input['titulo']),
                'resumen' => isset($input['resumen']) ? Validator::sanitizeString($input['resumen']) : null,
                'descripcion' => isset($input['descripcion']) ? Validator::sanitizeString($input['descripcion']) : null,
                'fecha_inicio' => $input['fecha_inicio'],
                'fecha_fin' => $input['fecha_fin'] ?? null,
                'tipo_fecha' => $input['tipo_fecha'] ?? 'unico',
                'dias_semana' => isset($input['dias_semana']) ? json_encode($input['dias_semana']) : null,
                'hora_inicio_recurrente' => $input['hora_inicio_recurrente'] ?? null,
                'hora_fin_recurrente' => $input['hora_fin_recurrente'] ?? null,
                'fecha_inicio_recurrente' => $input['fecha_inicio_recurrente'] ?? null,
                'fecha_fin_recurrente' => $input['fecha_fin_recurrente'] ?? null,
                'precio' => isset($input['precio']) ? $input['precio'] : null,
                'imagen_destacada' => $input['imagen_destacada'] ?? null,
                'destacado' => isset($input['destacado']) ? (bool)$input['destacado'] : false,
                'centro_cultural_id' => $input['centro_cultural_id'] ?? null,
                'categoria_id' => isset($input['categoria_id']) ? (int)$input['categoria_id'] : null,
                'ciudad_id' => isset($input['ciudad_id']) ? (int)$input['ciudad_id'] : null,
                'provincia_id' => isset($input['provincia_id']) ? (int)$input['provincia_id'] : null,
                'pais_id' => isset($input['pais_id']) ? (int)$input['pais_id'] : null
            ];
            
            $eventoId = $this->eventoModel->create($data);
            
            if (!$eventoId) {
                Response::error('Error al crear el evento');
            }
            
            if (function_exists('autoClearCache')) {
                autoClearCache('create');
            }
            
            $evento = $this->eventoModel->findByIdWithDetails($eventoId);
            
            Response::created($evento, 'Evento creado exitosamente');
            
        } catch (Exception $e) {
            error_log("Error al crear evento: " . $e->getMessage());
            Response::error('Error al crear evento');
        }
    }
    
    public function update($id) {
        try {
            $user = AuthMiddleware::checkPermission('update');
            
            $evento = $this->eventoModel->findById($id);
            if (!$evento) {
                Response::notFound('Evento no encontrado');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                Response::badRequest('Datos JSON inválidos');
            }
            
            $errors = Validator::validateEventData($input);
            if (!empty($errors)) {
                Response::badRequest(implode(', ', $errors));
            }
            
            $data = [
                'titulo' => Validator::sanitizeString($input['titulo']),
                'resumen' => isset($input['resumen']) ? Validator::sanitizeString($input['resumen']) : null,
                'descripcion' => isset($input['descripcion']) ? Validator::sanitizeString($input['descripcion']) : null,
                'fecha_inicio' => $input['fecha_inicio'],
                'fecha_fin' => $input['fecha_fin'] ?? null,
                'tipo_fecha' => $input['tipo_fecha'] ?? 'unico',
                'dias_semana' => isset($input['dias_semana']) ? json_encode($input['dias_semana']) : null,
                'hora_inicio_recurrente' => $input['hora_inicio_recurrente'] ?? null,
                'hora_fin_recurrente' => $input['hora_fin_recurrente'] ?? null,
                'fecha_inicio_recurrente' => $input['fecha_inicio_recurrente'] ?? null,
                'fecha_fin_recurrente' => $input['fecha_fin_recurrente'] ?? null,
                'precio' => isset($input['precio']) ? $input['precio'] : null,
                'imagen_destacada' => $input['imagen_destacada'] ?? null,
                'destacado' => isset($input['destacado']) ? (bool)$input['destacado'] : false,
                'centro_cultural_id' => $input['centro_cultural_id'] ?? null,
                'categoria_id' => isset($input['categoria_id']) ? (int)$input['categoria_id'] : null,
                'ciudad_id' => isset($input['ciudad_id']) ? (int)$input['ciudad_id'] : null,
                'provincia_id' => isset($input['provincia_id']) ? (int)$input['provincia_id'] : null,
                'pais_id' => isset($input['pais_id']) ? (int)$input['pais_id'] : null
            ];
            
            $success = $this->eventoModel->update($id, $data);
            
            if (!$success) {
                Response::error('Error al actualizar el evento');
            }
            
            if (function_exists('autoClearCache')) {
                autoClearCache('update');
            }
            
            $eventoActualizado = $this->eventoModel->findByIdWithDetails($id);
            
            Response::success($eventoActualizado, 'Evento actualizado exitosamente');
            
        } catch (Exception $e) {
            error_log("Error al actualizar evento: " . $e->getMessage());
            Response::error('Error al actualizar evento');
        }
    }
    
    public function delete($id) {
        try {
            $user = AuthMiddleware::checkPermission('delete');
            
            $evento = $this->eventoModel->findById($id);
            if (!$evento) {
                Response::notFound('Evento no encontrado');
            }
            
            $success = $this->eventoModel->delete($id);
            
            if (!$success) {
                Response::error('Error al eliminar el evento');
            }
            
            if (function_exists('autoClearCache')) {
                autoClearCache('delete');
            }
            
            Response::success(null, 'Evento eliminado exitosamente');
            
        } catch (Exception $e) {
            error_log("Error al eliminar evento: " . $e->getMessage());
            Response::error('Error al eliminar evento');
        }
    }
    
    public function bySlug($slug) {
        try {
            $evento = $this->eventoModel->findBySlug($slug);
            
            if (!$evento) {
                Response::notFound('Evento no encontrado');
            }
            
            $evento['imagenes'] = $this->eventoModel->getEventImages($evento['id']);
            
            if ($evento['tipo_fecha'] === 'recurrente') {
                $evento['recurrencia'] = $this->eventoModel->getRecurrenceData($evento['id']);
            }
            
            Response::success($evento, 'Evento obtenido exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en show evento por slug: " . $e->getMessage());
            Response::error('Error al obtener evento');
        }
    }
    
    public function recurrentes() {
        try {
            $limit = min((int)($_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT), PAGINATION_MAX_LIMIT);
            $page = max(1, (int)($_GET['page'] ?? 1));
            $offset = ($page - 1) * $limit;
            
            $eventos = $this->eventoModel->findRecurrentEvents($limit, $offset);
            $total = $this->eventoModel->countWithFilters(['e.tipo_fecha' => 'recurrente', 'e.estado' => 1]);
            
            $pagination = [
                'current_page' => $page,
                'total_pages' => ceil($total / $limit),
                'total_items' => $total,
                'items_per_page' => $limit
            ];
            
            Response::success($eventos, 'Eventos recurrentes obtenidos exitosamente', $pagination);
            
        } catch (Exception $e) {
            error_log("Error en eventos recurrentes: " . $e->getMessage());
            Response::error('Error al obtener eventos recurrentes');
        }
    }
}