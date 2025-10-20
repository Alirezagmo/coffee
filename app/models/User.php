<?php
/**
 * User Model
 * 
 * Handles all database operations related to users including:
 * - User authentication
 * - Registration
 * - Password verification
 */
class User {
    /** @var PDO Database connection */
    private $conn;
    
    /** @var string Database table name */
    private $table = "users";

    /**
     * Constructor - initializes database connection
     * 
     * @param PDO $db Database connection object
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Find a user by their email address
     * 
     * @param string $email The email to search for
     * @return array|false User data if found, false otherwise
     */
    public function findByEmail($email) {
        $query = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $query->execute([$email]);
        return $query->fetch();
    }

    /**
     * Create a new user account
     * 
     * @param string $name User's name
     * @param string $email User's email
     * @param string $password Plain text password (will be hashed)
     * @return bool True if successful, false otherwise
     */
    public function create($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = $this->conn->prepare("INSERT INTO {$this->table} (name, email, password) VALUES (?,?,?)");
        return $query->execute([$name, $email, $hash]);
    }

    /**
     * Verify user's password and return user data if valid
     * 
     * @param string $email User's email
     * @param string $password Plain text password to verify
     * @return array|false User data if verified, false otherwise
     */
    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        if (!$user) return false;
        if (!password_verify($password, $user['password'])) return false;
        return $user;
    }

}
?>