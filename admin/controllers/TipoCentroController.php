<?php

class TipoCentroController {
    private $tipo;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->tipo = new TipoCentro();
    }
    
    public function index() {
        $tipos = $this->tipo->findAll();
        include __DIR__ . '/../views/tipos-centros/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->tipo->create($data)) {
                header('Location: ' . BASE_URL . 'tipos-centros?success=created');
                exit;
            }
        }
        
        include __DIR__ . '/../views/tipos-centros/create.php';
    }
    
    public function edit($id) {
        $tipo = $this->tipo->findById($id);
        if (!$tipo) {
            header('Location: ' . BASE_URL . 'tipos-centros?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->tipo->update($id, $data)) {
                header('Location: ' . BASE_URL . 'tipos-centros?success=updated');
                exit;
            }
        }
        
        include __DIR__ . '/../views/tipos-centros/edit.php';
    }
    
    public function delete($id) {
        if ($this->tipo->delete($id)) {
            header('Location: ' . BASE_URL . 'tipos-centros?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'tipos-centros?error=delete_failed');
        }
        exit;
    }
}