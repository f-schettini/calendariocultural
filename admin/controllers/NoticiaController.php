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
        
        return [
            'titulo' => trim($data['titulo']),
            'resumen' => trim($data['resumen'] ?? ''),
            'contenido' => trim($data['contenido']),
            'categoria_id' => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            'ciudad_id' => !empty($data['ciudad_id']) ? (int)$data['ciudad_id'] : null,
            'pais_id' => !empty($data['pais_id']) ? (int)$data['pais_id'] : null,
            'autor_id' => $_SESSION['user_id'] ?? 1,
            'estado' => isset($data['estado']) ? 1 : 0,
            'destacado' => isset($data['destacado']) ? 1 : 0,
            'fecha_publicacion' => !empty($data['fecha_publicacion']) ? $data['fecha_publicacion'] : date('Y-m-d H:i:s'),
            'usuario_modifica' => $_SESSION['user_id'] ?? 1
        ];
    }
    


}