<?php

require_once __DIR__ . '/../Models/BaseModel.php';
require_once __DIR__ . '/../Utils/Response.php';

class GeografiaController {
    
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function paises() {
        try {
            $cacheKey = 'paises_all';
            $paises = Cache::get($cacheKey);
            
            if ($paises === null) {
                $query = "SELECT * FROM paises ORDER BY nombre ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute();
                
                $paises = $stmt->fetchAll();
                Cache::set($cacheKey, $paises, CACHE_TTL_LONG);
            }
            
            Response::success($paises, 'Países obtenidos exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en paises: " . $e->getMessage());
            Response::error('Error al obtener países');
        }
    }
    
    public function provincias($paisId) {
        try {
            $cacheKey = "provincias_pais_{$paisId}";
            $provincias = Cache::get($cacheKey);
            
            if ($provincias === null) {
                $query = "SELECT * FROM provincias WHERE pais_id = ? ORDER BY nombre ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute([$paisId]);
                
                $provincias = $stmt->fetchAll();
                Cache::set($cacheKey, $provincias, CACHE_TTL_LONG);
            }
            
            Response::success($provincias, 'Provincias obtenidas exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en provincias: " . $e->getMessage());
            Response::error('Error al obtener provincias');
        }
    }
    
    public function ciudades($provinciaId) {
        try {
            $cacheKey = "ciudades_provincia_{$provinciaId}";
            $ciudades = Cache::get($cacheKey);
            
            if ($ciudades === null) {
                $query = "SELECT * FROM ciudades WHERE provincia_id = ? ORDER BY nombre ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute([$provinciaId]);
                
                $ciudades = $stmt->fetchAll();
                Cache::set($cacheKey, $ciudades, CACHE_TTL_LONG);
            }
            
            Response::success($ciudades, 'Ciudades obtenidas exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en ciudades: " . $e->getMessage());
            Response::error('Error al obtener ciudades');
        }
    }
}