<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/CategoriaEvento.php';

class CategoriaEventoController extends BaseController {
    
    public function __construct() {
        parent::__construct('CategoriaEvento', 'categorias-eventos');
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
            'descripcion' => trim($data['descripcion'] ?? ''),
            'categoria_padre_id' => !empty($data['categoria_padre_id']) ? (int)$data['categoria_padre_id'] : null,
            'color' => $data['color'] ?? '#007bff',
            'icono' => trim($data['icono'] ?? ''),
            'estado' => isset($data['estado']) ? 1 : 0,
            'usuario_modifica' => $_SESSION['user_id'] ?? 1
        ];
    }
}