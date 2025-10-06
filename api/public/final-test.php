<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once __DIR__ . '/../config/db-connection.php';
    $db = new DbConnection();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM eventos WHERE estado = 1");
    $stmt->execute();
    $result = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'message' => 'New database connection working',
        'total_events' => $result['total']
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>