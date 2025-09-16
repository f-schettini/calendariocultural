<?php
require_once '../config/config.php';
require_once '../config/Database.php';

header('Content-Type: application/json');

if (!isset($_GET['centro_id']) || empty($_GET['centro_id'])) {
    echo json_encode(['error' => 'ID de centro requerido']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    $sql = "SELECT cc.*, tc.nombre as tipo_nombre, c.nombre as ciudad_nombre, p.nombre as provincia_nombre, pa.nombre as pais_nombre
            FROM centros_culturales cc
            LEFT JOIN tipos_centros tc ON cc.tipo_centro_id = tc.id
            LEFT JOIN ciudades c ON cc.ciudad_id = c.id
            LEFT JOIN provincias p ON cc.provincia_id = p.id
            LEFT JOIN paises pa ON cc.pais_id = pa.id
            WHERE cc.id = ?";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$_GET['centro_id']]);
    $centro = $stmt->fetch();
    
    if ($centro) {
        echo json_encode($centro);
    } else {
        echo json_encode(['error' => 'Centro no encontrado']);
    }
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>