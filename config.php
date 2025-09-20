<?php
// Detectar ambiente automáticamente
$isProduction = !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || 
                !strpos($_SERVER['REQUEST_URI'], '/calendario-cultural/');

$baseUrl = $isProduction ? '' : '/calendario-cultural';

define('BASE_URL', $baseUrl);
define('IS_PRODUCTION', $isProduction);
?>