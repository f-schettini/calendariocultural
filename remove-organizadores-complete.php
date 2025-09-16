<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Eliminando tabla organizadores y todas sus referencias</h2>";
    
    // 1. Eliminar foreign key constraint de eventos
    try {
        $sql1 = "ALTER TABLE eventos DROP FOREIGN KEY eventos_ibfk_1";
        $db->exec($sql1);
        echo "✅ Foreign key constraint eliminada<br>";
    } catch (Exception $e) {
        echo "⚠️ Foreign key ya eliminada o no existe<br>";
    }
    
    // 2. Eliminar columna organizador_id de eventos
    try {
        $sql2 = "ALTER TABLE eventos DROP COLUMN organizador_id";
        $db->exec($sql2);
        echo "✅ Columna organizador_id eliminada de eventos<br>";
    } catch (Exception $e) {
        echo "⚠️ Columna organizador_id ya eliminada: " . $e->getMessage() . "<br>";
    }
    
    // 3. Eliminar tabla organizadores
    $sql3 = "DROP TABLE IF EXISTS organizadores";
    $db->exec($sql3);
    echo "✅ Tabla organizadores eliminada<br>";
    
    echo "<br><strong>¡Eliminación completa exitosa!</strong><br>";
    echo "<a href='check-tables.php'>Ver estructura actualizada</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>