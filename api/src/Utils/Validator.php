<?php

class Validator {
    
    public static function validateRequired($data, $fields) {
        $errors = [];
        
        foreach ($fields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                $errors[] = "El campo '{$field}' es requerido";
            }
        }
        
        return $errors;
    }
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function validateDate($date, $format = 'Y-m-d H:i:s') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    public static function validateImage($file) {
        $errors = [];
        
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $errors[] = 'No se ha subido ningún archivo';
            return $errors;
        }
        
        if ($file['size'] > MAX_FILE_SIZE) {
            $errors[] = 'El archivo es demasiado grande. Máximo ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB';
        }
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
            $errors[] = 'Tipo de archivo no permitido. Solo se permiten: ' . implode(', ', ALLOWED_IMAGE_TYPES);
        }
        
        return $errors;
    }
    
    public static function sanitizeString($string) {
        return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
    }
    
    public static function validateEventData($data) {
        $errors = [];
        
        // Campos requeridos
        $required = ['titulo', 'fecha_inicio', 'categoria_id', 'ciudad_id', 'pais_id'];
        $errors = array_merge($errors, self::validateRequired($data, $required));
        
        // Validar fechas
        if (isset($data['fecha_inicio']) && !self::validateDate($data['fecha_inicio'])) {
            $errors[] = 'Formato de fecha de inicio inválido';
        }
        
        if (isset($data['fecha_fin']) && !empty($data['fecha_fin']) && !self::validateDate($data['fecha_fin'])) {
            $errors[] = 'Formato de fecha de fin inválido';
        }
        
        // Validar precio
        if (isset($data['precio']) && !is_numeric($data['precio'])) {
            $errors[] = 'El precio debe ser un número válido';
        }
        
        return $errors;
    }
    
    public static function validateUserData($data) {
        $errors = [];
        
        $required = ['usuario', 'email', 'clave', 'usuarios_roles_id'];
        $errors = array_merge($errors, self::validateRequired($data, $required));
        
        if (isset($data['email']) && !self::validateEmail($data['email'])) {
            $errors[] = 'Formato de email inválido';
        }
        
        if (isset($data['clave']) && strlen($data['clave']) < 6) {
            $errors[] = 'La clave debe tener al menos 6 caracteres';
        }
        
        return $errors;
    }
}