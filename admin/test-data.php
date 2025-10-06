<?php
require_once __DIR__ . '/../app-config.php';
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<h3>Test Database Connection</h3>";
    echo "Environment: " . (IS_PRODUCTION ? 'Production' : 'Development') . "<br>";
    
    // Test paises
    $stmt = $db->query("SELECT COUNT(*) as count FROM paises");
    $count = $stmt->fetch();
    echo "Países: " . $count['count'] . "<br>";
    
    if ($count['count'] > 0) {
        $stmt = $db->query("SELECT * FROM paises LIMIT 5");
        $paises = $stmt->fetchAll();
        echo "Primeros países:<br>";
        foreach ($paises as $pais) {
            echo "- " . $pais['nombre'] . "<br>";
        }
    }
    
    // Test provincias
    $stmt = $db->query("SELECT COUNT(*) as count FROM provincias");
    $count = $stmt->fetch();
    echo "<br>Provincias: " . $count['count'] . "<br>";
    
    // Test ciudades
    $stmt = $db->query("SELECT COUNT(*) as count FROM ciudades");
    $count = $stmt->fetch();
    echo "Ciudades: " . $count['count'] . "<br>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>