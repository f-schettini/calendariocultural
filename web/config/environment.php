<?php
// Configuración de ambiente - Web Frontend
// Usa el archivo de configuración único

class WebEnvironment {
    private static $config = null;
    
    private static function loadConfig() {
        if (self::$config === null) {
            $configFile = __DIR__ . '/../../app.config.js';
            
            if (!file_exists($configFile)) {
                self::$config = [
                    'production' => false,
                    'urls' => [
                        'development' => [
                            'base' => 'http://localhost/calendario-cultural',
                            'web' => 'http://localhost/calendario-cultural',
                            'admin' => 'http://localhost/calendario-cultural/admin',
                            'api' => 'http://localhost/calendario-cultural/api',
                            'react' => 'http://localhost:3000'
                        ]
                    ]
                ];
            } else {
                $jsContent = file_get_contents($configFile);
                preg_match('/const APP_CONFIG = ({.*?});/s', $jsContent, $matches);
                
                if (isset($matches[1])) {
                    $configJson = $matches[1];
                    $configJson = preg_replace('/get \w+\(\)[^}]*}/s', '', $configJson);
                    $configJson = preg_replace('/,\s*}/', '}', $configJson);
                    
                    $decoded = json_decode($configJson, true);
                    self::$config = $decoded ?: [
                        'production' => false,
                        'urls' => [
                            'development' => [
                                'base' => 'http://localhost/calendario-cultural',
                                'web' => 'http://localhost/calendario-cultural',
                                'api' => 'http://localhost/calendario-cultural/api'
                            ]
                        ]
                    ];
                } else {
                    self::$config = ['production' => false, 'urls' => ['development' => []]];
                }
            }
        }
        return self::$config;
    }
    
    public static function isProduction() {
        $config = self::loadConfig();
        return $config['production'] ?? false;
    }
    
    public static function current() {
        return self::isProduction() ? 'production' : 'development';
    }
    
    public static function baseUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['base'] ?? 'http://localhost/calendario-cultural';
    }
    
    public static function webUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['web'] ?? 'http://localhost/calendario-cultural';
    }
    
    public static function adminUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['admin'] ?? 'http://localhost/calendario-cultural/admin';
    }
    
    public static function apiUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['api'] ?? 'http://localhost/calendario-cultural/api';
    }
    
    public static function reactUrl() {
        $config = self::loadConfig();
        return $config['urls'][self::current()]['react'] ?? 'http://localhost:3000';
    }
    
    public static function logConfig() {
        $config = self::loadConfig();
        return $config['logs'][self::current()] ?? ['enabled' => false];
    }
    
    public static function cacheConfig() {
        $config = self::loadConfig();
        return $config['cache'][self::current()] ?? ['enabled' => false];
    }
}