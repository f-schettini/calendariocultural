<?php
require_once __DIR__ . '/BaseModel.php';

class CentroCultural extends BaseModel {
    protected $table = 'centros_culturales';
    
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT cc.*, 
                       tc.nombre as tipo_centro_nombre,
                       c.nombre as ciudad_nombre,
                       p.nombre as pais_nombre
                FROM centros_culturales cc
                LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
                LEFT JOIN ciudades c ON cc.ciudad_id = c.id
                LEFT JOIN paises p ON cc.pais_id = p.id
                ORDER BY cc.nombre";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset > 0) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO centros_culturales (nombre, resumen, descripcion, direccion, telefono, email, sitio_web, latitud, longitud, logo, tipo_centro_id, ciudad_id, provincia_id, pais_id, estado, destacado, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['nombre'] ?? '',
            $data['resumen'] ?? '',
            $data['descripcion'] ?? '',
            $data['direccion'] ?? '',
            $data['telefono'] ?? '',
            $data['email'] ?? '',
            $data['sitio_web'] ?? '',
            $data['latitud'] ?? null,
            $data['longitud'] ?? null,
            $data['logo'] ?? '',
            $data['tipo_centro_id'] ?? null,
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['estado'] ?? 1,
            $data['destacado'] ?? 0,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE centros_culturales SET nombre = ?, resumen = ?, descripcion = ?, direccion = ?, telefono = ?, email = ?, sitio_web = ?, latitud = ?, longitud = ?, logo = ?, tipo_centro_id = ?, ciudad_id = ?, provincia_id = ?, pais_id = ?, estado = ?, destacado = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nombre'] ?? '',
            $data['resumen'] ?? '',
            $data['descripcion'] ?? '',
            $data['direccion'] ?? '',
            $data['telefono'] ?? '',
            $data['email'] ?? '',
            $data['sitio_web'] ?? '',
            $data['latitud'] ?? null,
            $data['longitud'] ?? null,
            $data['logo'] ?? '',
            $data['tipo_centro_id'] ?? null,
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['estado'] ?? 1,
            $data['destacado'] ?? 0,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}