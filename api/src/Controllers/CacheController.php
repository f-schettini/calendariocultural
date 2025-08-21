<?php

class CacheController {
    
    public function flush() {
        $result = Cache::flush();
        
        if ($result) {
            Response::success(null, 'Cache limpiado exitosamente');
        } else {
            Response::error('Error al limpiar cache o Redis no disponible');
        }
    }
    
    public function status() {
        $status = [
            'redis_available' => extension_loaded('redis'),
            'cache_enabled' => Cache::get('test') !== null || Cache::set('test', 'ok', 1)
        ];
        
        Response::success($status, 'Estado del cache');
    }
}