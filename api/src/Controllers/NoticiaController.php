<?php

class NoticiaController {
    private $db;
    
    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $categoria_id = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
        
        $offset = ($page - 1) * $limit;
        
        $where = "WHERE n.estado = 1";
        $params = [];
        
        if ($categoria_id) {
            $where .= " AND n.categoria_id = ?";
            $params[] = $categoria_id;
        }
        
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre,
                       u.usuario as autor_nombre, m.titulo as meta_titulo, m.descripcion as meta_descripcion, m.keywords as meta_keywords, m.slug as meta_slug
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                LEFT JOIN usuarios u ON n.autor_id = u.id
                LEFT JOIN metatags m ON n.id = m.entidad_id AND m.entidad_tipo = 'noticia'
                $where
                ORDER BY n.fecha_publicacion DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Contar total
        $countSql = "SELECT COUNT(*) FROM noticias n $where";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute(array_slice($params, 0, -2));
        $total = $countStmt->fetchColumn();
        
        Response::success($noticias, [
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
            'total_items' => $total,
            'items_per_page' => $limit
        ]);
    }
    
    public function show($id) {
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre,
                       u.usuario as autor_nombre, m.titulo as meta_titulo, m.descripcion as meta_descripcion, m.keywords as meta_keywords, m.slug as meta_slug
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                LEFT JOIN usuarios u ON n.autor_id = u.id
                LEFT JOIN metatags m ON n.id = m.entidad_id AND m.entidad_tipo = 'noticia'
                WHERE n.id = ? AND n.estado = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$noticia) {
            Response::error('Noticia no encontrada', 404);
        }
        
        Response::success($noticia);
    }
    
    public function showBySlug($slug) {
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre,
                       u.usuario as autor_nombre, m.titulo as meta_titulo, m.descripcion as meta_descripcion, m.keywords as meta_keywords, m.slug as meta_slug
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                LEFT JOIN usuarios u ON n.autor_id = u.id
                LEFT JOIN metatags m ON n.id = m.entidad_id AND m.entidad_tipo = 'noticia'
                WHERE (m.slug = ? OR n.slug = ?) AND n.estado = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$slug, $slug]);
        $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$noticia) {
            Response::error('Noticia no encontrada', 404);
        }
        
        Response::success($noticia);
    }
    
    public function destacadas() {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $cacheKey = "noticias_destacadas_{$limit}";
        $noticias = Cache::get($cacheKey);
        
        if ($noticias === null) {
            $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre
                    FROM noticias n
                    LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                    LEFT JOIN ciudades c ON n.ciudad_id = c.id
                    LEFT JOIN paises p ON n.pais_id = p.id
                    WHERE n.destacado = 1 AND n.estado = 1
                    ORDER BY n.fecha_publicacion DESC
                    LIMIT ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit]);
            $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            Cache::set($cacheKey, $noticias, CACHE_TTL_SHORT);
        }
        
        Response::success($noticias);
    }
    
    public function destacadasPorPais($paisId) {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                WHERE n.destacado = 1 AND n.estado = 1 AND n.pais_id = ?
                ORDER BY n.fecha_publicacion DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$paisId, $limit]);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($noticias);
    }
    
    public function porPais($paisId) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                WHERE n.pais_id = ? AND n.estado = 1
                ORDER BY n.fecha_publicacion DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$paisId, $limit, $offset]);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($noticias);
    }
    
    public function porProvincia($provinciaId) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN provincias pr ON c.provincia_id = pr.id
                LEFT JOIN paises p ON n.pais_id = p.id
                WHERE pr.id = ? AND n.estado = 1
                ORDER BY n.fecha_publicacion DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$provinciaId, $limit, $offset]);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($noticias);
    }
    
    public function porCiudad($ciudadId) {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                WHERE n.ciudad_id = ? AND n.estado = 1
                ORDER BY n.fecha_publicacion DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ciudadId, $limit, $offset]);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($noticias);
    }
    
    public function create() {
        // Implementar creación de noticias (requiere autenticación)
        Response::error('Método no implementado', 501);
    }
    
    public function update($id) {
        // Implementar actualización de noticias (requiere autenticación)
        Response::error('Método no implementado', 501);
    }
    
    public function delete($id) {
        // Implementar eliminación de noticias (requiere autenticación)
        Response::error('Método no implementado', 501);
    }
    
    public function search() {
        $searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;
        
        if (empty($searchTerm)) {
            Response::error('Término de búsqueda requerido', 400);
            return;
        }
        
        $sql = "SELECT n.*, cn.nombre as categoria_nombre, c.nombre as ciudad_nombre, p.nombre as pais_nombre,
                       u.usuario as autor_nombre
                FROM noticias n
                LEFT JOIN categorias_noticias cn ON n.categoria_id = cn.id
                LEFT JOIN ciudades c ON n.ciudad_id = c.id
                LEFT JOIN paises p ON n.pais_id = p.id
                LEFT JOIN usuarios u ON n.autor_id = u.id
                WHERE n.estado = 1 AND (n.titulo LIKE ? OR n.resumen LIKE ? OR n.contenido LIKE ?)
                ORDER BY n.fecha_publicacion DESC
                LIMIT ? OFFSET ?";
        
        $searchPattern = "%{$searchTerm}%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchPattern, $searchPattern, $searchPattern, $limit, $offset]);
        $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        Response::success($noticias, 'Búsqueda completada exitosamente');
    }
}