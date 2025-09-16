<?php

class Tag extends BaseModel {
    protected $table = 'tags';
    
    public function create($data) {
        $sql = "INSERT INTO tags (nombre, usuario_modifica) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE tags SET nombre = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}