<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Pais.php';

class PaisController extends BaseController {
    
    public function __construct() {
        parent::__construct('Pais', 'paises');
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
            'codigo' => strtoupper(trim($data['codigo'] ?? '')),
            'continente' => trim($data['continente'] ?? ''),
            'moneda' => trim($data['moneda'] ?? ''),
            'idioma' => trim($data['idioma'] ?? '')
        ];
    }
}