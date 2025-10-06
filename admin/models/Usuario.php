<?php
require_once __DIR__ . '/BaseModel.php';

class Usuario extends BaseModel {
    protected $table = 'usuarios';
    
    public function authenticate($email, $password) {
        $sql = "SELECT * FROM usuarios WHERE email = ? AND estado = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && isset($user['clave'])) {
            // Verificar si la contraseña está hasheada o en texto plano
            if (password_verify($password, $user['clave']) || $password === $user['clave']) {
                return $user;
            }
        }
        
        return false;
    }
    
    public function getAllWithRelations() {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                LEFT JOIN usuarios_roles r ON u.usuarios_roles_id = r.id 
                ORDER BY u.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        $sql = "INSERT INTO usuarios (usuario, email, clave, usuarios_roles_id, estado) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['usuario'] ?? '',
            $data['email'] ?? '',
            $data['clave'] ?? '',
            $data['usuarios_roles_id'] ?? 1,
            $data['estado'] ?? 1
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        // Si no hay contraseña, no la actualizamos
        if (empty($data['clave'])) {
            $sql = "UPDATE usuarios SET usuario = ?, email = ?, usuarios_roles_id = ?, estado = ? WHERE id = ?";
            return $this->db->prepare($sql)->execute([
                $data['usuario'] ?? '',
                $data['email'] ?? '',
                $data['usuarios_roles_id'] ?? 1,
                $data['estado'] ?? 1,
                $id
            ]);
        } else {
            $sql = "UPDATE usuarios SET usuario = ?, email = ?, clave = ?, usuarios_roles_id = ?, estado = ? WHERE id = ?";
            return $this->db->prepare($sql)->execute([
                $data['usuario'] ?? '',
                $data['email'] ?? '',
                $data['clave'],
                $data['usuarios_roles_id'] ?? 1,
                $data['estado'] ?? 1,
                $id
            ]);
        }
    }
}
