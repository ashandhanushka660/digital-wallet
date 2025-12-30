<?php
// Database.php

class Database {
    // Hold the class instance (Singleton Pattern)
    private static $instance = null;
    private $conn;

    // Private constructor: Prevents making a new connection every time
    private function __construct() {
        // SETTINGS:
        // Host: 127.0.0.1 (Better than 'localhost' for XAMPP)
        // DB Name: wallet_db
        // User: root
        // Password: (empty)
        $host = "127.0.0.1";
        $db   = "wallet_db";
        $user = "root";
        $pass = ""; 
        $charset = "utf8mb4";

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        
        try {
            $this->conn = new PDO($dsn, $user, $pass);
            
            // Critical: Turn on Error Reporting so we see "User not found" errors instead of silent failures
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set default fetch mode to Associative Array
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            // If connection fails, stop everything and print why
            die("❌ Database Connection Failed: " . $e->getMessage());
        }
    }

    // Public method to get the single connection
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}

// IMPORTANT: Do NOT add a closing "? >" tag here.