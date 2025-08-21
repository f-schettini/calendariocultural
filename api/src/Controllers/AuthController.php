<?php

require_once __DIR__ . '/../Models/UsuarioModel.php';
require_once __DIR__ . '/../Utils/JWT.php';
require_once __DIR__ . '/../Utils/Response.php';
require_once __DIR__ . '/../Utils/Validator.php';


class AuthController {
    
    private $usuarioModel;
    
    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }
    
    public function login() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                Response::badRequest('Datos JSON inválidos');
            }
            
            $errors = Validator::validateRequired($input, ['email', 'clave']);
            if (!empty($errors)) {
                Response::badRequest(implode(', ', $errors));
            }
            
            if (!Validator::validateEmail($input['email'])) {
                Response::badRequest('Formato de email inválido');
            }
            
            $user = $this->usuarioModel->findByEmail($input['email']);
            
            if (!$user || !$this->usuarioModel->verifyPassword($input['clave'], $user['clave'])) {
                Response::unauthorized('Credenciales inválidas');
            }
            
            if ($user['estado'] != 1) {
                Response::forbidden('Usuario inactivo');
            }
            
            // Generar tokens
            $accessToken = JWT::generateAccessToken($user['id'], $user['rol_nombre']);
            $refreshToken = JWT::generateRefreshToken($user['id']);
            

            
            $responseData = [
                'user' => [
                    'id' => $user['id'],
                    'usuario' => $user['usuario'],
                    'email' => $user['email'],
                    'rol' => $user['rol_nombre'],
                    'permisos' => json_decode($user['permisos'], true)
                ],
                'tokens' => [
                    'access_token' => $accessToken,
                    'refresh_token' => $refreshToken,
                    'expires_in' => JWT_ACCESS_EXPIRATION
                ]
            ];
            
            Response::success($responseData, 'Login exitoso');
            
        } catch (Exception $e) {
            error_log("Error en login: " . $e->getMessage());
            Response::error('Error interno del servidor');
        }
    }
    
    public function logout() {
        try {
            $token = JWT::getTokenFromHeader();
            

            
            Response::success(null, 'Logout exitoso');
            
        } catch (Exception $e) {
            Response::success(null, 'Logout exitoso');
        }
    }
    
    public function refresh() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['refresh_token'])) {
                Response::badRequest('Refresh token requerido');
            }
            
            $payload = JWT::decode($input['refresh_token']);
            
            if ($payload['type'] !== 'refresh') {
                Response::unauthorized('Tipo de token inválido');
            }
            
            $user = $this->usuarioModel->findByIdWithRole($payload['user_id']);
            
            if (!$user || $user['estado'] != 1) {
                Response::unauthorized('Usuario no válido');
            }
            
            // Generar nuevo access token
            $newAccessToken = JWT::generateAccessToken($user['id'], $user['rol_nombre']);
            
            $responseData = [
                'access_token' => $newAccessToken,
                'expires_in' => JWT_ACCESS_EXPIRATION
            ];
            
            Response::success($responseData, 'Token renovado exitosamente');
            
        } catch (Exception $e) {
            Response::unauthorized('Refresh token inválido: ' . $e->getMessage());
        }
    }
    
    public function me() {
        try {
            $token = JWT::getTokenFromHeader();
            
            if (!$token) {
                Response::unauthorized('Token requerido');
            }
            
            $payload = JWT::decode($token);
            $user = $this->usuarioModel->findByIdWithRole($payload['user_id']);
            
            if (!$user) {
                Response::notFound('Usuario no encontrado');
            }
            
            $userData = [
                'id' => $user['id'],
                'usuario' => $user['usuario'],
                'email' => $user['email'],
                'estado' => $user['estado'],
                'rol' => $user['rol_nombre'],
                'permisos' => json_decode($user['permisos'], true),
                'fecha_creacion' => $user['fecha_creacion']
            ];
            
            Response::success($userData, 'Información del usuario');
            
        } catch (Exception $e) {
            Response::unauthorized('Token inválido: ' . $e->getMessage());
        }
    }
}