<?php

class Organizador extends BaseModel {
    protected $table = 'organizadores';
    
    public function getAllWithRelations() {
        $sql = "SELECT o.*, c.nombre as ciudad_nombre, p.nombre as provincia_nombre, pa.nombre as pais_nombre 
                FROM organizadores o 
                LEFT JOIN ciudades c ON o.ciudad_id = c.id 
                LEFT JOIN provincias p ON o.provincia_id = p.id 
                LEFT JOIN paises pa ON o.pais_id = pa.id 
                ORDER BY o.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}