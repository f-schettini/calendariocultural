<?php
// Ejemplo de uso del Logger

require_once __DIR__ . '/src/Utils/Logger.php';

// Ejemplos de logs
Logger::debug('Mensaje de debug', ['user_id' => 123]);
Logger::info('Usuario logueado', ['email' => 'test@example.com']);
Logger::warning('Intento de acceso no autorizado', ['ip' => '192.168.1.1']);
Logger::error('Error en base de datos', ['query' => 'SELECT * FROM eventos', 'error' => 'Connection failed']);

echo "Logs generados. Revisar:\n";
echo "- Consola (si está habilitado)\n";
echo "- Archivo: logs/" . date('Y-m-d') . ".log\n";
?>