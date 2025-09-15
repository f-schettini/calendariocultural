<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UsuarioRol.php';

class UsuarioRolController extends BaseController {
    
    public function __construct() {
        parent::__construct('UsuarioRol', 'roles');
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
            'estado' => isset($data['estado']) ? 1 : 0
        ];
    }

}