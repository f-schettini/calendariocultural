<?php

class OrganizadorController extends BaseController {
    protected $modelName = 'Organizador';
    protected $viewPath = 'organizadores';
    
    protected function getValidationRules() {
        return [
            'nombre' => ['required', 'max:255'],
            'email' => ['email']
        ];
    }

}