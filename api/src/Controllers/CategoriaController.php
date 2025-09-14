<?php

require_once __DIR__ . '/../Models/BaseModel.php';
require_once __DIR__ . '/../Utils/Response.php';
require_once __DIR__ . '/../Utils/Cache.php';

class CategoriaController {
    
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function eventosIndex() {
        try {
            $cacheKey = 'categorias_eventos_all';
            $categorias = Cache::get($cacheKey);
            
            if ($categorias === null) {
                $query = "SELECT id, nombre, color, icono FROM categorias_eventos ORDER BY nombre ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute();
                
                $categorias = $stmt->fetchAll();
                Cache::set($cacheKey, $categorias, CACHE_TTL_LONG);
            }
            
            Response::success($categorias, 'Categorías de eventos obtenidas exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en categorías eventos: " . $e->getMessage());
            Response::error('Error al obtener categorías de eventos');
        }
    }
    
    public function noticiasIndex() {
        try {
            $cacheKey = 'categorias_noticias_all';
            $categorias = Cache::get($cacheKey);
            
            if ($categorias === null) {
                $query = "SELECT id, nombre, color, icono FROM categorias_noticias ORDER BY nombre ASC";
                $stmt = $this->db->prepare($query);
                $stmt->execute();
                
                $categorias = $stmt->fetchAll();
                Cache::set($cacheKey, $categorias, CACHE_TTL_LONG);
            }
            
            Response::success($categorias, 'Categorías de noticias obtenidas exitosamente');
            
        } catch (Exception $e) {
            error_log("Error en categorías noticias: " . $e->getMessage());
            Response::error('Error al obtener categorías de noticias');
        }
    }
}