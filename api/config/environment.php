<?php
// Configuración de ambiente - Backend PHP

class Environment {
    private static $config = null;
    
    private static function loadConfig() {
        if (self::$config === null) {
            $configFile = __DIR__ . '/../../app.config.js';
            $jsContent = file_get_contents($configFile);
            
            // Extraer solo el objeto de configuración
            preg_match('/const APP_CONFIG = ({.*?});/s', $jsContent, $matches);
            $configJson = $matches[1];
            
            // Convertir getters a valores estáticos
            $configJson = preg_replace('/get \w+\(\)[^}]*}/s', '', $configJson);
            $configJson = preg_replace('/,\s*}/', '}', $configJson);
            
            self::$config = json_decode($configJson, true);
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
        return $config['database'][self::current()];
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
        return $config['cors'][self::current()];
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