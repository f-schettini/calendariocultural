<?php

class Tag extends BaseModel {
    protected $table = 'tags';
    
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        return $this->findAll($limit, $offset);
    }
    
    public function getById($id) {
        return $this->findById($id);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nombre, usuario_modifica) 
            VALUES (?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $_SESSION['user_id'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET nombre = ?, usuario_modifica = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nombre'],
            $_SESSION['user_id'] ?? null,
            $id
        ]);
    }
}