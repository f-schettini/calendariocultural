<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? 'list';
$page = (int)($_GET['page'] ?? 1);
$limit = (int)($_GET['limit'] ?? 10);
$search = $_GET['search'] ?? '';

try {
    $db = Database::getInstance()->getConnection();
    
    if ($action === 'list') {
        $offset = ($page - 1) * $limit;
        
        if ($search) {
            $sql = "SELECT * FROM categorias_eventos WHERE nombre LIKE ? OR descripcion LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?";
            $stmt = $db->prepare($sql);
            $stmt->execute(["%$search%", "%$search%", $limit, $offset]);
            $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $countSql = "SELECT COUNT(*) FROM categorias_eventos WHERE nombre LIKE ? OR descripcion LIKE ?";
            $countStmt = $db->prepare($countSql);
            $countStmt->execute(["%$search%", "%$search%"]);
            $total = $countStmt->fetchColumn();
        } else {
            $sql = "SELECT * FROM categorias_eventos ORDER BY id DESC LIMIT ? OFFSET ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$limit, $offset]);
            $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $countSql = "SELECT COUNT(*) FROM categorias_eventos";
            $countStmt = $db->prepare($countSql);
            $countStmt->execute();
            $total = $countStmt->fetchColumn();
        }
        
        $totalPages = ceil($total / $limit);
        
        echo json_encode([
            'success' => true,
            'data' => $categorias,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => (int)$total,
                'limit' => $limit
            ]
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'file' => __FILE__,
            'line' => __LINE__,
            'action' => $action,
            'page' => $page,
            'limit' => $limit,
            'search' => $search
        ]
    ]);
}
?>