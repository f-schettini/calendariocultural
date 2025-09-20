<?php
// Configuración de ambiente - Backend PHP

class Environment {
    private static $config = null;
    
    private static function loadConfig() {
        if (self::$config === null) {
            // Configuración por defecto para desarrollo
            self::$config = [
                'production' => false,
                'database' => [
                    'development' => [
                        'host' => 'localhost',
                        'name' => 'calendariocultural',
                        'user' => 'root',
                        'pass' => ''
                    ]
                ],
                'urls' => [
                    'development' => [
                        'base' => 'http://localhost/calendario-cultural',
                        'admin' => 'http://localhost/calendario-cultural/admin',
                        'api' => 'http://localhost/calendario-cultural/api',
                        'web' => 'http://localhost/calendario-cultural/web',
                        'react' => 'http://localhost:3000'
                    ]
                ],
                'cors' => [
                    'development' => [
                        'http://localhost:3000',
                        'http://localhost/calendario-cultural',
                        'http://localhost'
                    ]
                ],
                'logs' => [
                    'development' => [
                        'enabled' => true,
                        'level' => 'debug'
                    ]
                ],
                'cache' => [
                    'development' => [
                        'enabled' => false
                    ]
                ]
            ];
        }
        return self::$config;
    }
    
    public static function isProduction() {
        $config = self::loadConfig();
        return $config['production'];
    }
    
    public static function current() {
        return self::isProduction() ? 'production' : 'development';
    }
    
    public static function db() {
        $config = self::loadConfig();
        return $config['database'][self::current()] ?? $config['database']['development'];
    }
    
    public static function baseUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['base'];
    }
    
    public static function adminUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['admin'];
    }
    
    public static function apiUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['api'];
    }
    
    public static function webUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['web'];
    }
    
    public static function reactUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['react'];
    }
    
    public static function corsOrigins() {
        $config = self::loadConfig();
        return $config['cors'][self::current()] ?? $config['cors']['development'];
    }
    
    public static function logConfig() {
        $config = self::loadConfig();
        return $config['logs'][self::current()];
    }
    
    public static function cacheConfig() {
        $config = self::loadConfig();
        return $config['cache'][self::current()];
    }
}