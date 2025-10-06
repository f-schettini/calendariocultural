<?php
require_once __DIR__ . '/BaseModel.php';

class TipoCentro extends BaseModel {
    protected $table = 'tipos_centros';
    
    public function create($data) {
        $sql = "INSERT INTO tipos_centros (nombre, descripcion) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? ''
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE tipos_centros SET nombre = ?, descripcion = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $id
        ]);
    }
}
