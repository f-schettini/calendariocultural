<?php
require_once '../config/database.php';

header('Content-Type: application/json');

try {
    $provinciaId = $_GET['provincia_id'] ?? null;
    
    if (!$provinciaId) {
        echo json_encode(['error' => 'No province ID provided']);
        exit;
    }
    
    $database = new Database();
    $db = $database->getConnection();
    $stmt = $db->prepare("SELECT id, nombre FROM ciudades WHERE provincia_id = ? ORDER BY nombre");
    $stmt->execute([$provinciaId]);
    $ciudades = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($ciudades);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>