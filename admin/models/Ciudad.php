<?php
require_once __DIR__ . '/BaseModel.php';

class Ciudad extends BaseModel {
    protected $table = 'ciudades';
    
    public function getAllWithRelations() {
        $sql = "SELECT c.*, p.nombre as provincia_nombre
                FROM ciudades c
                LEFT JOIN provincias p ON c.provincia_id = p.id
                ORDER BY c.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO ciudades (nombre, provincia_id, pais_id, usuario_modifica) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE ciudades SET nombre = ?, provincia_id = ?, pais_id = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}