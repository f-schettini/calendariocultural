<?php
require_once __DIR__ . '/BaseModel.php';

class Evento extends BaseModel {
    protected $table = 'eventos';
    
    public function create($data) {
        $sql = "INSERT INTO eventos (titulo, resumen, descripcion, imagen_destacada, fecha_inicio, fecha_fin, es_recurrente, precio, estado, destacado, centro_cultural_id, categoria_id, ciudad_id, provincia_id, pais_id, tipo_fecha, dias_semana, hora_inicio_recurrente, hora_fin_recurrente, fecha_inicio_recurrente, fecha_fin_recurrente, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['titulo'] ?? '',
            $data['resumen'] ?? '',
            $data['descripcion'] ?? '',
            $data['imagen_destacada'] ?? '',
            $data['fecha_inicio'] ?? null,
            $data['fecha_fin'] ?? null,
            $data['es_recurrente'] ?? 0,
            $data['precio'] ?? '',
            $data['estado'] ?? 1,
            $data['destacado'] ?? 0,
            $data['centro_cultural_id'] ?? null,
            $data['categoria_id'] ?? null,
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['tipo_fecha'] ?? 'unico',
            $data['dias_semana'] ?? null,
            $data['hora_inicio_recurrente'] ?? null,
            $data['hora_fin_recurrente'] ?? null,
            $data['fecha_inicio_recurrente'] ?? null,
            $data['fecha_fin_recurrente'] ?? null,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE eventos SET titulo = ?, resumen = ?, descripcion = ?, imagen_destacada = ?, fecha_inicio = ?, fecha_fin = ?, es_recurrente = ?, precio = ?, estado = ?, destacado = ?, centro_cultural_id = ?, categoria_id = ?, ciudad_id = ?, provincia_id = ?, pais_id = ?, tipo_fecha = ?, dias_semana = ?, hora_inicio_recurrente = ?, hora_fin_recurrente = ?, fecha_inicio_recurrente = ?, fecha_fin_recurrente = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['titulo'] ?? '',
            $data['resumen'] ?? '',
            $data['descripcion'] ?? '',
            $data['imagen_destacada'] ?? '',
            $data['fecha_inicio'] ?? null,
            $data['fecha_fin'] ?? null,
            $data['es_recurrente'] ?? 0,
            $data['precio'] ?? '',
            $data['estado'] ?? 1,
            $data['destacado'] ?? 0,
            $data['centro_cultural_id'] ?? null,
            $data['categoria_id'] ?? null,
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['tipo_fecha'] ?? 'unico',
            $data['dias_semana'] ?? null,
            $data['hora_inicio_recurrente'] ?? null,
            $data['hora_fin_recurrente'] ?? null,
            $data['fecha_inicio_recurrente'] ?? null,
            $data['fecha_fin_recurrente'] ?? null,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
    
    public function getAllWithRelations() {
        $sql = "SELECT e.*, 
                       ce.nombre as categoria_nombre,
                       cc.nombre as centro_nombre,
                       c.nombre as ciudad_nombre,
                       pr.nombre as provincia_nombre,
                       p.nombre as pais_nombre
                FROM eventos e
                LEFT JOIN categorias_eventos ce ON e.categoria_id = ce.id
                LEFT JOIN centros_culturales cc ON e.centro_cultural_id = cc.id
                LEFT JOIN ciudades c ON e.ciudad_id = c.id
                LEFT JOIN provincias pr ON e.provincia_id = pr.id
                LEFT JOIN paises p ON e.pais_id = p.id
                ORDER BY e.fecha_inicio DESC, e.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}