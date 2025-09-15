<?php

class RolController extends BaseController {
    protected $modelName = 'UsuarioRol';
    protected $viewPath = 'roles';
    
    public function __construct() {
        parent::__construct('UsuarioRol', 'roles');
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