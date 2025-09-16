<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Actualizando tabla eventos y eliminando organizadores</h2>";
    
    // Agregar columna provincia_id
    $sql1 = "ALTER TABLE eventos ADD COLUMN provincia_id INT(11) NULL AFTER pais_id";
    $db->exec($sql1);
    echo "✅ Columna provincia_id agregada a eventos<br>";
    
    // Agregar índice
    $sql2 = "ALTER TABLE eventos ADD INDEX idx_eventos_provincia_id (provincia_id)";
    $db->exec($sql2);
    echo "✅ Índice idx_eventos_provincia_id agregado<br>";
    
    // Eliminar columna organizador_id
    $sql3 = "ALTER TABLE eventos DROP COLUMN organizador_id";
    $db->exec($sql3);
    echo "✅ Columna organizador_id eliminada de eventos<br>";
    
    // Eliminar tabla organizadores
    $sql4 = "DROP TABLE IF EXISTS organizadores";
    $db->exec($sql4);
    echo "✅ Tabla organizadores eliminada<br>";
    
    echo "<br><strong>¡Actualización completada exitosamente!</strong><br>";
    echo "<a href='check-tables.php'>Ver estructura actualizada de tablas</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>