<?php

class TagController {
    private $model;
    
    public function __construct() {
        $this->model = new Tag();
    }
    
    public function index() {
        $page = (int)($_GET['page'] ?? 1);
        $tags = $this->model->getAll($page);
        $total = $this->model->count();
        
        $title = 'Tags';
        include 'views/tags/index.php';
    }
    
    public function create() {
        if ($_POST) {
            if ($this->model->create($_POST)) {
                header('Location: ' . BASE_URL . 'tags?success=created');
                exit;
            }
        }
        
        $title = 'Crear Tag';
        include 'views/tags/create.php';
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $tag = $this->model->getById($id);
        
        if (!$tag) {
            header('Location: ' . BASE_URL . 'tags');
            exit;
        }
        
        if ($_POST) {
            if ($this->model->update($id, $_POST)) {
                header('Location: ' . BASE_URL . 'tags?success=updated');
                exit;
            }
        }
        
        $title = 'Editar Tag';
        include 'views/tags/edit.php';
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        if ($this->model->delete($id)) {
            header('Location: ' . BASE_URL . 'tags?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'tags');
        }
        exit;
    }
}