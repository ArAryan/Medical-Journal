<?php
/**
 * MEDICAL JOURNAL: AUTHENTICATION ENGINE (RBAC & SECURE SESSIONS)
 * Handles Password Hashing, Session Management, and Role Validation.
 */

session_start();

require_once __DIR__ . '/../config/db.php';

class Auth {
  private static $db;

  private static function init() {
    if (!self::$db) {
      self::$db = get_db_connection();
    }
  }

  /**
   * Secure Password Hashing & Login
   */
  public static function login($email, $password) {
    self::init();
    $stmt = self::$db->prepare("
      SELECT u.*, r.role_name 
      FROM users u 
      JOIN roles r ON u.role_id = r.id 
      WHERE u.email = ?
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      $_SESSION['user_role'] = $user['role_name'];
      $_SESSION['role_id'] = $user['role_id'];
      return true;
    }
    return false;
  }

  /**
   * Unified Registration with Role Logic
   */
  public static function register($name, $email, $password, $role_id = 1) {
    self::init();
    $hash = password_hash($password, PASSWORD_BCRYPT);
    try {
      $stmt = self::$db->prepare("
        INSERT INTO users (name, email, password_hash, role_id) 
        VALUES (?, ?, ?, ?)
      ");
      return $stmt->execute([$name, $email, $hash, $role_id]);
    } catch (PDOException $e) {
      error_log("Registration Error: " . $e->getMessage());
      return false;
    }
  }

  /**
   * Logout Engine
   */
  public static function logout() {
    session_destroy();
    header("Location: /index.php");
    exit();
  }

  /**
   * Middleware: Role-Based Access Gate
   */
  /**
   * CSRF Protection: Generate or Retrieve Token
   */
  public static function getCsrfToken() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
  }

  /**
   * CSRF Protection: Validate Incoming Token
   */
  public static function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
  }

  public static function requireRole($allowed_roles) {

    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], (array)$allowed_roles)) {
      header("Location: /index.php?error=unauthorized");
      exit();
    }
  }

  public static function isLoggedIn() {
    return isset($_SESSION['user_id']);
  }
}
?>
