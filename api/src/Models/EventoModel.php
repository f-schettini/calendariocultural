<?php

require_once __DIR__ . '/BaseModel.php';

class EventoModel extends BaseModel {
    
    protected $table = 'eventos';
    
    public function findAllWithDetails($limit = 20, $offset = 0, $filters = []) {
        try {
            $eventos = [];
            
            // Obtener eventos únicos
            $eventosUnicos = $this->getUniqueEvents();
            if ($eventosUnicos) {
                $eventos = array_merge($eventos, $eventosUnicos);
            }
            
            // Obtener eventos recurrentes expandidos
            $eventosRecurrentes = $this->getRecurrentEventsExpanded();
            if ($eventosRecurrentes) {
                $eventos = array_merge($eventos, $eventosRecurrentes);
            }
            
            // Ordenar por fecha
            if (!empty($eventos)) {
                usort($eventos, function($a, $b) {
                    return strtotime($a['evento_fecha']) - strtotime($b['evento_fecha']);
                });
            }
            
            // Aplicar paginación
            return array_slice($eventos, $offset, $limit);
            
        } catch (Exception $e) {
            error_log("Error en findAllWithDetails: " . $e->getMessage());
            return [];
        }
    }
    
    private function getUniqueEvents($destacados = false) {
        $now = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        
        $whereClause = "e.tipo_fecha = 'unico' AND e.fecha_inicio >= ? AND e.estado = 1";
        if ($destacados) {
            $whereClause .= " AND e.destacado = 1";
        }
        
        $query = "SELECT e.*, e.fecha_inicio as evento_fecha,
                         cc.nombre as centro_cultural_nombre,
                         cc.latitud, cc.longitud,
                         ce.nombre as categoria_nombre, ce.color as categoria_color,
                         c.nombre as ciudad_nombre,
                         pr.nombre as provincia_nombre,
                         p.nombre as pais_nombre,
                         m.titulo as meta_titulo,
                         m.descripcion as meta_descripcion,
                         m.slug
                  FROM eventos e
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN provincias pr ON e.provincia_id = pr.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN metatags m ON e.id = m.entidad_id AND m.entidad_tipo = 'evento'
                  WHERE $whereClause";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$now]);
        
        return $stmt->fetchAll();
    }
    
    private function getRecurrentEventsExpanded($destacados = false) {
        $now = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $eventos = [];
        
        $whereClause = "e.tipo_fecha = 'recurrente' AND e.estado = 1";
        if ($destacados) {
            $whereClause .= " AND e.destacado = 1";
        }
        
        // Obtener eventos recurrentes
        $query = "SELECT e.*, 
                         cc.nombre as centro_cultural_nombre,
                         cc.latitud, cc.longitud,
                         ce.nombre as categoria_nombre, ce.color as categoria_color,
                         c.nombre as ciudad_nombre,
                         pr.nombre as provincia_nombre,
                         p.nombre as pais_nombre,
                         m.titulo as meta_titulo,
                         m.descripcion as meta_descripcion,
                         m.slug
                  FROM eventos e
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN provincias pr ON e.provincia_id = pr.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN metatags m ON e.id = m.entidad_id AND m.entidad_tipo = 'evento'
                  WHERE $whereClause";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $recurrentEvents = $stmt->fetchAll();
        
        foreach ($recurrentEvents as $evento) {
            $diasSemana = json_decode($evento['dias_semana'], true) ?: [];
            $fechaInicio = new DateTime($evento['fecha_inicio_recurrente']);
            $fechaFin = new DateTime($evento['fecha_fin_recurrente']);
            
            // Generar todas las fechas de ocurrencia
            $current = clone $fechaInicio;
            while ($current <= $fechaFin) {
                $dayOfWeek = (int)$current->format('w'); // 0=domingo, 1=lunes, etc.
                
                if (in_array($dayOfWeek, $diasSemana)) {
                    $eventoFecha = $current->format('Y-m-d') . ' ' . $evento['hora_inicio_recurrente'];
                    
                    // Solo incluir si es >= now
                    if (strtotime($eventoFecha) >= strtotime($now)) {
                        $eventoExpanded = $evento;
                        $eventoExpanded['evento_fecha'] = $eventoFecha;
                        $eventos[] = $eventoExpanded;
                    }
                }
                
                $current->add(new DateInterval('P1D')); // Siguiente día
            }
        }
        
        return $eventos;
    }
    

    
    public function findByIdWithDetails($id) {
        $query = "SELECT e.*, 
                         cc.nombre as centro_cultural_nombre, cc.descripcion as centro_cultural_descripcion,
                         cc.direccion as centro_cultural_direccion, cc.telefono as centro_cultural_telefono,
                         cc.latitud, cc.longitud,
                         ce.nombre as categoria_nombre, ce.color as categoria_color,
                         c.nombre as ciudad_nombre,
                         pr.nombre as provincia_nombre,
                         p.nombre as pais_nombre,
                         m.titulo as meta_titulo,
                         m.descripcion as meta_descripcion,
                         m.keywords as meta_keywords,
                         m.slug
                  FROM eventos e
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN provincias pr ON e.provincia_id = pr.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN metatags m ON e.id = m.entidad_id AND m.entidad_tipo = 'evento'
                  WHERE e.id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }
    
