<?php

require_once __DIR__ . '/BaseModel.php';

class EventoModel extends BaseModel {
    
    protected $table = 'eventos';
    
    public function findAllWithDetails($limit = 20, $offset = 0, $filters = []) {
        $whereClause = $this->buildWhereClause($filters);
        
        $query = "SELECT e.*, 
                         o.nombre as organizador_nombre,
                         cc.nombre as centro_cultural_nombre,
                         ce.nombre as categoria_nombre,
                         c.nombre as ciudad_nombre,
                         p.nombre as pais_nombre,
                         i.ruta_archivo as imagen_principal
                  FROM eventos e
                  LEFT JOIN organizadores o ON e.organizador_id = o.id
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN imagenes i ON e.id = i.entidad_id AND i.tipo_entidad = 'evento' AND i.es_principal = 1
                  {$whereClause['where']}
                  ORDER BY e.fecha_inicio DESC
                  LIMIT ? OFFSET ?";
        
        $params = array_merge($whereClause['params'], [$limit, $offset]);
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    public function findByIdWithDetails($id) {
        $query = "SELECT e.*, 
                         o.nombre as organizador_nombre, o.descripcion as organizador_descripcion,
                         o.contacto as organizador_contacto, o.telefono as organizador_telefono,
                         o.email as organizador_email,
                         cc.nombre as centro_cultural_nombre, cc.descripcion as centro_cultural_descripcion,
                         cc.direccion as centro_cultural_direccion, cc.telefono as centro_cultural_telefono,
                         cc.latitud, cc.longitud,
                         ce.nombre as categoria_nombre, ce.color as categoria_color,
                         c.nombre as ciudad_nombre,
                         pr.nombre as provincia_nombre,
                         p.nombre as pais_nombre
                  FROM eventos e
                  LEFT JOIN organizadores o ON e.organizador_id = o.id
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN provincias pr ON c.provincia_id = pr.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  WHERE e.id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }
    
    public function findDestacados($limit = 10) {
        return $this->findAllWithDetails($limit, 0, ['e.destacado' => 1, 'e.estado' => 'activo']);
    }
    
    public function findByCiudad($ciudadId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.ciudad_id' => $ciudadId, 'e.estado' => 'activo']);
    }
    
    public function findByPais($paisId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.pais_id' => $paisId, 'e.estado' => 'activo']);
    }
    
    public function findByCategoria($categoriaId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.categoria_id' => $categoriaId, 'e.estado' => 'activo']);
    }
    
    public function search($searchTerm, $limit = 20, $offset = 0) {
        $query = "SELECT e.*, 
                         o.nombre as organizador_nombre,
                         cc.nombre as centro_cultural_nombre,
                         ce.nombre as categoria_nombre,
                         c.nombre as ciudad_nombre,
                         p.nombre as pais_nombre,
                         i.ruta_archivo as imagen_principal
                  FROM eventos e
                  LEFT JOIN organizadores o ON e.organizador_id = o.id
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN imagenes i ON e.id = i.entidad_id AND i.tipo_entidad = 'evento' AND i.es_principal = 1
                  WHERE e.estado = 'activo' AND (
                      e.titulo LIKE ? OR 
                      e.resumen LIKE ? OR 
                      e.descripcion LIKE ? OR
                      o.nombre LIKE ? OR
                      cc.nombre LIKE ?
                  )
                  ORDER BY e.fecha_inicio DESC
                  LIMIT ? OFFSET ?";
        
        $searchParam = "%{$searchTerm}%";
        $params = [$searchParam, $searchParam, $searchParam, $searchParam, $searchParam, $limit, $offset];
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    public function getEventImages($eventoId) {
        $query = "SELECT * FROM imagenes WHERE tipo_entidad = 'evento' AND entidad_id = ? ORDER BY orden, es_principal DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$eventoId]);
        
        return $stmt->fetchAll();
    }
    
    public function getRecurrenceData($eventoId) {
        $query = "SELECT * FROM eventos_recurrencia WHERE evento_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$eventoId]);
        
        return $stmt->fetch();
    }
    
    public function countWithFilters($filters = []) {
        $whereClause = $this->buildWhereClause($filters);
        
        $query = "SELECT COUNT(*) as total FROM eventos e {$whereClause['where']}";
        $stmt = $this->db->prepare($query);
        $stmt->execute($whereClause['params']);
        
        $result = $stmt->fetch();
        return $result['total'];
    }
}