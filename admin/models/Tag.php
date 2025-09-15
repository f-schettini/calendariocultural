<?php

class Tag extends BaseModel {
    protected $table = 'tags';
    
    public function create($data) {
        $sql = "INSERT INTO tags (nombre, color) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['color'] ?? '#6c757d'
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE tags SET nombre = ?, color = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['color'] ?? '#6c757d',
            $id
        ]);
    }
}