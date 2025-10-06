<?php
require_once __DIR__ . '/BaseModel.php';

class CategoriaNoticia extends BaseModel {
    protected $table = 'categorias_noticias';
    
    public function create($data) {
        $sql = "INSERT INTO categorias_noticias (nombre, descripcion, color) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['color'] ?? '#007bff'
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE categorias_noticias SET nombre = ?, descripcion = ?, color = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['color'] ?? '#007bff',
            $id
        ]);
    }
}
