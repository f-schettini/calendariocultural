<?php

class ImagenController {
    private $model;
    
    public function __construct() {
        $this->model = new Imagen();
    }
    
    public function index() {
        $page = (int)($_GET['page'] ?? 1);
        $imagenes = $this->model->getAll($page);
        $total = $this->model->count();
        
        $title = 'Imágenes';
        include 'views/imagenes/index.php';
    }
    
    public function create() {
        if ($_POST) {
            if ($this->model->create($_POST)) {
                header('Location: ' . BASE_URL . 'imagenes?success=created');
                exit;
            }
        }
        
        $title = 'Crear Imagen';
        include 'views/imagenes/create.php';
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $imagen = $this->model->getById($id);
        
        if (!$imagen) {
            header('Location: ' . BASE_URL . 'imagenes');
            exit;
        }
        
        if ($_POST) {
            if ($this->model->update($id, $_POST)) {
                header('Location: ' . BASE_URL . 'imagenes?success=updated');
                exit;
            }
        }
        
        $title = 'Editar Imagen';
        include 'views/imagenes/edit.php';
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        if ($this->model->delete($id)) {
            header('Location: ' . BASE_URL . 'imagenes?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'imagenes');
        }
        exit;
    }
}