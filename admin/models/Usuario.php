<?php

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
}