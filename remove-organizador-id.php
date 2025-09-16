<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Eliminando organizador_id de eventos</h2>";
    
    // Primero eliminar la foreign key constraint
    $sql1 = "ALTER TABLE eventos DROP FOREIGN KEY eventos_ibfk_1";
    try {
        $db->exec($sql1);
        echo "✅ Foreign key constraint eliminada<br>";
    } catch (Exception $e) {
        echo "⚠️ Foreign key ya eliminada o no existe<br>";
    }
    
    // Eliminar columna organizador_id
    $sql2 = "ALTER TABLE eventos DROP COLUMN organizador_id";
    $db->exec($sql2);
    echo "✅ Columna organizador_id eliminada de eventos<br>";
    
    echo "<br><strong>¡Eliminación completada!</strong><br>";
    echo "<a href='check-tables.php'>Ver estructura actualizada</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>