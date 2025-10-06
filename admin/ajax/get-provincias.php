<?php
require_once '../config/database.php';

header('Content-Type: application/json');

try {
    $paisId = $_GET['pais_id'] ?? null;
    
    if (!$paisId) {
        echo json_encode(['error' => 'No country ID provided']);
        exit;
    }
    
    $database = new Database();
    $db = $database->getConnection();
    $stmt = $db->prepare("SELECT id, nombre FROM provincias WHERE pais_id = ? ORDER BY nombre");
    $stmt->execute([$paisId]);
    $provincias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($provincias);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>