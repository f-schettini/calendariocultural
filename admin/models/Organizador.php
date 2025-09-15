<?php

class Organizador extends BaseModel {
    protected $table = 'organizadores';
    
    public function getAllWithRelations() {
        $sql = "SELECT o.*, c.nombre as ciudad_nombre, p.nombre as provincia_nombre, pa.nombre as pais_nombre 
                FROM organizadores o 
                LEFT JOIN ciudades c ON o.ciudad_id = c.id 
                LEFT JOIN provincias p ON o.provincia_id = p.id 
                LEFT JOIN paises pa ON o.pais_id = pa.id 
                ORDER BY o.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO organizadores (nombre, descripcion, contacto, telefono, email, sitio_web, imagen, ciudad_id, provincia_id, pais_id, estado, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['contacto'] ?? '',
            $data['telefono'] ?? '',
            $data['email'] ?? '',
            $data['sitio_web'] ?? '',
            $data['imagen'] ?? '',
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['estado'] ?? 1,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE organizadores SET nombre = ?, descripcion = ?, contacto = ?, telefono = ?, email = ?, sitio_web = ?, imagen = ?, ciudad_id = ?, provincia_id = ?, pais_id = ?, estado = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['contacto'] ?? '',
            $data['telefono'] ?? '',
            $data['email'] ?? '',
            $data['sitio_web'] ?? '',
            $data['imagen'] ?? '',
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['estado'] ?? 1,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}