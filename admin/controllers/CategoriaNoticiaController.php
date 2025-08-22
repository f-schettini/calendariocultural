<?php

class CategoriaNoticiaController {
    private $model;
    
    public function __construct() {
        $this->model = new CategoriaNoticia();
    }
    
    public function index() {
        $page = (int)($_GET['page'] ?? 1);
        $categorias = $this->model->getAll($page);
        $total = $this->model->count();
        
        $title = 'Categorías de Noticias';
        include 'views/categorias-noticias/index.php';
    }
    
    public function create() {
        if ($_POST) {
            if ($this->model->create($_POST)) {
                header('Location: ' . BASE_URL . 'categorias-noticias?success=created');
                exit;
            }
        }
        
        $title = 'Crear Categoría de Noticia';
        include 'views/categorias-noticias/create.php';
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $categoria = $this->model->getById($id);
        
        if (!$categoria) {
            header('Location: ' . BASE_URL . 'categorias-noticias');
            exit;
        }
        
        if ($_POST) {
            if ($this->model->update($id, $_POST)) {
                header('Location: ' . BASE_URL . 'categorias-noticias?success=updated');
                exit;
            }
        }
        
        $title = 'Editar Categoría de Noticia';
        include 'views/categorias-noticias/edit.php';
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        if ($this->model->delete($id)) {
            header('Location: ' . BASE_URL . 'categorias-noticias?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'categorias-noticias');
        }
        exit;
    }
}