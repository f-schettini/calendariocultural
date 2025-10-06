<?php
require_once __DIR__ . '/BaseModel.php';

class Imagen extends BaseModel {
    protected $table = 'imagenes';
    
    public function create($data) {
        $sql = "INSERT INTO imagenes (nombre_archivo, ruta_archivo, tipo_entidad, orden, es_principal, alt_text, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre_archivo'] ?? '',
            $data['ruta_archivo'] ?? '',
            $data['tipo_entidad'] ?? 'evento',
            $data['orden'] ?? 0,
            $data['es_principal'] ?? 0,
            $data['alt_text'] ?? '',
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE imagenes SET nombre_archivo = ?, ruta_archivo = ?, tipo_entidad = ?, orden = ?, es_principal = ?, alt_text = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre_archivo'] ?? '',
            $data['ruta_archivo'] ?? '',
            $data['tipo_entidad'] ?? 'evento',
            $data['orden'] ?? 0,
            $data['es_principal'] ?? 0,
            $data['alt_text'] ?? '',
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}
