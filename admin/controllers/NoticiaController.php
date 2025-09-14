<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Noticia.php';
require_once __DIR__ . '/../models/CategoriaNoticia.php';

class NoticiaController extends BaseController {
    protected $modelName = 'Noticia';
    protected $viewPath = 'noticias';
    
    public function __construct() {
        parent::__construct('Noticia', 'noticias');
    }
    
    protected function getValidationRules() {
        return [
            'titulo' => ['required', 'max:255'],
            'contenido' => ['required']
        ];
    }
    
    protected function validateInput($data) {
        $errors = [];
        
        if (empty($data['titulo'])) {
            $errors[] = 'El título es requerido';
        }
        
        if (empty($data['contenido'])) {
            $errors[] = 'El contenido es requerido';
        }
        
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        
        return $data;
    }
    


}