<?php

class Ciudad extends BaseModel {
    protected $table = 'ciudades';
    
    public function findAllWithDetails() {
        $sql = "SELECT c.*, pr.nombre as provincia_nombre, pa.nombre as pais_nombre 
                FROM ciudades c
                LEFT JOIN provincias pr ON c.provincia_id = pr.id
                LEFT JOIN paises pa ON c.pais_id = pa.id
                ORDER BY pa.nombre, pr.nombre, c.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}