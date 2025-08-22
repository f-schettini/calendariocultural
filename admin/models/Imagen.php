<?php

class Imagen extends BaseModel {
    protected $table = 'imagenes';
    
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            ORDER BY fecha_creacion DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        return $this->findById($id);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nombre_archivo, ruta_archivo, tipo_entidad, entidad_id, orden, es_principal, alt_text, usuario_modifica) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre_archivo'],
            $data['ruta_archivo'],
            $data['tipo_entidad'],
            $data['entidad_id'],
            $data['orden'] ?? 0,
            isset($data['es_principal']) ? 1 : 0,
            $data['alt_text'] ?? null,
            $_SESSION['user_id'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET nombre_archivo = ?, ruta_archivo = ?, tipo_entidad = ?, entidad_id = ?, orden = ?, es_principal = ?, alt_text = ?, usuario_modifica = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nombre_archivo'],
            $data['ruta_archivo'],
            $data['tipo_entidad'],
            $data['entidad_id'],
            $data['orden'] ?? 0,
            isset($data['es_principal']) ? 1 : 0,
            $data['alt_text'] ?? null,
            $_SESSION['user_id'] ?? null,
            $id
        ]);
    }
}