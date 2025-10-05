<?php

require_once __DIR__ . '/../Utils/Response.php';
require_once __DIR__ . '/../Utils/Cache.php';

class CentroCulturalController {
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $ciudad_id = isset($_GET['ciudad_id']) ? (int)$_GET['ciudad_id'] : null;
        
        $offset = ($page - 1) * $limit;
        
        $where = "WHERE cc.estado = 1";
        $params = [];
        
        if ($ciudad_id) {
            $where .= " AND cc.ciudad_id = ?";
            $params[] = $ciudad_id;
        }
        
        $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre,
                       m.titulo as meta_titulo, m.descripcion as meta_descripcion, m.keywords as meta_keywords, m.slug as meta_slug
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                LEFT JOIN metatags m ON cc.id = m.entidad_id AND m.entidad_tipo = 'centro_cultural'
                $where
                ORDER BY cc.nombre
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en CentroCulturalController::index: " . $e->getMessage());
            Response::error('Error al obtener centros culturales');
            return;
        }
        
        // Contar total
        try {
            $countSql = "SELECT COUNT(*) FROM centros_culturales cc $where";
            $countStmt = $this->db->prepare($countSql);
            $countStmt->execute(array_slice($params, 0, -2));
            $total = $countStmt->fetchColumn();
        } catch (Exception $e) {
            $total = count($centros);
        }
        
        Response::success($centros, 'Centros culturales obtenidos exitosamente', [
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
            'total_items' => $total,
            'items_per_page' => $limit
        ]);
    }
    
    public function show($id) {
        $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre,
                       m.titulo as meta_titulo, m.descripcion as meta_descripcion, m.keywords as meta_keywords, m.slug as meta_slug
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                LEFT JOIN metatags m ON cc.id = m.entidad_id AND m.entidad_tipo = 'centro_cultural'
                WHERE cc.id = ? AND cc.estado = 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $centro = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en CentroCulturalController::show: " . $e->getMessage());
            Response::error('Error al obtener centro cultural');
            return;
        }
        
        if (!$centro) {
            Response::error('Centro cultural no encontrado', 404);
        }
        
        Response::success($centro);
    }
    
    public function destacados() {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $cacheKey = "centros_destacados_{$limit}";
        $centros = Cache::get($cacheKey);
        
        if ($centros === null) {
            $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                           pr.nombre as provincia_nombre, p.nombre as pais_nombre
                    FROM centros_culturales cc
                    LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                    LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                    LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                    LEFT JOIN paises p ON cc.pais_id = p.id
                    WHERE cc.destacado = 1 AND cc.estado = 1
                    ORDER BY cc.nombre
                    LIMIT ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit]);
            $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            Cache::set($cacheKey, $centros, CACHE_TTL_MEDIUM);
        }
        
        Response::success($centros, 'Centros culturales destacados obtenidos exitosamente');
    }
    
    public function destacadosPorPais($paisId) {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                WHERE cc.destacado = 1 AND cc.estado = 1 AND cc.pais_id = ?
                ORDER BY cc.nombre
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$paisId, $limit]);
        $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($centros);
    }
    
    public function porPais($paisId) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                WHERE cc.pais_id = ? AND cc.estado = 1
                ORDER BY cc.nombre
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$paisId, $limit, $offset]);
        $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($centros);
    }
    
    public function porProvincia($provinciaId) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                WHERE cc.provincia_id = ? AND cc.estado = 1
                ORDER BY cc.nombre
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$provinciaId, $limit, $offset]);
        $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($centros);
    }
    
    public function porCiudad($ciudadId) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                WHERE cc.ciudad_id = ? AND cc.estado = 1
                ORDER BY cc.nombre
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ciudadId, $limit, $offset]);
        $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($centros);
    }
}