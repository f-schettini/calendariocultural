<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Provincia.php';

class ProvinciaController extends BaseController {
    
    public function __construct() {
        parent::__construct('Provincia', 'provincias');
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
            'estado' => isset($data['estado']) ? 1 : 0
        ];
    }
}