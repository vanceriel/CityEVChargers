<?php
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // XAMPP default MySQL credentials
        $host = "localhost";    // Default XAMPP host
        $user = "root";         // Default XAMPP username
        $pass = "";            // Default XAMPP has no password
        $db   = "cityevchargers";
        $port = 3306;          // Default XAMPP MySQL port

        $this->conn = new mysqli($host, $user, $pass, $db, $port);

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>