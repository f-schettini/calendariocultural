<?php

class CentroController extends BaseController {
    protected $modelName = 'CentroCultural';
    protected $viewPath = 'centros';
    
    public function __construct() {
        parent::__construct('CentroCultural', 'centros');
    }
    
    protected function getValidationRules() {
        return [
            'nombre' => ['required', 'max:255']
        ];
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['nombre'])) {
            $errors[] = 'El nombre es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return $data;
    }
}