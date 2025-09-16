<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Eliminando foreign key constraints problemáticos</h2>";
    
    // Eliminar foreign key de categoria_id
    try {
        $sql1 = "ALTER TABLE eventos DROP FOREIGN KEY eventos_ibfk_3";
        $db->exec($sql1);
        echo "✅ Foreign key eventos_ibfk_3 eliminado<br>";
    } catch (Exception $e) {
        echo "⚠️ Foreign key eventos_ibfk_3: " . $e->getMessage() . "<br>";
    }
    
    // Eliminar otros foreign keys problemáticos si existen
    try {
        $sql2 = "ALTER TABLE eventos DROP FOREIGN KEY eventos_ibfk_2";
        $db->exec($sql2);
        echo "✅ Foreign key eventos_ibfk_2 eliminado<br>";
    } catch (Exception $e) {
        echo "⚠️ Foreign key eventos_ibfk_2: " . $e->getMessage() . "<br>";
    }
    
    try {
        $sql3 = "ALTER TABLE eventos DROP FOREIGN KEY eventos_ibfk_4";
        $db->exec($sql3);
        echo "✅ Foreign key eventos_ibfk_4 eliminado<br>";
    } catch (Exception $e) {
        echo "⚠️ Foreign key eventos_ibfk_4: " . $e->getMessage() . "<br>";
    }
    
    echo "<br><strong>¡Foreign keys eliminados!</strong><br>";
    echo "Ahora puedes crear eventos sin restricciones de foreign key.<br>";
    echo "<a href='check-tables.php'>Ver estructura actualizada</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>