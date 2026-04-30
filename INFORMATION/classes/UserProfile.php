<?php
/**
 * User Profile Management Class
 * Handles CRUD operations for user profiles
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Security.php';
require_once __DIR__ . '/AuditLog.php';

class UserProfile {
    private $db;
    private $auditLog;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->auditLog = new AuditLog();
    }

    /**
     * Get full user profile with decrypted data
     */
    public function getProfile($userId) {
        $stmt = $this->db->prepare(
            "SELECT id, full_name, email, contact_number_hash, address_encrypted, 
                    birthdate_encrypted, security_question, status, created_at, updated_at 
             FROM users WHERE id = ?"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        $profile = $result->fetch_assoc();
        
        // Decrypt sensitive data
        if ($profile['address_encrypted']) {
            $profile['address'] = Security::decrypt($profile['address_encrypted']);
        }
        if ($profile['birthdate_encrypted']) {
            $profile['birthdate'] = Security::decrypt($profile['birthdate_encrypted']);
        }

        // Remove encrypted fields from response
        unset($profile['address_encrypted']);
        unset($profile['birthdate_encrypted']);
        unset($profile['contact_number_hash']);

        return $profile;
    }

    /**
     * Update user profile
     * Requires verification before update
     */
    public function updateProfile($userId, $data, $currentPassword) {
        // Verify current password
        if (!$this->verifyCurrentPassword($userId, $currentPassword)) {
            $this->auditLog->log($userId, 'UPDATE_PROFILE', 'FAILED', 
                                'Invalid password verification');
            return [
                'success' => false,
                'message' => 'Current password is incorrect'
            ];
        }

        try {
            $updates = [];
            $params = [];
            $types = '';

            // Validate and prepare full name
            if (!empty($data['full_name'])) {
                $updates[] = 'full_name = ?';
                $params[] = Security::sanitize($data['full_name']);
                $types .= 's';
            }

            // Validate and prepare email
            if (!empty($data['email'])) {
                $email = Security::sanitize($data['email']);
                if (!Security::validateEmail($email)) {
                    return [
                        'success' => false,
                        'message' => 'Invalid email format'
                    ];
                }

                // Check if email is already taken by another user
                $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $stmt->bind_param('si', $email, $userId);
                $stmt->execute();
                if ($stmt->get_result()->num_rows > 0) {
                    return [
                        'success' => false,
                        'message' => 'Email is already in use'
                    ];
                }

                $updates[] = 'email = ?';
                $params[] = $email;
                $types .= 's';
            }

            // Validate and prepare contact number
            if (!empty($data['contact_number'])) {
                if (!Security::validatePhone($data['contact_number'])) {
                    return [
                        'success' => false,
                        'message' => 'Invalid phone number format'
                    ];
                }
                $updates[] = 'contact_number_hash = ?';
                $params[] = Security::hashData(Security::sanitize($data['contact_number']));
                $types .= 's';
            }

            // Validate and prepare address
            if (!empty($data['address'])) {
                $updates[] = 'address_encrypted = ?';
                $params[] = Security::encrypt(Security::sanitize($data['address']));
                $types .= 's';
            }

            // Validate and prepare birthdate
            if (!empty($data['birthdate'])) {
                if (!Security::validateBirthdate($data['birthdate'])) {
                    return [
                        'success' => false,
                        'message' => 'Invalid birthdate'
                    ];
                }
                $updates[] = 'birthdate_encrypted = ?';
                $params[] = Security::encrypt(Security::sanitize($data['birthdate']));
                $types .= 's';
            }

            // Update security answer if provided
            if (!empty($data['security_answer'])) {
                $updates[] = 'security_answer_hash = ?';
                $params[] = Security::hashData(Security::sanitize($data['security_answer']));
                $types .= 's';
            }

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'No fields to update'
                ];
            }

            // Add user ID and updated timestamp
            $updates[] = 'updated_at = NOW()';
            $params[] = $userId;
            $types .= 'i';

            $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
            
            $stmt = $this->db->prepare($query);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                // Log the update
                $this->auditLog->log($userId, 'UPDATE_PROFILE', 'SUCCESS', 
                                    'Profile updated: ' . implode(', ', array_keys($data)),
                                    'user', $userId);

                return [
                    'success' => true,
                    'message' => 'Profile updated successfully'
                ];
            } else {
                $this->auditLog->log($userId, 'UPDATE_PROFILE', 'FAILED', 
                                    'Database error during update');
                return [
                    'success' => false,
                    'message' => 'Failed to update profile'
                ];
            }
        } catch (Exception $e) {
            error_log('UpdateProfile Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred'
            ];
        }
    }

    /**
     * Delete user account
     * Requires password verification
     */
    public function deleteAccount($userId, $password, $securityAnswer) {
        // Verify password
        $stmt = $this->db->prepare("SELECT password_hash, security_answer_hash FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        $user = $result->fetch_assoc();

        // Verify password
        if (!Security::verifyPassword($password, $user['password_hash'])) {
            $this->auditLog->log($userId, 'DELETE_ACCOUNT', 'FAILED', 
                                'Invalid password verification');
            return [
                'success' => false,
                'message' => 'Password is incorrect'
            ];
        }

        // Verify security answer
        if (!hash_equals($user['security_answer_hash'], Security::hashData($securityAnswer))) {
            $this->auditLog->log($userId, 'DELETE_ACCOUNT', 'FAILED', 
                                'Invalid security answer');
            return [
                'success' => false,
                'message' => 'Security answer is incorrect'
            ];
        }

        try {
            // Soft delete - mark as inactive instead of removing
            $stmt = $this->db->prepare("UPDATE users SET status = 'deleted', updated_at = NOW() WHERE id = ?");
            $stmt->bind_param('i', $userId);

            if ($stmt->execute()) {
                $this->auditLog->log($userId, 'DELETE_ACCOUNT', 'SUCCESS', 
                                    'Account deleted by user',
                                    'user', $userId);

                return [
                    'success' => true,
                    'message' => 'Account deleted successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to delete account'
                ];
            }
        } catch (Exception $e) {
            error_log('DeleteAccount Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred'
            ];
        }
    }

    /**
     * Verify current password
     */
    private function verifyCurrentPassword($userId, $password) {
        $stmt = $this->db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return false;
        }

        $user = $result->fetch_assoc();
        return Security::verifyPassword($password, $user['password_hash']);
    }

    /**
     * Change password
     */
    public function changePassword($userId, $currentPassword, $newPassword, $confirmPassword) {
        if ($newPassword !== $confirmPassword) {
            return [
                'success' => false,
                'message' => 'New passwords do not match'
            ];
        }

        if (!Security::validatePasswordStrength($newPassword)) {
            return [
                'success' => false,
                'message' => 'Password must contain: 8+ characters, uppercase, lowercase, number, and special char'
            ];
        }

        if (!$this->verifyCurrentPassword($userId, $currentPassword)) {
            $this->auditLog->log($userId, 'CHANGE_PASSWORD', 'FAILED', 
                                'Invalid current password');
            return [
                'success' => false,
                'message' => 'Current password is incorrect'
            ];
        }

        try {
            $passwordHash = Security::hashPassword($newPassword);
            $stmt = $this->db->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
            $stmt->bind_param('si', $passwordHash, $userId);

            if ($stmt->execute()) {
                $this->auditLog->log($userId, 'CHANGE_PASSWORD', 'SUCCESS', 
                                    'Password changed');

                return [
                    'success' => true,
                    'message' => 'Password changed successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to change password'
                ];
            }
        } catch (Exception $e) {
            error_log('ChangePassword Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred'
            ];
        }
    }
}
?>
