<?php

require_once __DIR__ . '/../../config/environment.php';

class Logger {
    private static $logConfig = null;
    
    private static function getConfig() {
        if (self::$logConfig === null) {
            self::$logConfig = Environment::logConfig();
        }
        return self::$logConfig;
    }
    
    public static function debug($message, $context = []) {
        self::log('debug', $message, $context);
    }
    
    public static function info($message, $context = []) {
        self::log('info', $message, $context);
    }
    
    public static function warning($message, $context = []) {
        self::log('warning', $message, $context);
    }
    
    public static function error($message, $context = []) {
        self::log('error', $message, $context);
    }
    
    private static function log($level, $message, $context = []) {
        $config = self::getConfig();
        
        if (!$config['enabled']) {
            return;
        }
        
        $levels = ['debug' => 0, 'info' => 1, 'warning' => 2, 'error' => 3];
        $currentLevel = $levels[$config['level']] ?? 1;
        $messageLevel = $levels[$level] ?? 1;
        
        if ($messageLevel < $currentLevel) {
            return;
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
        $logMessage = "[$timestamp] [$level] $message$contextStr";
        
        // Log a consola
        if ($config['console_logging']) {
            error_log($logMessage);
        }
        
        // Log a archivo
        if ($config['file_logging']) {
            $logFile = __DIR__ . '/../../' . $config['path'] . date('Y-m-d') . '.log';
            $logDir = dirname($logFile);
            
            if (!is_dir($logDir)) {
                mkdir($logDir, 0755, true);
            }
            
            file_put_contents($logFile, $logMessage . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }
}