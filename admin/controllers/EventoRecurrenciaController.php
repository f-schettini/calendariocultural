<?php

class EventoRecurrenciaController {
    private $model;
    private $eventoModel;
    
    public function __construct() {
        $this->model = new EventoRecurrencia();
        $this->eventoModel = new Evento();
    }
    
    public function index() {
        $page = (int)($_GET['page'] ?? 1);
        $recurrencias = $this->model->getAll($page);
        $total = $this->model->count();
        
        $title = 'Recurrencia de Eventos';
        include 'views/eventos-recurrencia/index.php';
    }
    
    public function create() {
        if ($_POST) {
            if ($this->model->create($_POST)) {
                header('Location: ' . BASE_URL . 'eventos-recurrencia?success=created');
                exit;
            }
        }
        
        $eventos = $this->eventoModel->getAll(1, 1000);
        $title = 'Crear Recurrencia de Evento';
        include 'views/eventos-recurrencia/create.php';
    }
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $recurrencia = $this->model->getById($id);
        
        if (!$recurrencia) {
            header('Location: ' . BASE_URL . 'eventos-recurrencia');
            exit;
        }
        
        if ($_POST) {
            if ($this->model->update($id, $_POST)) {
                header('Location: ' . BASE_URL . 'eventos-recurrencia?success=updated');
                exit;
            }
        }
        
        $eventos = $this->eventoModel->getAll(1, 1000);
        $title = 'Editar Recurrencia de Evento';
        include 'views/eventos-recurrencia/edit.php';
    }
    
    public function delete() {
        $id = $_GET['id'] ?? 0;
        if ($this->model->delete($id)) {
            header('Location: ' . BASE_URL . 'eventos-recurrencia?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'eventos-recurrencia');
        }
        exit;
    }
}