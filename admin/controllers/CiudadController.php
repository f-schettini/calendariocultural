<?php

class CiudadController {
    private $ciudad;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->ciudad = new Ciudad();
    }
    
    public function index() {
        $ciudades = $this->ciudad->findAllWithDetails();
        include __DIR__ . '/../views/ciudades/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'provincia_id' => $_POST['provincia_id'],
                'pais_id' => $_POST['pais_id'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->ciudad->create($data)) {
                header('Location: ' . BASE_URL . 'ciudades?success=created');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/ciudades/create.php';
    }
    
    public function edit($id) {
        $ciudad = $this->ciudad->findById($id);
        if (!$ciudad) {
            header('Location: ' . BASE_URL . 'ciudades?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'provincia_id' => $_POST['provincia_id'],
                'pais_id' => $_POST['pais_id'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->ciudad->update($id, $data)) {
                header('Location: ' . BASE_URL . 'ciudades?success=updated');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/ciudades/edit.php';
    }
    
    public function delete($id) {
        if ($this->ciudad->delete($id)) {
            header('Location: ' . BASE_URL . 'ciudades?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'ciudades?error=delete_failed');
        }
        exit;
    }
    
    private function loadFormData() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $this->provincias = $stmt->fetchAll();
    }
}