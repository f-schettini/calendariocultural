<?php

class OrganizadorController {
    private $organizador;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->organizador = new Organizador();
    }
    
    public function index() {
        $organizadores = $this->organizador->findAllWithDetails();
        include __DIR__ . '/../views/organizadores/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'contacto' => $_POST['contacto'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'sitio_web' => $_POST['sitio_web'],
                'ciudad_id' => $_POST['ciudad_id'] ?: null,
                'provincia_id' => $_POST['provincia_id'] ?: null,
                'pais_id' => $_POST['pais_id'] ?: null,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->organizador->create($data)) {
                header('Location: ' . BASE_URL . 'organizadores?success=created');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/organizadores/create.php';
    }
    
    public function edit($id) {
        $organizador = $this->organizador->findById($id);
        if (!$organizador) {
            header('Location: ' . BASE_URL . 'organizadores?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'contacto' => $_POST['contacto'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'sitio_web' => $_POST['sitio_web'],
                'ciudad_id' => $_POST['ciudad_id'] ?: null,
                'provincia_id' => $_POST['provincia_id'] ?: null,
                'pais_id' => $_POST['pais_id'] ?: null,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->organizador->update($id, $data)) {
                header('Location: ' . BASE_URL . 'organizadores?success=updated');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/organizadores/edit.php';
    }
    
    public function delete($id) {
        if ($this->organizador->delete($id)) {
            header('Location: ' . BASE_URL . 'organizadores?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'organizadores?error=delete_failed');
        }
        exit;
    }
    
    private function loadFormData() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $this->provincias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
    }
}