<?php

class PaisController {
    private $pais;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->pais = new Pais();
    }
    
    public function index() {
        $paises = $this->pais->findAll();
        include __DIR__ . '/../views/paises/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'codigo_iso' => $_POST['codigo_iso'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->pais->create($data)) {
                header('Location: ' . BASE_URL . 'paises?success=created');
                exit;
            }
        }
        
        include __DIR__ . '/../views/paises/create.php';
    }
    
    public function edit($id) {
        $pais = $this->pais->findById($id);
        if (!$pais) {
            header('Location: ' . BASE_URL . 'paises?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'codigo_iso' => $_POST['codigo_iso'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->pais->update($id, $data)) {
                header('Location: ' . BASE_URL . 'paises?success=updated');
                exit;
            }
        }
        
        include __DIR__ . '/../views/paises/edit.php';
    }
    
    public function delete($id) {
        if ($this->pais->delete($id)) {
            header('Location: ' . BASE_URL . 'paises?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'paises?error=delete_failed');
        }
        exit;
    }
}