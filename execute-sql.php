<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Ejecutando SQL para agregar provincia_id a noticias</h2>";
    
    // Agregar columna provincia_id
    $sql1 = "ALTER TABLE noticias ADD COLUMN provincia_id INT(11) NULL AFTER pais_id";
    $db->exec($sql1);
    echo "✅ Columna provincia_id agregada<br>";
    
    // Agregar índice
    $sql2 = "ALTER TABLE noticias ADD INDEX idx_provincia_id (provincia_id)";
    $db->exec($sql2);
    echo "✅ Índice idx_provincia_id agregado<br>";
    
    echo "<br><strong>¡SQL ejecutado exitosamente!</strong><br>";
    echo "<a href='check-tables.php'>Ver estructura actualizada de tablas</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>