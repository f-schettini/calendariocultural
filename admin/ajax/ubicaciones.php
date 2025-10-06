<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    switch ($action) {
        case 'provincias':
            $pais_id = $_GET['pais_id'] ?? 0;
            $stmt = $db->prepare("SELECT id, nombre FROM provincias WHERE pais_id = ? ORDER BY nombre");
            $stmt->execute([$pais_id]);
            echo json_encode($stmt->fetchAll());
            break;
            
        case 'ciudades':
            $provincia_id = $_GET['provincia_id'] ?? 0;
            $stmt = $db->prepare("SELECT id, nombre FROM ciudades WHERE provincia_id = ? ORDER BY nombre");
            $stmt->execute([$provincia_id]);
            echo json_encode($stmt->fetchAll());
            break;
            
        case 'ciudades_por_pais':
            $pais_id = $_GET['pais_id'] ?? 0;
            $stmt = $db->prepare("SELECT id, nombre FROM ciudades WHERE pais_id = ? ORDER BY nombre");
            $stmt->execute([$pais_id]);
            echo json_encode($stmt->fetchAll());
            break;
            
        default:
            echo json_encode(['error' => 'Acción no válida']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>