    public function findDestacados($limit = 10) {
        $eventos = [];
        
        // Obtener eventos únicos destacados
        $eventos = array_merge($eventos, $this->getUniqueEvents(true));
        
        // Obtener eventos recurrentes destacados expandidos
        $eventos = array_merge($eventos, $this->getRecurrentEventsExpanded(true));
        
        // Ordenar por fecha
        usort($eventos, function($a, $b) {
            return strtotime($a['evento_fecha']) - strtotime($b['evento_fecha']);
        });
        
        return array_slice($eventos, 0, $limit);
    }
    
    public function findByCiudad($ciudadId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.ciudad_id' => $ciudadId, 'e.estado' => 1]);
    }
    
    public function findByPais($paisId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.pais_id' => $paisId, 'e.estado' => 1]);
    }
    
    public function findByCategoria($categoriaId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.categoria_id' => $categoriaId, 'e.estado' => 1]);
    }
    
    public function search($searchTerm, $limit = 20, $offset = 0) {
        $now = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $searchParam = "%{$searchTerm}%";
        
        $query = "SELECT e.*, 
                         cc.nombre as centro_cultural_nombre,
                         ce.nombre as categoria_nombre,
                         c.nombre as ciudad_nombre,
                         pr.nombre as provincia_nombre,
                         p.nombre as pais_nombre,
                         m.slug
                  FROM eventos e
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN provincias pr ON e.provincia_id = pr.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN metatags m ON e.id = m.entidad_id AND m.entidad_tipo = 'evento'
                  WHERE e.fecha_inicio >= ? AND e.estado = 1
                    AND (e.titulo LIKE ? OR e.resumen LIKE ? OR e.descripcion LIKE ? OR cc.nombre LIKE ?)
                  ORDER BY e.fecha_inicio ASC, TIME(e.fecha_inicio) DESC
                  LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$now, $searchParam, $searchParam, $searchParam, $searchParam, $limit, $offset]);
        
        return $stmt->fetchAll();
    }
    
    public function getEventImages($eventoId) {
        $query = "SELECT * FROM imagenes WHERE tipo_entidad = 'evento' AND entidad_id = ? ORDER BY orden, es_principal DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$eventoId]);
        
        return $stmt->fetchAll();
    }
    
    public function getRecurrenceData($eventoId) {
        $query = "SELECT tipo_fecha, dias_semana, hora_inicio_recurrente, hora_fin_recurrente, 
                         fecha_inicio_recurrente, fecha_fin_recurrente 
                  FROM eventos WHERE id = ? AND tipo_fecha = 'recurrente'";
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
    
    public function findBySlug($slug) {
        $query = "SELECT e.*, 
                         cc.nombre as centro_cultural_nombre, cc.descripcion as centro_cultural_descripcion,
                         cc.direccion as centro_cultural_direccion, cc.telefono as centro_cultural_telefono,
                         cc.latitud, cc.longitud,
                         ce.nombre as categoria_nombre, ce.color as categoria_color,
                         c.nombre as ciudad_nombre,
                         pr.nombre as provincia_nombre,
                         p.nombre as pais_nombre,
                         m.titulo as meta_titulo,
                         m.descripcion as meta_descripcion,
                         m.keywords as meta_keywords,
                         m.slug
                  FROM eventos e
                  LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                  LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                  LEFT JOIN ciudades c ON e.ciudad_id = c.id
                  LEFT JOIN provincias pr ON e.provincia_id = pr.id
                  LEFT JOIN paises p ON e.pais_id = p.id
                  LEFT JOIN metatags m ON e.id = m.entidad_id AND m.entidad_tipo = 'evento'
                  WHERE m.slug = ? AND e.estado = 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$slug]);
        
        return $stmt->fetch();
    }
    
    public function findRecurrentEvents($limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.tipo_fecha' => 'recurrente', 'e.estado' => 1]);
    }
    
    public function findUniqueEvents($limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.tipo_fecha' => 'unico', 'e.estado' => 1]);
    }
    
    public function findByProvincia($provinciaId, $limit = 20, $offset = 0) {
        return $this->findAllWithDetails($limit, $offset, ['e.provincia_id' => $provinciaId, 'e.estado' => 1]);
    }
}