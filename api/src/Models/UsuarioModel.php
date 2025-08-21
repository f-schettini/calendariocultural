<?php

require_once __DIR__ . '/BaseModel.php';

// Ensure password functions are available (PHP 5.5+)
if (!function_exists('password_hash')) {
    throw new Exception('password_hash function not available. PHP 5.5+ required.');
}

/**
 * @param string $password
 * @param int $algo
 * @param array $options
 * @return string
 */
if (!function_exists('password_hash')) {
    function password_hash($password, $algo, $options = []) {}
}

/**
 * @param string $password
 * @param string $hash
 * @return bool
 */
if (!function_exists('password_verify')) {
    function password_verify($password, $hash) {}
}

class UsuarioModel extends BaseModel {
    
    protected $table = 'usuarios';
    
    public function findByEmail($email) {
        $query = "SELECT u.*, ur.nombre as rol_nombre, ur.permisos 
                  FROM usuarios u 
                  JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                  WHERE u.email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        
        return $stmt->fetch();
    }
    
    public function findByUsername($username) {
        $query = "SELECT u.*, ur.nombre as rol_nombre, ur.permisos 
                  FROM usuarios u 
                  JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                  WHERE u.usuario = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$username]);
        
        return $stmt->fetch();
    }
    
    public function findByIdWithRole($id) {
        $query = "SELECT u.*, ur.nombre as rol_nombre, ur.permisos 
                  FROM usuarios u 
                  JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                  WHERE u.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }
    
    public function createUser($data) {
        // Hash de la contraseña
        $data['clave'] = password_hash($data['clave'], PASSWORD_DEFAULT);
        
        return $this->create($data);
    }
    
    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE usuarios SET clave = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        
        return $stmt->execute([$hashedPassword, $userId]);
    }
    
    public function verifyPassword($password, $hashedPassword) {
        return password_verify($password, $hashedPassword);
    }
    

    public function findAllWithRoles($limit = 20, $offset = 0) {
        $query = "SELECT u.id, u.usuario, u.email, u.estado, u.fecha_creacion,
                         ur.nombre as rol_nombre
                  FROM usuarios u 
                  JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                  ORDER BY u.fecha_creacion DESC
                  LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$limit, $offset]);
        
        return $stmt->fetchAll();
    }
}