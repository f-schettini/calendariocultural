<?php
require_once __DIR__ . '/BaseModel.php';

class CategoriaEvento extends BaseModel {
    protected $table = 'categorias_eventos';
    
    public function getAllWithRelations() {
        $sql = "SELECT ce.*, cp.nombre as categoria_padre_nombre 
                FROM categorias_eventos ce 
                LEFT JOIN categorias_eventos cp ON ce.categoria_padre_id = cp.id 
                ORDER BY ce.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO categorias_eventos (nombre, descripcion, categoria_padre_id, color, icono, estado, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['categoria_padre_id'] ?? null,
            $data['color'] ?? '#007bff',
            $data['icono'] ?? '',
            $data['estado'] ?? 1,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE categorias_eventos SET nombre = ?, descripcion = ?, categoria_padre_id = ?, color = ?, icono = ?, estado = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['descripcion'] ?? '',
            $data['categoria_padre_id'] ?? null,
            $data['color'] ?? '#007bff',
            $data['icono'] ?? '',
            $data['estado'] ?? 1,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}