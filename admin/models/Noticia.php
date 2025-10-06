<?php
require_once __DIR__ . '/BaseModel.php';

class Noticia extends BaseModel {
    protected $table = 'noticias';
    
    public function getAllWithRelations() {
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, 
                       p.nombre as pais_nombre, u.usuario as autor_nombre
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                LEFT JOIN usuarios u ON n.autor_id = u.id
                ORDER BY n.fecha_publicacion DESC, n.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO noticias (titulo, resumen, contenido, imagen_destacada, categoria_id, ciudad_id, provincia_id, pais_id, estado, destacado, autor_id, fecha_publicacion, usuario_modifica) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['titulo'] ?? '',
            $data['resumen'] ?? '',
            $data['contenido'] ?? '',
            $data['imagen_destacada'] ?? '',
            $data['categoria_id'] ?? null,
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['estado'] ?? 1,
            $data['destacado'] ?? 0,
            $data['autor_id'] ?? $_SESSION['user_id'] ?? 1,
            $data['fecha_publicacion'] ?? null,
            $_SESSION['user_id'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $sql = "UPDATE noticias SET titulo = ?, resumen = ?, contenido = ?, imagen_destacada = ?, categoria_id = ?, ciudad_id = ?, provincia_id = ?, pais_id = ?, estado = ?, destacado = ?, autor_id = ?, fecha_publicacion = ?, fecha_actualizacion = CURRENT_TIMESTAMP, usuario_modifica = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['titulo'] ?? '',
            $data['resumen'] ?? '',
            $data['contenido'] ?? '',
            $data['imagen_destacada'] ?? '',
            $data['categoria_id'] ?? null,
            $data['ciudad_id'] ?? null,
            $data['provincia_id'] ?? null,
            $data['pais_id'] ?? null,
            $data['estado'] ?? 1,
            $data['destacado'] ?? 0,
            $data['autor_id'] ?? $_SESSION['user_id'] ?? 1,
            $data['fecha_publicacion'] ?? null,
            $_SESSION['user_id'] ?? 1,
            $id
        ]);
    }
}
