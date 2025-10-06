<?php
require_once __DIR__ . '/BaseModel.php';

class Metatag extends BaseModel {
    protected $table = 'metatags';
    
    public function getByEntidad($entidadTipo, $entidadId) {
        $sql = "SELECT * FROM metatags WHERE entidad_tipo = ? AND entidad_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$entidadTipo, $entidadId]);
        return $stmt->fetch();
    }
    
    public function createOrUpdate($entidadTipo, $entidadId, $data) {
        $existing = $this->getByEntidad($entidadTipo, $entidadId);
        
        if ($existing) {
            return $this->updateByEntidad($entidadTipo, $entidadId, $data);
        } else {
            return $this->createForEntidad($entidadTipo, $entidadId, $data);
        }
    }
    
    private function createForEntidad($entidadTipo, $entidadId, $data) {
        $sql = "INSERT INTO metatags (entidad_tipo, entidad_id, titulo, descripcion, keywords, slug, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $entidadTipo,
            $entidadId,
            $data['titulo'] ?? null,
            $data['descripcion'] ?? null,
            $data['keywords'] ?? null,
            $data['slug'] ?? null,
            $_SESSION['user_id'] ?? 1
        ]);
        
        return $result ? $this->db->lastInsertId() : false;
    }
    
    private function updateByEntidad($entidadTipo, $entidadId, $data) {
        $sql = "UPDATE metatags SET titulo = ?, descripcion = ?, keywords = ?, slug = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE entidad_tipo = ? AND entidad_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['titulo'] ?? null,
            $data['descripcion'] ?? null,
            $data['keywords'] ?? null,
            $data['slug'] ?? null,
            $_SESSION['user_id'] ?? 1,
            $entidadTipo,
            $entidadId
        ]);
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT m.*, m.entidad_tipo, m.entidad_id FROM metatags m WHERE m.slug = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    public function slugExists($slug, $excludeEntidadTipo = null, $excludeEntidadId = null) {
        $sql = "SELECT COUNT(*) FROM metatags WHERE slug = ?";
        $params = [$slug];
        
        if ($excludeEntidadTipo && $excludeEntidadId) {
            $sql .= " AND NOT (entidad_tipo = ? AND entidad_id = ?)";
            $params[] = $excludeEntidadTipo;
            $params[] = $excludeEntidadId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
}