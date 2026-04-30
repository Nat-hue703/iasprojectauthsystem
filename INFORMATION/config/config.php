<?php
/**
 * Application Configuration
 * Database and general settings
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // XAMPP default is blank
define('DB_NAME', 'auth_system');  // Must match database created above
define('DB_PORT', 3306);

// Application Settings
define('APP_NAME', 'Secure Authentication System');
define('APP_URL', 'http://localhost/INFORMATION');
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Security Settings
define('HASH_ALGORITHM', 'sha256');
// ⚠️ CHANGE THIS - Generate a random key
define('ENCRYPTION_KEY', '6f7c3e1a9d5b2f8e4c6a9d2b7e1f5a3c8b6d9e2f');  
define('JWT_SECRET', 'your-jwt-secret-key-change-this');

// Encryption cipher
define('CIPHER_METHOD', 'AES-256-CBC');

// Path settings
define('BASE_PATH', __DIR__ . '/../');
define('LOGS_PATH', BASE_PATH . 'logs/');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', LOGS_PATH . 'error.log');

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
ini_set('session.use_strict_mode', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>