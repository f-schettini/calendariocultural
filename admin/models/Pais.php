<?php
require_once __DIR__ . '/BaseModel.php';

class Pais extends BaseModel {
    protected $table = 'paises';
    
    public function create($data) {
        $sql = "INSERT INTO paises (nombre, codigo_iso, usuario_modifica) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['codigo_iso'] ?? '',
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE paises SET nombre = ?, codigo_iso = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['codigo_iso'] ?? '',
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}