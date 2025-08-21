<?php

class Cache {
    private static $redis = null;
    private static $enabled = false;
    
    public static function init() {
        if (extension_loaded('redis')) {
            try {
                self::$redis = new Redis();
                self::$redis->connect(REDIS_HOST, REDIS_PORT);
                if (REDIS_PASSWORD) {
                    self::$redis->auth(REDIS_PASSWORD);
                }
                self::$enabled = true;
            } catch (Exception $e) {
                error_log("Redis connection failed: " . $e->getMessage());
                self::$enabled = false;
            }
        }
    }
    
    public static function get($key) {
        if (!self::$enabled) return null;
        
        try {
            $data = self::$redis->get($key);
            return $data ? json_decode($data, true) : null;
        } catch (Exception $e) {
            error_log("Redis get error: " . $e->getMessage());
            return null;
        }
    }
    
    public static function set($key, $data, $ttl = 300) {
        if (!self::$enabled) return false;
        
        try {
            return self::$redis->setex($key, $ttl, json_encode($data));
        } catch (Exception $e) {
            error_log("Redis set error: " . $e->getMessage());
            return false;
        }
    }
    
    public static function delete($key) {
        if (!self::$enabled) return false;
        
        try {
            return self::$redis->del($key);
        } catch (Exception $e) {
            error_log("Redis delete error: " . $e->getMessage());
            return false;
        }
    }
    
    public static function flush() {
        if (!self::$enabled) return false;
        
        try {
            return self::$redis->flushAll();
        } catch (Exception $e) {
            error_log("Redis flush error: " . $e->getMessage());
            return false;
        }
    }
}