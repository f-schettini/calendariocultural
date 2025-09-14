<?php

require_once __DIR__ . '/../Utils/Response.php';

class HealthController {
    
    public function check() {
        try {
            // Verificar conexión a base de datos
            require_once __DIR__ . '/../../config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            
            if (!$db) {
                Response::error('Database connection failed', 503);
            }
            
            // Verificar que las tablas principales existen
            $tables = ['eventos', 'paises', 'categorias_eventos'];
            foreach ($tables as $table) {
                $stmt = $db->prepare("SELECT 1 FROM {$table} LIMIT 1");
                $stmt->execute();
            }
            
            $healthData = [
                'status' => 'healthy',
                'timestamp' => date('Y-m-d H:i:s'),
                'database' => 'connected',
                'version' => '1.0.0'
            ];
            
            Response::success($healthData, 'API is healthy');
            
        } catch (Exception $e) {
            error_log("Health check failed: " . $e->getMessage());
            Response::error('Health check failed: ' . $e->getMessage(), 503);
        }
    }
}