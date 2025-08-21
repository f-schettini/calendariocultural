<?php

class NoticiaController {
    private $noticia;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->noticia = new Noticia();
    }
    
    public function index() {
        $noticias = $this->noticia->findAllWithDetails();
        include __DIR__ . '/../views/noticias/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titulo' => $_POST['titulo'],
                'resumen' => $_POST['resumen'],
                'contenido' => $_POST['contenido'],
                'categoria_id' => $_POST['categoria_id'] ?: null,
                'ciudad_id' => $_POST['ciudad_id'] ?: null,
                'pais_id' => $_POST['pais_id'] ?: null,
                'destacado' => isset($_POST['destacado']) ? 1 : 0,
                'autor_id' => $_SESSION['user_id'],
                'fecha_publicacion' => $_POST['fecha_publicacion'] ?: date('Y-m-d H:i:s'),
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->noticia->create($data)) {
                header('Location: ' . BASE_URL . 'noticias?success=created');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/noticias/create.php';
    }
    
    public function edit($id) {
        $noticia = $this->noticia->findById($id);
        if (!$noticia) {
            header('Location: ' . BASE_URL . 'noticias?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titulo' => $_POST['titulo'],
                'resumen' => $_POST['resumen'],
                'contenido' => $_POST['contenido'],
                'categoria_id' => $_POST['categoria_id'] ?: null,
                'ciudad_id' => $_POST['ciudad_id'] ?: null,
                'pais_id' => $_POST['pais_id'] ?: null,
                'destacado' => isset($_POST['destacado']) ? 1 : 0,
                'fecha_publicacion' => $_POST['fecha_publicacion'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->noticia->update($id, $data)) {
                header('Location: ' . BASE_URL . 'noticias?success=updated');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/noticias/edit.php';
    }
    
    public function delete($id) {
        if ($this->noticia->delete($id)) {
            header('Location: ' . BASE_URL . 'noticias?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'noticias?error=delete_failed');
        }
        exit;
    }
    
    private function loadFormData() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT * FROM categorias_noticias ORDER BY nombre");
        $this->categorias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
    }
}