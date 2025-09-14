<?php

class Ciudad extends BaseModel {
    protected $table = 'ciudades';
    
    public function getAllWithRelations() {
        $sql = "SELECT c.*, p.nombre as pais_nombre
                FROM ciudades c
                LEFT JOIN paises p ON c.pais_id = p.id
                ORDER BY c.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}