<?php

class ProvinciaController {
    private $provincia;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->provincia = new Provincia();
    }
    
    public function index() {
        $provincias = $this->provincia->findAllWithDetails();
        include __DIR__ . '/../views/provincias/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'pais_id' => $_POST['pais_id'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->provincia->create($data)) {
                header('Location: ' . BASE_URL . 'provincias?success=created');
                exit;
            }
        }
        
        $this->loadPaises();
        include __DIR__ . '/../views/provincias/create.php';
    }
    
    public function edit($id) {
        $provincia = $this->provincia->findById($id);
        if (!$provincia) {
            header('Location: ' . BASE_URL . 'provincias?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'pais_id' => $_POST['pais_id'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->provincia->update($id, $data)) {
                header('Location: ' . BASE_URL . 'provincias?success=updated');
                exit;
            }
        }
        
        $this->loadPaises();
        include __DIR__ . '/../views/provincias/edit.php';
    }
    
    public function delete($id) {
        if ($this->provincia->delete($id)) {
            header('Location: ' . BASE_URL . 'provincias?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'provincias?error=delete_failed');
        }
        exit;
    }
    
    private function loadPaises() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
    }
}