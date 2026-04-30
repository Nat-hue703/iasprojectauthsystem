<?php
/**
 * Authentication Handler Class
 * Manages signup, login, logout, and session handling
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Security.php';
require_once __DIR__ . '/AuditLog.php';

class Auth {
    private $db;
    private $auditLog;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->auditLog = new AuditLog();
    }

    /**
     * Register new user
     */
    public function signup($data) {
        // Validate required fields
        $required = ['full_name', 'email', 'password', 'confirm_password', 
                     'contact_number', 'address', 'birthdate', 'security_question', 'security_answer'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return [
                    'success' => false,
                    'message' => "Missing required field: {$field}"
                ];
            }
        }

        // Validate email format
        if (!Security::validateEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'Invalid email format'
            ];
        }

        // Check if email already exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $data['email']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return [
                'success' => false,
                'message' => 'Email already registered'
            ];
        }

        // Validate password strength
        if (!Security::validatePasswordStrength($data['password'])) {
            return [
                'success' => false,
                'message' => 'Password must contain: 8+ characters, uppercase, lowercase, number, and special character'
            ];
        }

        // Validate password match
        if ($data['password'] !== $data['confirm_password']) {
            return [
                'success' => false,
                'message' => 'Passwords do not match'
            ];
        }

        // Validate phone
        if (!Security::validatePhone($data['contact_number'])) {
            return [
                'success' => false,
                'message' => 'Invalid phone number format'
            ];
        }

        // Validate birthdate
        if (!Security::validateBirthdate($data['birthdate'])) {
            return [
                'success' => false,
                'message' => 'Invalid birthdate (must be 13+)'
            ];
        }

        try {
            // Prepare data for storage
            $fullName = Security::sanitize($data['full_name']);
            $email = Security::sanitize($data['email']);
            $passwordHash = Security::hashPassword($data['password']);
            $contactNumberHash = Security::hashData(Security::sanitize($data['contact_number']));
            $addressEncrypted = Security::encrypt(Security::sanitize($data['address']));
            $birthdateEncrypted = Security::encrypt(Security::sanitize($data['birthdate']));
            $securityQuestionSanitized = Security::sanitize($data['security_question']);
            $securityAnswerHash = Security::hashData(Security::sanitize($data['security_answer']));

            // Insert user into database
            $stmt = $this->db->prepare(
                "INSERT INTO users (full_name, email, password_hash, contact_number_hash, 
                 address_encrypted, birthdate_encrypted, security_question, security_answer_hash, 
                 role_id, status, created_at) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"
            );

            $roleId = 2; // User role
            $status = 'active';

            $stmt->bind_param('ssssssssis', $fullName, $email, $passwordHash, $contactNumberHash,
                            $addressEncrypted, $birthdateEncrypted, $securityQuestionSanitized,
                            $securityAnswerHash, $roleId, $status);

            if ($stmt->execute()) {
                $userId = $this->db->insert_id;

                // Log registration
                $this->auditLog->log($userId, 'REGISTRATION', 'SUCCESS', 
                                    'User registered successfully');

                return [
                    'success' => true,
                    'message' => 'Registration successful. Please login.',
                    'user_id' => $userId
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Registration failed. Please try again.'
                ];
            }
        } catch (Exception $e) {
            error_log('Signup Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during registration'
            ];
        }
    }

    /**
     * Login user
     */
    public function login($email, $password, $rememberMe = false) {
        $email = Security::sanitize($email);

        // Rate limiting
        if (!Security::checkRateLimit('login_' . $email, 5, 300)) {
            $this->auditLog->log(0, 'LOGIN', 'FAILED', 
                                'Too many login attempts for: ' . $email);
            return [
                'success' => false,
                'message' => 'Too many login attempts. Please try again later.'
            ];
        }

        try {
            // Get user by email
            $stmt = $this->db->prepare(
                "SELECT id, email, password_hash, role_id, status FROM users WHERE email = ?"
            );
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                $this->auditLog->log(0, 'LOGIN', 'FAILED', 
                                    'Email not found: ' . $email);
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }

            $user = $result->fetch_assoc();

            // Check if account is active
            if ($user['status'] !== 'active') {
                $this->auditLog->log($user['id'], 'LOGIN', 'FAILED', 
                                    'Account is not active');
                return [
                    'success' => false,
                    'message' => 'Account is disabled'
                ];
            }

            // Verify password
            if (!Security::verifyPassword($password, $user['password_hash'])) {
                $this->auditLog->log($user['id'], 'LOGIN', 'FAILED', 
                                    'Invalid password attempt');
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }

            // Create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['login_time'] = time();
            $_SESSION['ip_address'] = Security::getClientIP();
            $_SESSION['user_agent'] = Security::getUserAgent();

            if ($rememberMe) {
                setcookie('user_id', $user['id'], time() + (86400 * 30), '/');
            }

            // Log successful login
            $this->auditLog->log($user['id'], 'LOGIN', 'SUCCESS', 
                                'User logged in from IP: ' . $_SESSION['ip_address']);

            return [
                'success' => true,
                'message' => 'Login successful',
                'user_id' => $user['id'],
                'role_id' => $user['role_id']
            ];
        } catch (Exception $e) {
            error_log('Login Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during login'
            ];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            
            // Log logout
            $this->auditLog->log($userId, 'LOGOUT', 'SUCCESS', 'User logged out');

            // Destroy session
            session_destroy();
            
            // Clear cookies
            setcookie('user_id', '', time() - 3600, '/');
            
            return [
                'success' => true,
                'message' => 'Logged out successfully'
            ];
        }

        return [
            'success' => false,
            'message' => 'No active session'
        ];
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Get current user ID
     */
    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get current user role
     */
    public function getCurrentUserRole() {
        return $_SESSION['role_id'] ?? null;
    }

    /**
     * Verify session validity (check IP and user agent)
     */
    public function verifySession() {
        if (!$this->isLoggedIn()) {
            return false;
        }

        $currentIP = Security::getClientIP();
        $currentUA = Security::getUserAgent();

        // Check if IP or user agent changed significantly
        if ($_SESSION['ip_address'] !== $currentIP || $_SESSION['user_agent'] !== $currentUA) {
            $this->logout();
            return false;
        }

        // Check session timeout
        if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
            $this->logout();
            return false;
        }

        return true;
    }

    /**
     * Get user data by ID
     */
    public function getUserById($userId) {
        $stmt = $this->db->prepare(
            "SELECT id, full_name, email, role_id, status, created_at FROM users WHERE id = ?"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }
}
?>
