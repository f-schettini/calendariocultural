<?php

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
}