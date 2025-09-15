<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h3>Tabla: imagenes</h3>";
    
    // Mostrar estructura de la tabla
    $stmt = $db->query("DESCRIBE imagenes");
    $columns = $stmt->fetchAll();
    
    echo "<strong>Columnas:</strong><br>";
    foreach ($columns as $column) {
        echo "- " . $column['Field'] . " (" . $column['Type'] . ")<br>";
    }
    
    // Mostrar algunos datos de ejemplo
    $stmt = $db->query("SELECT * FROM imagenes LIMIT 3");
    $data = $stmt->fetchAll();
    
    if ($data) {
        echo "<strong>Datos de ejemplo:</strong><br>";
        foreach ($data as $row) {
            echo "ID " . $row['id'] . ": ";
            foreach ($row as $key => $value) {
                if ($key !== 'id') {
                    echo "$key=" . substr($value, 0, 20) . " | ";
                }
            }
            echo "<br>";
        }
    } else {
        echo "No hay datos en la tabla<br>";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>