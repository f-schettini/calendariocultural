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
            'color' => $data['color'] ?? '#007bff',
            'icono' => $data['icono'] ?? '',
            'estado' => isset($data['estado']) ? 1 : 0
        ];
    }
}