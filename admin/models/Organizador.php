<?php

class Organizador extends BaseModel {
    protected $table = 'organizadores';
    
    public function findAllWithDetails() {
        $sql = "SELECT o.*, c.nombre as ciudad_nombre, pr.nombre as provincia_nombre, p.nombre as pais_nombre
                FROM organizadores o
                LEFT JOIN ciudades c ON o.ciudad_id = c.id
                LEFT JOIN provincias pr ON o.provincia_id = pr.id
                LEFT JOIN paises p ON o.pais_id = p.id
                ORDER BY o.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}