<?php
require_once 'admin/config/config.php';
require_once 'admin/config/Database.php';

$tables = ['paises', 'provincias', 'ciudades', 'eventos', 'categorias_eventos', 'noticias', 'organizadores', 'centros_culturales', 'tipos_centros', 'usuarios', 'usuarios_roles'];

try {
    $db = Database::getInstance()->getConnection();
    
    foreach ($tables as $table) {
        echo "<h3>Tabla: $table</h3>";
        
        // Mostrar estructura de la tabla
        $stmt = $db->query("DESCRIBE $table");
        $columns = $stmt->fetchAll();
        
        echo "<strong>Columnas:</strong><br>";
        foreach ($columns as $column) {
            echo "- " . $column['Field'] . " (" . $column['Type'] . ")<br>";
        }
        
        // Mostrar algunos datos de ejemplo
        $stmt = $db->query("SELECT * FROM $table LIMIT 3");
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
        }
        echo "<hr>";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>