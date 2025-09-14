<?php
// Test de configuración - Verifica que todo funcione correctamente
require_once 'admin/config/environment.php';
require_once 'api/config/environment.php';
require_once 'web/config/environment.php';

header('Content-Type: application/json');

$config = [
    'ambiente_actual' => Environment::current(),
    'es_produccion' => Environment::isProduction(),
    'urls' => [
        'base' => Environment::baseUrl(),
        'web' => Environment::webUrl(),
        'admin' => Environment::adminUrl(),
        'api' => Environment::apiUrl(),
        'react' => Environment::reactUrl()
    ],
    'database' => Environment::db(),
    'cors' => Environment::corsOrigins(),
    'logs' => Environment::logConfig(),
    'cache' => Environment::cacheConfig(),
    'admin_config' => [
        'base' => AdminEnvironment::baseUrl(),
        'admin' => AdminEnvironment::adminUrl(),
        'api' => AdminEnvironment::apiUrl()
    ],
    'web_config' => [
        'base' => WebEnvironment::baseUrl(),
        'web' => WebEnvironment::webUrl(),
        'api' => WebEnvironment::apiUrl()
    ]
];

echo json_encode($config, JSON_PRETTY_PRINT);
?>