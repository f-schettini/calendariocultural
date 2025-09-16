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
            'centro_cultural' => 'centros',
            'noticia' => 'noticias'
        ];
        
        if (!isset($folderMap[$tipoEntidad])) {
            $errors[] = 'Tipo de entidad no válido';
        }
        
        // Si es creación, el archivo es requerido
        if (!$existingItem && (!isset($files['archivo']) || $files['archivo']['error'] === UPLOAD_ERR_NO_FILE)) {
            $errors[] = 'El archivo de imagen es requerido';
        } else if (isset($files['archivo']) && $files['archivo']['error'] !== UPLOAD_ERR_OK && $files['archivo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadErrors = [
                UPLOAD_ERR_INI_SIZE => 'El archivo excede el tamaño máximo permitido por PHP',
                UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño máximo del formulario',
                UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
                UPLOAD_ERR_NO_TMP_DIR => 'Falta el directorio temporal',
                UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en disco',
                UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida'
            ];
            $errors[] = $uploadErrors[$files['archivo']['error']] ?? 'Error desconocido al subir archivo';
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
            $uploadDir = '../uploads/' . $folderMap[$tipoEntidad] . '/';
            
            // Crear directorio si no existe
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileName = $files['archivo']['name'];
            $uploadPath = $uploadDir . $fileName;
            
            // Verificar si el directorio es escribible
            if (!is_writable($uploadDir)) {
                throw new Exception('El directorio de subida no tiene permisos de escritura: ' . $uploadDir);
            }
            
            // Verificar el archivo temporal
            if (!is_uploaded_file($files['archivo']['tmp_name'])) {
                throw new Exception('El archivo no se subió correctamente');
            }
            
            // Intentar mover el archivo
            if (move_uploaded_file($files['archivo']['tmp_name'], $uploadPath)) {
                $data['nombre_archivo'] = $fileName;
                $data['ruta_archivo'] = '/uploads/' . $folderMap[$tipoEntidad] . '/' . $fileName;
                $data['alt_text'] = $postData['alt_text'] ?: pathinfo($fileName, PATHINFO_FILENAME);
            } else {
                $error = error_get_last();
                throw new Exception('Error al subir el archivo: ' . ($error['message'] ?? 'Error desconocido') . '. Ruta: ' . $uploadPath);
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