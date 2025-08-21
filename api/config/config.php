<?php

// Configuración general de la aplicación
define('JWT_SECRET', 'fs23**33--07//18++1303!!AS¡¡ES');
define('JWT_ALGORITHM', 'HS256');
define('JWT_ACCESS_EXPIRATION', 3600); // 1 hora
define('JWT_REFRESH_EXPIRATION', 604800); // 7 días

define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

define('PAGINATION_DEFAULT_LIMIT', 20);
define('PAGINATION_MAX_LIMIT', 100);

// Configuración de Redis
define('REDIS_HOST', '127.0.0.1');
define('REDIS_PORT', 6379);
define('REDIS_PASSWORD', '');
define('CACHE_TTL_SHORT', 300);   // 5 minutos
define('CACHE_TTL_MEDIUM', 1800); // 30 minutos
define('CACHE_TTL_LONG', 3600);   // 1 hora

// Configuración de CORS
define('CORS_ALLOWED_ORIGINS', ['http://localhost:3000', 'http://localhost:8080', 'http://calendariocultural.org', 'https://calendariocultural.org', 'http://www.calendariocultural.org', 'https://www.calendariocultural.org']);
define('CORS_ALLOWED_METHODS', ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS']);
define('CORS_ALLOWED_HEADERS', ['Content-Type', 'Authorization', 'X-Requested-With']);

// Configuración de logs
define('LOG_PATH', __DIR__ . '/../logs/');
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR

// Timezone
date_default_timezone_set('America/Guayaquil');