<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Test database connection
    require_once __DIR__ . '/../config/database.php';
    $db = new DatabaseProd();
    $conn = $db->getConnection();
    
    // Test simple query
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM eventos WHERE estado = 1");
    $stmt->execute();
    $result = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'message' => 'Database test successful',
        'total_events' => $result['total']
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}
?>