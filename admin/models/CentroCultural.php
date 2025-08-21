<?php

class CentroCultural extends BaseModel {
    protected $table = 'centros_culturales';
    
    public function findAllWithDetails() {
        $sql = "SELECT cc.*, tc.nombre as tipo_centro_nombre, c.nombre as ciudad_nombre, 
                       pr.nombre as provincia_nombre, p.nombre as pais_nombre
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN provincias pr ON cc.provincia_id = pr.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                ORDER BY cc.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}