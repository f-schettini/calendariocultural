<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController extends BaseController {
    
    public function __construct() {
        parent::__construct('Usuario', 'usuarios');
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['usuario'])) {
            $errors[] = 'El nombre de usuario es requerido';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'El email es requerido';
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no es válido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        $result = [
            'usuario' => trim($data['usuario']),
            'email' => trim($data['email']),
            'estado' => isset($data['estado']) ? 1 : 0
        ];
        
        if (!empty($data['clave'])) {
            $result['clave'] = password_hash($data['clave'], PASSWORD_DEFAULT);
        }
        
        return $result;
    }
}