<?php

require_once __DIR__ . '/../Utils/JWT.php';
require_once __DIR__ . '/../Utils/Response.php';
require_once __DIR__ . '/../../config/database.php';

class AuthMiddleware {
    
    public static function authenticate() {
        try {
            $token = JWT::getTokenFromHeader();
            
            if (!$token) {
                Response::unauthorized('Token de acceso requerido');
            }
            
            $payload = JWT::decode($token);
            
            if ($payload['type'] !== 'access') {
                Response::unauthorized('Tipo de token inválido');
            }
            
            // Verificar si el token está revocado
            $database = new Database();
            $db = $database->getConnection();
            
            $query = "SELECT revocado FROM jwt_tokens WHERE token_hash = ? AND usuario_id = ?";
            $stmt = $db->prepare($query);
            $tokenHash = hash('sha256', $token);
            $stmt->execute([$tokenHash, $payload['user_id']]);
            
            $tokenRecord = $stmt->fetch();
            
            if ($tokenRecord && $tokenRecord['revocado']) {
                Response::unauthorized('Token revocado');
            }
            
            return $payload;
            
        } catch (Exception $e) {
            Response::unauthorized('Token inválido: ' . $e->getMessage());
        }
    }
    
    public static function checkPermission($requiredPermission) {
        $user = self::authenticate();
        
        // Obtener permisos del usuario
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT ur.permisos FROM usuarios u 
                  JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                  WHERE u.id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$user['user_id']]);
        
        $userRole = $stmt->fetch();
        
        if (!$userRole) {
            Response::forbidden('Usuario no encontrado');
        }
        
        $permissions = json_decode($userRole['permisos'], true);
        
        if (!isset($permissions[$requiredPermission]) || !$permissions[$requiredPermission]) {
            Response::forbidden('No tienes permisos para realizar esta acción');
        }
        
        return $user;
    }
    
    public static function optionalAuth() {
        try {
            $token = JWT::getTokenFromHeader();
            
            if (!$token) {
                return null;
            }
            
            $payload = JWT::decode($token);
            
            if ($payload['type'] !== 'access') {
                return null;
            }
            
            return $payload;
            
        } catch (Exception $e) {
            return null;
        }
    }
}