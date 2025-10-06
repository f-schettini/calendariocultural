<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    echo json_encode([
        'status' => 'API working',
        'timestamp' => date('Y-m-d H:i:s'),
        'host' => $_SERVER['HTTP_HOST'] ?? 'unknown'
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>