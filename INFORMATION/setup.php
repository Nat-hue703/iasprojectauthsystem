<?php
/**
 * Database Initialization Script
 * Run this once to create all required tables
 * Access via: http://localhost/INFORMATION/setup.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Security.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === true) {
    echo "✓ Database created or already exists<br>";
} else {
    die("✗ Database creation failed: " . $conn->error);
}

// Select database
$conn->select_db(DB_NAME);

// Create users table
$users_table = "
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    contact_number_hash VARCHAR(64) NOT NULL,
    address_encrypted LONGTEXT,
    birthdate_encrypted LONGTEXT,
    security_question VARCHAR(255) NOT NULL,
    security_answer_hash VARCHAR(64) NOT NULL,
    role_id INT NOT NULL DEFAULT 2,
    status ENUM('active', 'inactive', 'deleted') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if ($conn->query($users_table) === true) {
    echo "✓ Users table created or already exists<br>";
} else {
    die("✗ Users table creation failed: " . $conn->error);
}

// Create audit_logs table
$audit_logs_table = "
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    resource_type VARCHAR(50),
    resource_id INT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_status (status),
    INDEX idx_timestamp (timestamp),
    INDEX idx_ip (ip_address)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if ($conn->query($audit_logs_table) === true) {
    echo "✓ Audit logs table created or already exists<br>";
} else {
    die("✗ Audit logs table creation failed: " . $conn->error);
}

// Create role_permissions table
$permissions_table = "
CREATE TABLE IF NOT EXISTS role_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL,
    permission VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_role (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if ($conn->query($permissions_table) === true) {
    echo "✓ Role permissions table created or already exists<br>";
} else {
    die("✗ Role permissions table creation failed: " . $conn->error);
}

// Insert default admin user (optional - can be used for testing)
$adminEmail = 'admin@example.com';
$adminPassword = password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => 12]);
$adminPhone = Security::hashData('1234567890');
$securityAnswer = Security::hashData('answer');

$checkAdmin = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkAdmin->bind_param('s', $adminEmail);
$checkAdmin->execute();

if ($checkAdmin->get_result()->num_rows === 0) {
    $insert_admin = $conn->prepare(
        "INSERT INTO users (full_name, email, password_hash, contact_number_hash, 
         security_question, security_answer_hash, role_id, status, created_at) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
    );

    $fullName = 'Administrator';
    $roleId = 1;
    $status = 'active';
    $securityQuestion = 'What is your security question?';

    $insert_admin->bind_param('ssssssis', $fullName, $adminEmail, $adminPassword, 
                              $adminPhone, $securityQuestion, $securityAnswer, $roleId, $status);

    if ($insert_admin->execute()) {
        echo "✓ Default admin user created (email: admin@example.com, password: Admin@123)<br>";
        echo "⚠ IMPORTANT: Change admin password after first login!<br>";
    }
}

echo "<br><h3>✓ Database setup completed successfully!</h3>";
echo "<p><a href='pages/login.php'>Go to Login</a></p>";

$conn->close();
?>
