<?php
/**
 * Role-Based Access Control (RBAC) Class
 * Manages roles, permissions, and access control
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';

class RBAC {
    private $db;

    // Role constants
    const ROLE_ADMIN = 1;
    const ROLE_USER = 2;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Check if user has required role
     */
    public function hasRole($userId, $requiredRole) {
        $stmt = $this->db->prepare("SELECT role_id FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return false;
        }

        $user = $result->fetch_assoc();
        return $user['role_id'] == $requiredRole;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin($userId) {
        return $this->hasRole($userId, self::ROLE_ADMIN);
    }

    /**
     * Check if user is regular user
     */
    public function isUser($userId) {
        return $this->hasRole($userId, self::ROLE_USER);
    }

    /**
     * Check multiple roles (OR condition)
     */
    public function hasAnyRole($userId, $roles) {
        foreach ($roles as $role) {
            if ($this->hasRole($userId, $role)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check all roles (AND condition)
     */
    public function hasAllRoles($userId, $roles) {
        foreach ($roles as $role) {
            if (!$this->hasRole($userId, $role)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get user role name
     */
    public function getRoleName($roleId) {
        $roles = [
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_USER => 'User'
        ];
        return $roles[$roleId] ?? 'Unknown';
    }

    /**
     * Check permission for specific action on resource
     * Returns true if user has permission
     */
    public function checkPermission($userId, $action, $resource) {
        $roleId = $this->getUserRole($userId);
        if (!$roleId) {
            return false;
        }

        $permissions = $this->getPermissions($roleId);
        $permissionKey = "{$action}_{$resource}";

        return in_array($permissionKey, $permissions);
    }

    /**
     * Get user role ID
     */
    private function getUserRole($userId) {
        $stmt = $this->db->prepare("SELECT role_id FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        $user = $result->fetch_assoc();
        return $user['role_id'];
    }

    /**
     * Get permissions for a role
     */
    private function getPermissions($roleId) {
        // Define permissions for each role
        $rolePermissions = [
            self::ROLE_ADMIN => [
                // User management
                'view_users',
                'edit_users',
                'delete_users',
                'manage_roles',
                
                // Audit
                'view_audit_logs',
                'export_audit_logs',
                
                // Reports
                'view_reports',
                
                // Profile
                'view_profile',
                'edit_profile',
            ],
            self::ROLE_USER => [
                // Profile
                'view_profile',
                'edit_profile',
                'delete_profile',
            ]
        ];

        return $rolePermissions[$roleId] ?? [];
    }

    /**
     * Get all permissions for a role (for display)
     */
    public function getAllPermissions($roleId) {
        return $this->getPermissions($roleId);
    }

    /**
     * Enforce access - redirect if unauthorized
     */
    public function enforceAccess($userId, $requiredRole) {
        if (!$this->hasRole($userId, $requiredRole)) {
            header('Location: ' . APP_URL . '/pages/unauthorized.php');
            exit;
        }
    }

    /**
     * Check permission and enforce - redirect if unauthorized
     */
    public function enforcePermission($userId, $action, $resource) {
        if (!$this->checkPermission($userId, $action, $resource)) {
            header('Location: ' . APP_URL . '/pages/unauthorized.php');
            exit;
        }
    }

    /**
     * Get role description
     */
    public function getRoleDescription($roleId) {
        $descriptions = [
            self::ROLE_ADMIN => 'Administrator - Full system access and audit logs',
            self::ROLE_USER => 'Regular User - Can manage own profile'
        ];
        return $descriptions[$roleId] ?? 'Unknown Role';
    }
}
?>
