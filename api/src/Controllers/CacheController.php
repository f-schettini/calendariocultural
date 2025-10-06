<?php

require_once __DIR__ . '/../Utils/Response.php';

class CacheController {
    
    public function clear() {
        try {
            $cleared = clearSiteGroundCache();
            
            if ($cleared) {
                Response::success(null, 'Cache cleared successfully');
            } else {
                Response::success(null, 'Cache clear attempted (may not be in production)');
            }
            
        } catch (Exception $e) {
            error_log("Error clearing cache: " . $e->getMessage());
            Response::error('Error clearing cache');
        }
    }
    
    public function status() {
        try {
            $status = [
                'environment' => IS_PRODUCTION ? 'production' : 'development',
                'cache_enabled' => IS_PRODUCTION,
                'timestamp' => date('Y-m-d H:i:s')
            ];
            
            Response::success($status, 'Cache status retrieved');
            
        } catch (Exception $e) {
            error_log("Error getting cache status: " . $e->getMessage());
            Response::error('Error getting cache status');
        }
    }
}