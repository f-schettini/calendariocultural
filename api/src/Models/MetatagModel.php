<?php

require_once __DIR__ . '/BaseModel.php';

class MetatagModel extends BaseModel {
    
    protected $table = 'metatags';
    
    public function findByEntidad($entidadTipo, $entidadId) {
        $query = "SELECT * FROM {$this->table} WHERE entidad_tipo = ? AND entidad_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$entidadTipo, $entidadId]);
        
        return $stmt->fetch();
    }
    
    public function findBySlug($slug) {
        $query = "SELECT * FROM {$this->table} WHERE slug = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$slug]);
        
        return $stmt->fetch();
    }
    
    public function createOrUpdate($entidadTipo, $entidadId, $data) {
        // Verificar si ya existe
        $existing = $this->findByEntidad($entidadTipo, $entidadId);
        
        if ($existing) {
            // Actualizar
            $updateData = [];
            $params = [];
            
            foreach (['titulo', 'descripcion', 'keywords', 'slug'] as $field) {
                if (isset($data[$field])) {
                    $updateData[] = "$field = ?";
                    $params[] = $data[$field];
                }
            }
            
            if (!empty($updateData)) {
                $params[] = $existing['id'];
                $query = "UPDATE {$this->table} SET " . implode(', ', $updateData) . " WHERE id = ?";
                $stmt = $this->db->prepare($query);
                return $stmt->execute($params);
            }
            
            return true;
        } else {
            // Crear nuevo
            $insertData = [
                'entidad_tipo' => $entidadTipo,
                'entidad_id' => $entidadId,
                'titulo' => $data['titulo'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'keywords' => $data['keywords'] ?? null,
                'slug' => $data['slug'] ?? null
            ];
            
            return $this->create($insertData);
        }
    }
    
    public function slugExists($slug, $excludeId = null) {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE slug = ?";
        $params = [$slug];
        
        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    public function generateUniqueSlug($baseSlug, $excludeId = null) {
        $slug = $baseSlug;
        $counter = 1;
        
        while ($this->slugExists($slug, $excludeId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
}