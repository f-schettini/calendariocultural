<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Verificando foreign keys y datos</h2>";
    
    // Verificar categorías disponibles
    echo "<h3>Categorías de eventos disponibles:</h3>";
    $stmt = $db->query("SELECT id, nombre FROM categorias_eventos ORDER BY id");
    $categorias = $stmt->fetchAll();
    
    if ($categorias) {
        foreach ($categorias as $cat) {
            echo "ID: {$cat['id']} - {$cat['nombre']}<br>";
        }
    } else {
        echo "❌ No hay categorías de eventos disponibles<br>";
    }
    
    // Verificar centros culturales
    echo "<h3>Centros culturales disponibles:</h3>";
    $stmt = $db->query("SELECT id, nombre FROM centros_culturales ORDER BY id");
    $centros = $stmt->fetchAll();
    
    if ($centros) {
        foreach ($centros as $centro) {
            echo "ID: {$centro['id']} - {$centro['nombre']}<br>";
        }
    } else {
        echo "❌ No hay centros culturales disponibles<br>";
    }
    
    // Verificar foreign keys de eventos
    echo "<h3>Foreign keys de la tabla eventos:</h3>";
    $stmt = $db->query("SHOW CREATE TABLE eventos");
    $result = $stmt->fetch();
    echo "<pre>" . htmlspecialchars($result['Create Table']) . "</pre>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>