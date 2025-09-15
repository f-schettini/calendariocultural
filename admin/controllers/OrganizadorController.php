<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Organizador.php';

class OrganizadorController extends BaseController {
    
    public function __construct() {
        parent::__construct('Organizador', 'organizadores');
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
            'contacto' => trim($data['contacto'] ?? ''),
            'telefono' => trim($data['telefono'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'sitio_web' => trim($data['sitio_web'] ?? ''),
            'ciudad_id' => !empty($data['ciudad_id']) ? (int)$data['ciudad_id'] : null,
            'provincia_id' => !empty($data['provincia_id']) ? (int)$data['provincia_id'] : null,
            'pais_id' => !empty($data['pais_id']) ? (int)$data['pais_id'] : null,
            'estado' => isset($data['estado']) ? 1 : 0,
            'usuario_modifica' => $_SESSION['user_id'] ?? 1
        ];
    }
}