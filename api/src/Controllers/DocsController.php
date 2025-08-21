<?php

class DocsController {
    
    public function index() {
        // Redirigir a la documentación Swagger UI
        $swaggerPath = '/calendariocultural/api/public/swagger-ui.html';
        header("Location: $swaggerPath");
        exit;
    }
}