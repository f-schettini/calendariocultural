<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Provincia.php';

class ProvinciaController extends BaseController {
    
    public function __construct() {
        parent::__construct('Provincia', 'provincias');
    }
    
    public function index() {
        try {
            // Get provinces with country info, ordered hierarchically
            require_once __DIR__ . '/../config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            $sql = "SELECT p.*, pa.nombre as pais_nombre 
                    FROM provincias p 
                    LEFT JOIN paises pa ON p.pais_id = pa.id 
                    ORDER BY pa.nombre ASC, p.nombre ASC";
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $items = $stmt->fetchAll();
            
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
                header('Location: ' . BASE_URL . '?page=provincias&success=created');
                exit;
            } catch (Exception $e) {
                $paises = $this->getPaises();
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST, 'paises' => $paises]);
                return;
            }
        }
        
        $paises = $this->getPaises();
        $this->render('create', compact('paises'));
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                header('Location: ' . BASE_URL . '?page=provincias&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $paises = $this->getPaises();
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item, 'paises' => $paises]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=provincias&error=not_found');
            exit;
        }
        
        $paises = $this->getPaises();
        $this->render('edit', compact('item', 'paises'));
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=provincias&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=provincias&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=provincias&error=delete_failed');
            exit;
        }
    }
    
    private function getPaises() {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        return $stmt->fetchAll();
    }
    
    public function search() {
        $search = $_GET['search'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        $limit = (int)($_GET['limit'] ?? 10);
        $offset = ($page - 1) * $limit;
        
        if (method_exists($this->model, 'getAllWithRelations')) {
            $items = $this->model->getAllWithRelations($search, $limit, $offset);
        } else {
            if ($search) {
                $items = $this->model->search($search, $limit, $offset);
            } else {
                $items = $this->model->getAll($limit, $offset);
            }
        }
        
        $total = $this->model->count($search);
        
        header('Content-Type: application/json');
        echo json_encode([
            'data' => $items,
            'total' => $total,
            'page' => $page,
            'pages' => ceil($total / $limit)
        ]);
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['nombre'])) {
            $errors[] = 'El nombre es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'nombre' => trim($data['nombre']),
            'pais_id' => $data['pais_id'] ?? null,
            'usuario_modifica' => $_SESSION['user_id'] ?? 1
        ];
    }
}