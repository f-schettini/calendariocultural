<?php
abstract class BaseController {
    protected $model;
    protected $viewPath;
    protected $modelName;
    
    public function __construct($modelClass, $viewPath) {
        $this->model = new $modelClass();
        $this->viewPath = $viewPath;
        $this->modelName = strtolower(str_replace('Controller', '', get_class($this)));
    }
    
    public function index() {
        try {
            if (method_exists($this->model, 'getAllWithRelations')) {
                $items = $this->model->getAllWithRelations();
            } else {
                $items = $this->model->getAll();
            }
            $this->render('index', compact('items'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                
                logMessage("Created {$this->modelName} with ID: $id");
                $this->redirect('?success=created');
            } catch (Exception $e) {
                $this->handleError($e);
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->render('create');
    }
    
    public function edit($id) {
        if (!$id) {
            $this->redirect('?error=missing_id');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                
                logMessage("Updated {$this->modelName} with ID: $id");
                $this->redirect('?success=updated');
            } catch (Exception $e) {
                $this->handleError($e);
                $item = $this->model->getById($id);
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item]);
                return;
            }
        }
        
        try {
            $item = $this->model->getById($id);
            if (!$item) {
                $this->redirect('?error=not_found');
                return;
            }
            $this->render('edit', compact('item'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function delete($id) {
        if (!$id) {
            $this->redirect('?error=missing_id');
            return;
        }
        
        try {
            $this->model->delete($id);
            logMessage("Deleted {$this->modelName} with ID: $id");
            $this->redirect('?success=deleted');
        } catch (Exception $e) {
            $this->handleError($e);
            $this->redirect('?error=delete_failed');
        }
    }
    
    protected function render($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . "/../views/{$this->viewPath}/{$view}.php";
        
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            throw new Exception("View not found: {$viewFile}");
        }
    }
    
    protected function redirect($params = '') {
        $pageMap = [
            'evento' => 'eventos',
            'pais' => 'paises',
            'provincia' => 'provincias',
            'ciudad' => 'ciudades',
            'categoriaevento' => 'categorias-eventos',
            'centrocultural' => 'centros',
            'usuariorol' => 'roles',
            'usuario' => 'usuarios',
            'organizador' => 'organizadores',
            'noticia' => 'noticias',
            'categorianoticia' => 'categorias-noticias',
            'imagen' => 'imagenes',
            'tipocentro' => 'tipos-centros',
            'tag' => 'tags'
        ];
        
        $modelKey = strtolower($this->modelName);
        $page = $pageMap[$modelKey] ?? $modelKey . 's';
        $url = BASE_URL . "?page={$page}" . $params;
        header("Location: $url");
        exit;
    }
    
    protected function handleError($e) {
        logMessage("Error in {$this->modelName}: " . $e->getMessage(), 'error');
        if (AdminEnvironment::current() === 'development') {
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
    
    abstract protected function validateInput($data);
}