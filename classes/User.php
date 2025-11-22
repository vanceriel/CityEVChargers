<?php
require_once 'Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // User Login
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT ID, Name, Type, HashedPassword FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['HashedPassword'])) {
            return $user;
        } else {
            return false;
        }
    }

    // User Registration
    public function register($name, $phone, $email, $password, $type) {
        // Check if email already exists
        $stmt = $this->db->prepare("SELECT ID FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            return "Error: Email already exists.";
        }
        $stmt->close();

        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $stmt = $this->db->prepare("INSERT INTO users (Name, Phone, Email, HashedPassword, Type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $email, $hashedPassword, $type);

        if ($stmt->execute()) {
            return "Registration successful. You can now log in.";
        } else {
            return "Error: Registration failed.";
        }
    }
}
?>
