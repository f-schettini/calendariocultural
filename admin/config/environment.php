<?php
// Configuración de ambiente - Admin Panel
// Usa el archivo de configuración único

class AdminEnvironment {
    private static $config = null;
    
    private static function loadConfig() {
        if (self::$config === null) {
            $configFile = __DIR__ . '/../../app.config.js';
            $jsContent = file_get_contents($configFile);
            
            preg_match('/const APP_CONFIG = ({.*?});/s', $jsContent, $matches);
            $configJson = $matches[1];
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
}