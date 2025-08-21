<?php

class Usuario extends BaseModel {
    protected $table = 'usuarios';
    
    public function authenticate($email, $password) {
        $sql = "SELECT u.*, ur.nombre as rol_nombre, ur.permisos 
                FROM usuarios u 
                JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                WHERE u.email = ? AND u.estado = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['clave'])) {
            return $user;
        }
        return false;
    }
    
    public function findAllWithRoles() {
        $sql = "SELECT u.*, ur.nombre as rol_nombre 
                FROM usuarios u 
                JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id 
                ORDER BY u.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function searchWithRoles($search, $limit = 20, $offset = 0) {
        $sql = "SELECT u.*, ur.nombre as rol_nombre 
                FROM usuarios u 
                JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id
                WHERE u.usuario LIKE ? OR u.email LIKE ? OR ur.nombre LIKE ?
                ORDER BY u.id DESC LIMIT ? OFFSET ?";
        $searchTerm = "%$search%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function countWithRoles($search = '') {
        if ($search) {
            $sql = "SELECT COUNT(*) FROM usuarios u
                    JOIN usuarios_roles ur ON u.usuarios_roles_id = ur.id
                    WHERE u.usuario LIKE ? OR u.email LIKE ? OR ur.nombre LIKE ?";
            $searchTerm = "%$search%";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        } else {
            $sql = "SELECT COUNT(*) FROM usuarios";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchColumn();
    }
}