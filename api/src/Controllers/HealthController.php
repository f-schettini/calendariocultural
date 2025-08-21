<?php

class HealthController {
    
    public function check() {
        Response::success([
            'status' => 'OK',
            'timestamp' => date('Y-m-d H:i:s'),
            'version' => '1.0.0'
        ], 'API funcionando correctamente');
    }
}