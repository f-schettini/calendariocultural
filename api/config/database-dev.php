<?php

class DatabaseConnection {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;
    
    public function __construct() {
        // Detectar entorno
        $httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $isProduction = $httpHost === 'calendariocultural.org' || $httpHost === 'www.calendariocultural.org';
        
        if ($isProduction) {
            $this->host = 'localhost';
            $this->db_name = 'dbbpkilgtlussk';
            $this->username = 'uotlhutztwbgj';
            $this->password = 'xgxmhw4ijkgh';
        } else {
            $this->host = 'localhost';
            $this->db_name = 'calendariocultural';
            $this->username = 'root';
            $this->password = '';
        }
    }

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
        
        return $this->conn;
    }
}