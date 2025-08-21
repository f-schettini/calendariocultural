<?php

class DocsController {
    
    public function index() {
        // Redirigir a la documentación Swagger UI
        $swaggerPath = '/calendario-cultural/api/public/swagger-ui.html';
        header("Location: $swaggerPath");
        exit;
    }
}