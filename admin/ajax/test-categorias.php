<?php
// Test simple para verificar conexión
header('Content-Type: application/json');

try {
    require_once '../config/config.php';
    require_once '../config/database.php';
    
    $db = Database::getInstance()->getConnection();
    
    $sql = "SELECT * FROM categorias_eventos ORDER BY id DESC LIMIT 5";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'count' => count($categorias),
        'data' => $categorias,
        'message' => 'Conexión exitosa'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}
?>