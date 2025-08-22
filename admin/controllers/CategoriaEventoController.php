<?php

class CategoriaEventoController {
    private $categoria;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->categoria = new CategoriaEvento();
    }
    
    public function index() {
        $categorias = $this->categoria->findAllHierarchical();
        include __DIR__ . '/../views/categorias-eventos/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'color' => $_POST['color'],
                'icono' => $_POST['icono'],
                'categoria_padre_id' => $_POST['categoria_padre_id'] ?: null,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->categoria->create($data)) {
                header('Location: ' . BASE_URL . 'categorias-eventos?success=created');
                exit;
            }
        }
        
        $this->loadCategoriasPadre();
        include __DIR__ . '/../views/categorias-eventos/create.php';
    }
    
    public function edit($id) {
        $categoria = $this->categoria->findById($id);
        if (!$categoria) {
            header('Location: ' . BASE_URL . 'categorias-eventos?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'color' => $_POST['color'],
                'icono' => $_POST['icono'],
                'categoria_padre_id' => $_POST['categoria_padre_id'] ?: null,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->categoria->update($id, $data)) {
                header('Location: ' . BASE_URL . 'categorias-eventos?success=updated');
                exit;
            }
        }
        
        $this->loadCategoriasPadre();
        include __DIR__ . '/../views/categorias-eventos/edit.php';
    }
    
    public function delete($id) {
        if ($this->categoria->delete($id)) {
            header('Location: ' . BASE_URL . 'categorias-eventos?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'categorias-eventos?error=delete_failed');
        }
        exit;
    }
    
    private function loadCategoriasPadre() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM categorias_eventos WHERE categoria_padre_id IS NULL ORDER BY nombre");
        $this->categorias_padre = $stmt->fetchAll();
    }
}