<?php

class Evento extends BaseModel {
    protected $table = 'eventos';
    
    public function findAllWithDetails() {
        $sql = "SELECT e.*, ce.nombre as categoria_nombre, c.nombre as ciudad_nombre, 
                       p.nombre as pais_nombre, o.nombre as organizador_nombre,
                       cc.nombre as centro_cultural_nombre
                FROM eventos e
                LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                LEFT JOIN ciudades c ON e.ciudad_id = c.id
                LEFT JOIN paises p ON e.pais_id = p.id
                LEFT JOIN organizadores o ON e.organizador_id = o.id
                LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                ORDER BY e.fecha_inicio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function searchWithDetails($search, $limit = 20, $offset = 0) {
        $sql = "SELECT e.*, ce.nombre as categoria_nombre, c.nombre as ciudad_nombre, 
                       p.nombre as pais_nombre, o.nombre as organizador_nombre,
                       cc.nombre as centro_cultural_nombre
                FROM eventos e
                LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                LEFT JOIN ciudades c ON e.ciudad_id = c.id
                LEFT JOIN paises p ON e.pais_id = p.id
                LEFT JOIN organizadores o ON e.organizador_id = o.id
                LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                WHERE e.titulo LIKE ? OR e.descripcion LIKE ? OR ce.nombre LIKE ? OR c.nombre LIKE ?
                ORDER BY e.fecha_inicio DESC LIMIT ? OFFSET ?";
        $searchTerm = "%$search%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function countWithDetails($search = '') {
        if ($search) {
            $sql = "SELECT COUNT(*) FROM eventos e
                    LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                    LEFT JOIN ciudades c ON e.ciudad_id = c.id
                    WHERE e.titulo LIKE ? OR e.descripcion LIKE ? OR ce.nombre LIKE ? OR c.nombre LIKE ?";
            $searchTerm = "%$search%";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        } else {
            $sql = "SELECT COUNT(*) FROM eventos";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchColumn();
    }
    
    public function findByIdWithDetails($id) {
        $sql = "SELECT e.*, ce.nombre as categoria_nombre, c.nombre as ciudad_nombre, 
                       p.nombre as pais_nombre, o.nombre as organizador_nombre,
                       cc.nombre as centro_cultural_nombre
                FROM eventos e
                LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                LEFT JOIN ciudades c ON e.ciudad_id = c.id
                LEFT JOIN paises p ON e.pais_id = p.id
                LEFT JOIN organizadores o ON e.organizador_id = o.id
                LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                WHERE e.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}