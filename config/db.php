<?php
/**
 * MEDICAL JOURNAL: DB CONNECTION ENGINE (PDO Singleton)
 * Secure, clinical-grade relational processing for XAMPP/cPanel environments.
 */

class Database {
  private static $instance = null;
  private $conn;

  private $host = 'localhost';
  private $db_name = 'medical_journal';
  private $username = 'root'; // User should update this for production
  private $password = '';     // User should update this for production

  private function __construct() {
    try {
      $this->conn = new PDO(
        "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
        $this->username,
        $this->password,
        [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES => false,
          PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
      );
    } catch (PDOException $e) {
      error_log("Connection Error: " . $e->getMessage());
      die("Connection failed. Please check technical logs.");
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

// Global accessor for PDO instance
function get_db_connection() {
  return Database::getInstance()->getConnection();
}
?>
