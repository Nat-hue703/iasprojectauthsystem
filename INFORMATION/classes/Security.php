<?php
/**
 * Security Utility Class
 * Handles encryption, hashing, and input validation
 */

class Security {
    /**
     * Hash password using PHP's password_hash (bcrypt)
     * Most secure method for passwords
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password against hash
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Hash sensitive data using SHA-256
     * Used for contact numbers, security answers
     */
    public static function hashData($data) {
        return hash('sha256', $data);
    }

    /**
     * Encrypt sensitive data using OpenSSL AES-256-CBC
     * Used for addresses, birthdates
     */
    public static function encrypt($data) {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(CIPHER_METHOD));
        $encrypted = openssl_encrypt($data, CIPHER_METHOD, ENCRYPTION_KEY, 0, $iv);
        // Return IV with encrypted data (IV needs to be known for decryption)
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt data that was encrypted with encrypt()
     */
    public static function decrypt($data) {
        $data = base64_decode($data);
        $iv_length = openssl_cipher_iv_length(CIPHER_METHOD);
        $iv = substr($data, 0, $iv_length);
        $encrypted = substr($data, $iv_length);
        return openssl_decrypt($encrypted, CIPHER_METHOD, ENCRYPTION_KEY, 0, $iv);
    }

    /**
     * Sanitize string input - remove harmful characters
     */
    public static function sanitize($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate email format
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate password strength
     * Min 8 chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
     */
    public static function validatePasswordStrength($password) {
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';
        return preg_match($pattern, $password) === 1;
    }

    /**
     * Validate contact number format
     */
    public static function validatePhone($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        return strlen($phone) >= 10 && strlen($phone) <= 15;
    }

    /**
     * Validate birthdate format and age
     */
    public static function validateBirthdate($date, $minAge = 13) {
        if (!strtotime($date)) {
            return false;
        }
        $birthDate = new DateTime($date);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        return $age >= $minAge;
    }

    /**
     * Generate secure random token
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Generate OTP (One-Time Password)
     */
    public static function generateOTP($length = 6) {
        return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    }

    /**
     * Validate CSRF token
     */
    public static function validateCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = self::generateToken();
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Rate limiting check
     */
    public static function checkRateLimit($key, $maxAttempts = 5, $timeWindow = 300) {
        $cacheKey = 'ratelimit_' . $key;
        if (!isset($_SESSION[$cacheKey])) {
            $_SESSION[$cacheKey] = [
                'attempts' => 0,
                'first_attempt' => time()
            ];
        }

        $data = $_SESSION[$cacheKey];
        $currentTime = time();
        $timePassed = $currentTime - $data['first_attempt'];

        // Reset if time window has passed
        if ($timePassed > $timeWindow) {
            $_SESSION[$cacheKey] = [
                'attempts' => 1,
                'first_attempt' => $currentTime
            ];
            return true;
        }

        // Check if max attempts exceeded
        if ($data['attempts'] >= $maxAttempts) {
            return false;
        }

        $_SESSION[$cacheKey]['attempts']++;
        return true;
    }

    /**
     * Get client IP address
     */
    public static function getClientIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'UNKNOWN';
    }

    /**
     * Get user agent
     */
    public static function getUserAgent() {
        return isset($_SERVER['HTTP_USER_AGENT']) ? 
               substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : 'UNKNOWN';
    }
}
?>
