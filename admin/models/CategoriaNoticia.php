<?php

class CategoriaNoticia extends BaseModel {
    protected $table = 'categorias_noticias';
    
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        return $this->findAll($limit, $offset);
    }
    
    public function getById($id) {
        return $this->findById($id);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nombre, descripcion, color, usuario_modifica) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? null,
            $data['color'] ?? '#000000',
            $_SESSION['user_id'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET nombre = ?, descripcion = ?, color = ?, usuario_modifica = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'] ?? null,
            $data['color'] ?? '#000000',
            $_SESSION['user_id'] ?? null,
            $id
        ]);
    }
}