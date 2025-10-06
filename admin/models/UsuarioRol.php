<?php
require_once __DIR__ . '/BaseModel.php';

class UsuarioRol extends BaseModel {
    protected $table = 'usuarios_roles';
    
    public function create($data) {
        $sql = "INSERT INTO usuarios_roles (nombre, descripcion, permisos) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['permisos'] ?? '[]'
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE usuarios_roles SET nombre = ?, descripcion = ?, permisos = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['permisos'] ?? '[]',
            $id
        ]);
    }
}
