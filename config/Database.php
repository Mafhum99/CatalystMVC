<?php
/**
 * Database Configuration
 * Setting koneksi database MySQL/MariaDB
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'catalyst_db');
define('DB_CHARSET', 'utf8mb4');

/**
 * Database Connection Class (Singleton Pattern)
 * Menggunakan MySQLi native PHP 8.4
 */
class Database {
    private static ?Database $instance = null;
    private mysqli $connection;
    
    /**
     * Private constructor untuk singleton
     */
    private function __construct() {
        $this->connect();
    }
    
    /**
     * Buat koneksi database
     */
    private function connect(): void {
        $this->connection = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );
        
        if ($this->connection->connect_error) {
            error_log("Database connection failed: " . $this->connection->connect_error);
            throw new Exception("Database connection failed");
        }
        
        // Set charset
        $this->connection->set_charset(DB_CHARSET);
    }
    
    /**
     * Get singleton instance
     */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get mysqli connection
     */
    public function getConnection(): mysqli {
        return $this->connection;
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
