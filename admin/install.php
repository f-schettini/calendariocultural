<?php
/*require_once 'config/config.php';
require_once 'config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Crear rol de administrador
    $stmt = $db->prepare("INSERT IGNORE INTO usuarios_roles (id, nombre, descripcion, permisos) VALUES (1, 'Super Admin', 'Administrador con todos los permisos', ?)");
    $permisos = json_encode(['create', 'read', 'update', 'delete', 'manage_users']);
    $stmt->execute([$permisos]);
    
    // Crear usuario administrador
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT IGNORE INTO usuarios (id, usuario, email, clave, usuarios_roles_id) VALUES (1, 'admin', 'admin@calendariocultural.org', ?, 1)");
    $stmt->execute([$password]);
    
    echo "✅ Instalación completada<br>";
    echo "📧 Email: admin@calendariocultural.org<br>";
    echo "🔑 Contraseña: admin123<br>";
    echo "<br><a href='login'>Ir al Login</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}*/
?>