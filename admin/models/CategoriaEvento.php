<?php

class CategoriaEvento extends BaseModel {
    protected $table = 'categorias_eventos';
    
    public function getAllWithRelations() {
        $sql = "SELECT ce.*, cp.nombre as categoria_padre_nombre 
                FROM categorias_eventos ce 
                LEFT JOIN categorias_eventos cp ON ce.categoria_padre_id = cp.id 
                ORDER BY ce.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}