<?php
// Prueba directa del HealthController
require_once __DIR__ . '/../cors.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Utils/Response.php';
require_once __DIR__ . '/../src/Controllers/HealthController.php';

$health = new HealthController();
$health->check();