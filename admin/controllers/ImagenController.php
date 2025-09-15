<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Imagen.php';

class ImagenController extends BaseController {
    
    public function __construct() {
        parent::__construct('Imagen', 'imagenes');
    }
    
    public function index() {
        try {
            $items = $this->model->getAll();
            $this->render('index', compact('items'));
        } catch (Exception $e) {
            $this->handleError($e);
        }
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->handleFileUpload($_POST, $_FILES);
                $id = $this->model->create($data);
                header('Location: ' . BASE_URL . '?page=imagenes&success=created');
                exit;
            } catch (Exception $e) {
                $this->render('create', ['error' => $e->getMessage(), 'data' => $_POST]);
                return;
            }
        }
        
        $this->render('create');
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $item = $this->model->getById($id);
                $data = $this->handleFileUpload($_POST, $_FILES, $item);
                $this->model->update($id, $data);
                header('Location: ' . BASE_URL . '?page=imagenes&success=updated');
                exit;
            } catch (Exception $e) {
                $item = $this->model->getById($id);
                $this->render('edit', ['error' => $e->getMessage(), 'item' => $item]);
                return;
            }
        }
        
        $item = $this->model->getById($id);
        if (!$item) {
            header('Location: ' . BASE_URL . '?page=imagenes&error=not_found');
            exit;
        }
        
        $this->render('edit', compact('item'));
    }
    
    public function delete($id) {
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=imagenes&error=missing_id');
            exit;
        }
        
        try {
            $this->model->delete($id);
            header('Location: ' . BASE_URL . '?page=imagenes&success=deleted');
            exit;
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?page=imagenes&error=delete_failed');
            exit;
        }
    }
    
    private function handleFileUpload($postData, $files, $existingItem = null) {
        $errors = [];
        
        // Validar tipo de entidad
        if (empty($postData['tipo_entidad'])) {
            $errors[] = 'El tipo de entidad es requerido';
        }
        
        $tipoEntidad = $postData['tipo_entidad'];
        $folderMap = [
            'evento' => 'eventos',
            'organizador' => 'organizadores', 
            'centro_cultural' => 'centros',
            'noticia' => 'noticias'
        ];
        
        if (!isset($folderMap[$tipoEntidad])) {
            $errors[] = 'Tipo de entidad no válido';
        }
        
        // Si es creación, el archivo es requerido
        if (!$existingItem && (!isset($files['archivo']) || $files['archivo']['error'] === UPLOAD_ERR_NO_FILE)) {
            $errors[] = 'El archivo de imagen es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        $data = [
            'tipo_entidad' => $tipoEntidad,
            'orden' => (int)($postData['orden'] ?? 0),
            'es_principal' => isset($postData['es_principal']) ? 1 : 0
        ];
        
        // Si hay archivo nuevo, procesarlo
        if (isset($files['archivo']) && $files['archivo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../../uploads/' . $folderMap[$tipoEntidad] . '/';
            
            // Crear directorio si no existe
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = $files['archivo']['name'];
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $baseName = pathinfo($fileName, PATHINFO_FILENAME);
            
            // Generar nombre único si ya existe
            $counter = 1;
            $finalFileName = $fileName;
            while (file_exists($uploadDir . $finalFileName)) {
                $finalFileName = $baseName . '_' . $counter . '.' . $fileExtension;
                $counter++;
            }
            
            $uploadPath = $uploadDir . $finalFileName;
            
            if (move_uploaded_file($files['archivo']['tmp_name'], $uploadPath)) {
                $data['nombre_archivo'] = $finalFileName;
                $data['ruta_archivo'] = '/uploads/' . $folderMap[$tipoEntidad] . '/' . $finalFileName;
                $data['alt_text'] = $postData['alt_text'] ?: $baseName;
            } else {
                throw new Exception('Error al subir el archivo');
            }
        } else if ($existingItem) {
            // Mantener datos existentes si no hay archivo nuevo
            $data['nombre_archivo'] = $existingItem['nombre_archivo'];
            $data['ruta_archivo'] = $existingItem['ruta_archivo'];
            $data['alt_text'] = $postData['alt_text'] ?: $existingItem['alt_text'];
        }
        
        return $data;
    }
    
    protected function validateInput($data) {
        // This method is required by BaseController but not used in ImagenController
        // File upload validation is handled in handleFileUpload method
        return $data;
    }
}