<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Noticia.php';
require_once __DIR__ . '/../models/CategoriaNoticia.php';
require_once __DIR__ . '/../models/Metatag.php';

class NoticiaController extends BaseController {
    protected $modelName = 'Noticia';
    protected $viewPath = 'noticias';
    
    public function __construct() {
        parent::__construct('Noticia', 'noticias');
    }
    
    protected function getValidationRules() {
        return [
            'titulo' => ['required', 'max:255'],
            'contenido' => ['required']
        ];
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['titulo'])) {
            $errors[] = 'El título es requerido';
        }
        
        if (empty($data['contenido'])) {
            $errors[] = 'El contenido es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'titulo' => trim($data['titulo']),
            'resumen' => trim($data['resumen'] ?? ''),
            'contenido' => trim($data['contenido']),
            'imagen_destacada' => trim($data['imagen_destacada'] ?? ''),
            'categoria_id' => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            'ciudad_id' => !empty($data['ciudad_id']) ? (int)$data['ciudad_id'] : null,
            'provincia_id' => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'pais_id' => !empty($data['pais_id']) ? (int)$data['pais_id'] : null,
            'autor_id' => !empty($data['autor_id']) ? (int)$data['autor_id'] : $_SESSION['user_id'] ?? 1,
            'estado' => isset($data['estado']) ? 1 : 0,
            'destacado' => isset($data['destacado']) ? 1 : 0,
            'fecha_publicacion' => !empty($data['fecha_publicacion']) ? $data['fecha_publicacion'] : date('Y-m-d H:i:s')
        ];
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                
                // Guardar metatags
                $metatagModel = new Metatag();
                $metatagData = [
                    'titulo' => $_POST['meta_titulo'] ?? null,
                    'descripcion' => $_POST['meta_descripcion'] ?? null,
                    'keywords' => $_POST['meta_keywords'] ?? null,
                    'slug' => $_POST['meta_slug'] ?? null
                ];
                $metatagModel->createOrUpdate('noticia', $id, $metatagData);
                
                header('Location: ' . BASE_URL . '?page=noticias&success=created');
                exit;
            } catch (Exception $e) {
                $this->loadFormData();
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST, 'metatags' => $_POST]);
                return;
            }
        }
        
        $this->loadFormData();
        $this->render('create', ['metatags' => []]);
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                
                // Actualizar metatags
                $metatagModel = new Metatag();
                $metatagData = [
                    'titulo' => $_POST['meta_titulo'] ?? null,
                    'descripcion' => $_POST['meta_descripcion'] ?? null,
                    'keywords' => $_POST['meta_keywords'] ?? null,
                    'slug' => $_POST['meta_slug'] ?? null
                ];
                $metatagModel->createOrUpdate('noticia', $id, $metatagData);
                
                header('Location: ' . BASE_URL . '?page=noticias&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $this->loadFormData();
                $metatagModel = new Metatag();
                $metatags = $metatagModel->getByEntidad('noticia', $id) ?: [];
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item, 'metatags' => $metatags]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=noticias&error=not_found');
            exit;
        }
        
        $this->loadFormData();
        $metatagModel = new Metatag();
        $metatags = $metatagModel->getByEntidad('noticia', $id) ?: [];
        $this->render('edit', compact('item', 'metatags'));
    }
    
    private function loadFormData() {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->query("SELECT * FROM categorias_noticias ORDER BY nombre");
        $this->categorias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $this->provincias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
    }
}