<?php
require_once __DIR__ . '/BaseModel.php';

class Provincia extends BaseModel {
    protected $table = 'provincias';
    
    public function getAllWithRelations() {
        $sql = "SELECT p.*, pa.nombre as pais_nombre 
                FROM provincias p 
                LEFT JOIN paises pa ON p.pais_id = pa.id 
                ORDER BY p.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO provincias (nombre, pais_id, usuario_modifica) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['pais_id'] ?? null,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE provincias SET nombre = ?, pais_id = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['pais_id'] ?? null,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}