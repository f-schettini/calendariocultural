<?php

class Response {
    
    public static function json($data = null, $message = '', $success = true, $statusCode = 200, $pagination = null) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        
        $response = [
            'success' => $success,
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        if ($pagination !== null) {
            $response['pagination'] = $pagination;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public static function success($data = null, $message = 'Operación exitosa', $pagination = null) {
        self::json($data, $message, true, 200, $pagination);
    }
    
    public static function error($message = 'Error interno del servidor', $statusCode = 500, $data = null) {
        self::json($data, $message, false, $statusCode);
    }
    
    public static function notFound($message = 'Recurso no encontrado') {
        self::error($message, 404);
    }
    
    public static function unauthorized($message = 'No autorizado') {
        self::error($message, 401);
    }
    
    public static function forbidden($message = 'Acceso denegado') {
        self::error($message, 403);
    }
    
    public static function badRequest($message = 'Solicitud incorrecta') {
        self::error($message, 400);
    }
    
    public static function created($data = null, $message = 'Recurso creado exitosamente') {
        self::json($data, $message, true, 201);
    }
}