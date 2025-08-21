<?php

class EventoController {
    private $evento;
    
    public function __construct() {
        AuthController::requireAuth();
        $this->evento = new Evento();
    }
    
    public function index() {
        try {
            $eventos = $this->evento->findAllWithDetails();
        } catch (Exception $e) {
            $eventos = $this->evento->findAll();
        }
        
        include __DIR__ . '/../views/eventos/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titulo' => $_POST['titulo'],
                'resumen' => $_POST['resumen'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin' => $_POST['fecha_fin'] ?: null,
                'precio' => $_POST['precio'] ?: 0,
                'capacidad_maxima' => $_POST['capacidad_maxima'] ?: null,
                'categoria_id' => $_POST['categoria_id'],
                'ciudad_id' => $_POST['ciudad_id'],
                'pais_id' => $_POST['pais_id'],
                'organizador_id' => $_POST['organizador_id'] ?: null,
                'centro_cultural_id' => $_POST['centro_cultural_id'] ?: null,
                'destacado' => isset($_POST['destacado']) ? 1 : 0,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->evento->create($data)) {
                header('Location: ' . BASE_URL . 'eventos?success=created');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/eventos/create.php';
    }
    
    public function edit($id) {
        $evento = $this->evento->findById($id);
        if (!$evento) {
            header('Location: ' . BASE_URL . 'eventos?error=not_found');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titulo' => $_POST['titulo'],
                'resumen' => $_POST['resumen'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin' => $_POST['fecha_fin'] ?: null,
                'precio' => $_POST['precio'] ?: 0,
                'capacidad_maxima' => $_POST['capacidad_maxima'] ?: null,
                'categoria_id' => $_POST['categoria_id'],
                'ciudad_id' => $_POST['ciudad_id'],
                'pais_id' => $_POST['pais_id'],
                'organizador_id' => $_POST['organizador_id'] ?: null,
                'centro_cultural_id' => $_POST['centro_cultural_id'] ?: null,
                'destacado' => isset($_POST['destacado']) ? 1 : 0,
                'usuario_modifica' => $_SESSION['user_id']
            ];
            
            if ($this->evento->update($id, $data)) {
                header('Location: ' . BASE_URL . 'eventos?success=updated');
                exit;
            }
        }
        
        $this->loadFormData();
        include __DIR__ . '/../views/eventos/edit.php';
    }
    
    public function delete($id) {
        if ($this->evento->delete($id)) {
            header('Location: ' . BASE_URL . 'eventos?success=deleted');
        } else {
            header('Location: ' . BASE_URL . 'eventos?error=delete_failed');
        }
        exit;
    }
    
    private function loadFormData() {
        $db = Database::getInstance()->getConnection();
        
        // Cargar categorías
        $stmt = $db->query("SELECT * FROM categorias_eventos WHERE estado = 1 ORDER BY nombre");
        $this->categorias = $stmt->fetchAll();
        
        // Cargar países
        $stmt = $db->query("SELECT * FROM paises ORDER BY nombre");
        $this->paises = $stmt->fetchAll();
        
        // Cargar ciudades
        $stmt = $db->query("SELECT * FROM ciudades ORDER BY nombre");
        $this->ciudades = $stmt->fetchAll();
        
        // Cargar organizadores
        $stmt = $db->query("SELECT * FROM organizadores WHERE estado = 1 ORDER BY nombre");
        $this->organizadores = $stmt->fetchAll();
        
        // Cargar centros culturales
        $stmt = $db->query("SELECT * FROM centros_culturales WHERE estado = 1 ORDER BY nombre");
        $this->centros_culturales = $stmt->fetchAll();
    }
}