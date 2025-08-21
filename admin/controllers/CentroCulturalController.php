<?php

class CentroCulturalController {
    private $centro;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->centro = new CentroCultural();
    }
    
    public function index() {
        $centros = $this->centro->findAllWithDetails();
        include __DIR__ . '/../views/centros/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'resumen' => $_POST['resumen'],
                'descripcion' => $_POST['descripcion'],
                'direccion' => $_POST['direccion'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'sitio_web' => $_POST['sitio_web'],
                'tipo_centro_id' => $_POST['tipo_centro_id'] ?: null,
                'ciudad_id' => $_POST['ciudad_id'] ?: null,
                'provincia_id' => $_POST['provincia_id'] ?: null,
                'pais_id' => $_POST['pais_id'] ?: null,
                'destacado' => isset($_POST['destacado']) ? 1 : 0,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->centro->create($data)) {
                header('Location: ' . BASE_URL . 'centros?success=created');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/centros/create.php';
    }
    
    public function edit($id) {
        $centro = $this->centro->findById($id);
        if (!$centro) {
            header('Location: ' . BASE_URL . 'centros?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'resumen' => $_POST['resumen'],
                'descripcion' => $_POST['descripcion'],
                'direccion' => $_POST['direccion'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'sitio_web' => $_POST['sitio_web'],
                'tipo_centro_id' => $_POST['tipo_centro_id'] ?: null,
                'ciudad_id' => $_POST['ciudad_id'] ?: null,
                'provincia_id' => $_POST['provincia_id'] ?: null,
                'pais_id' => $_POST['pais_id'] ?: null,
                'destacado' => isset($_POST['destacado']) ? 1 : 0,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->centro->update($id, $data)) {
                header('Location: ' . BASE_URL . 'centros?success=updated');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/centros/edit.php';
    }
    
    public function delete($id) {
        if ($this->centro->delete($id)) {
            header('Location: ' . BASE_URL . 'centros?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'centros?error=delete_failed');
        }
        exit;
    }
    
    private function loadFormData() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT * FROM tipos_centros ORDER BY nombre");
        $this->tipos_centros = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $this->provincias = $stmt->fetchAll();
        
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
    }
}