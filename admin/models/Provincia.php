<?php

class Provincia extends BaseModel {
    protected $table = 'provincias';
    
    public function findAllWithDetails() {
        $sql = "SELECT p.*, pa.nombre as pais_nombre 
                FROM provincias p
                LEFT JOIN paises pa ON p.pais_id = pa.id
                ORDER BY pa.nombre, p.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}