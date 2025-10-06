<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Ciudad.php';
require_once __DIR__ . '/../models/Pais.php';

class CiudadController extends BaseController {
    private $paisModel;
    
    public function __construct() {
        parent::__construct('Ciudad', 'ciudades');
        $this->paisModel = new Pais();
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $id = $this->model->create($data);
                logMessage("Created ciudad with ID: $id");
                header('Location: ' . BASE_URL . '?page=ciudades&success=created');
                exit;
            } catch (Exception $e) {
                $this->handleError($e);
                $this->renderForm('create', ['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->renderForm('create');
    }
    
    public function edit($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=ciudades&error=missing_id');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->validateInput($_POST);
                $this->model->update($id, $data);
                logMessage("Updated ciudad with ID: $id");
                header('Location: ' . BASE_URL . '?page=ciudades&success=updated');
                exit;
            } catch (Exception $e) {
                $this->handleError($e);
                $ciudad = $this->model->getById($id);
                $this->renderForm('edit', ['error' => $e->getMessage(), 'ciudad' => $ciudad]);
                return;
            }
        }
        
        try {
            $ciudad = $this->model->getById($id);
            if (!$ciudad) {
                header('Location: ' . BASE_URL . '?page=ciudades&error=not_found');
                exit;
            }
            $this->renderForm('edit', compact('ciudad'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    private function renderForm($view, $data = []) {
        $paises = $this->paisModel->getAll();
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        $stmt = $db->query("SELECT * FROM provincias ORDER BY nombre");
        $provincias = $stmt->fetchAll();
        $this->render($view, array_merge(compact('paises', 'provincias'), $data));
    }
    
    public function index() {
        try {
            // Get cities with province and country info, ordered hierarchically
            require_once __DIR__ . '/../config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            $sql = "SELECT c.*, p.nombre as provincia_nombre, pa.nombre as pais_nombre 
                    FROM ciudades c 
                    LEFT JOIN provincias p ON c.provincia_id = p.id 
                    LEFT JOIN paises pa ON c.pais_id = pa.id 
                    ORDER BY pa.nombre ASC, p.nombre ASC, c.nombre ASC";
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $items = $stmt->fetchAll();
            
            $this->render('index', compact('items'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=ciudades&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=ciudades&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=ciudades&error=delete_failed');
            exit;
        }
    }
    
    public function getProvinciasByPais() {
        try {
            $paisId = $_GET['pais_id'] ?? null;
            
            if (!$paisId) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'No country ID provided']);
                exit;
            }
            
            require_once __DIR__ . '/../config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            $stmt = $db->prepare("SELECT id, nombre FROM provincias WHERE pais_id = ? ORDER BY nombre");
            $stmt->execute([$paisId]);
            $provincias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            header('Content-Type: application/json');
            echo json_encode($provincias);
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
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
        
        if (empty($data['pais_id'])) {
            $errors[] = 'El país es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return [
            'nombre' => trim($data['nombre']),
            'provincia_id' => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'pais_id' => (int)$data['pais_id']
        ];
    }
}