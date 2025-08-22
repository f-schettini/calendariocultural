<?php

class CategoriaEvento extends BaseModel {
    protected $table = 'categorias_eventos';
    
    public function search($search, $limit = 20, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE nombre LIKE ? OR descripcion LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["%$search%", "%$search%", $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function count($search = '') {
        if ($search) {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE nombre LIKE ? OR descripcion LIKE ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $sql = "SELECT COUNT(*) FROM {$this->table}";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchColumn();
    }
    
    public function findAllHierarchical() {
        $sql = "SELECT c.*, p.nombre as padre_nombre 
                FROM {$this->table} c 
                LEFT JOIN {$this->table} p ON c.categoria_padre_id = p.id 
                ORDER BY COALESCE(c.categoria_padre_id, c.id), c.categoria_padre_id IS NULL DESC, c.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}