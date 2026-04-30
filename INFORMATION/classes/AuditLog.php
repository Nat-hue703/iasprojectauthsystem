<?php
/**
 * Audit Logging Class
 * Logs all critical actions for security and compliance
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Security.php';

class AuditLog {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Log an action
     * Actions: LOGIN, LOGOUT, REGISTRATION, UPDATE_PROFILE, DELETE_ACCOUNT, etc.
     */
    public function log($userId, $action, $status, $details = '', $resourceType = null, $resourceId = null) {
        try {
            $ipAddress = Security::getClientIP();
            $userAgent = Security::getUserAgent();
            $timestamp = date('Y-m-d H:i:s');

            $stmt = $this->db->prepare(
                "INSERT INTO audit_logs (user_id, action, status, details, ip_address, user_agent, resource_type, resource_id, timestamp) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param('issssssss', $userId, $action, $status, $details, $ipAddress, $userAgent, $resourceType, $resourceId, $timestamp);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log('AuditLog Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get logs for a specific user (admin only)
     */
    public function getUserLogs($userId, $limit = 100, $offset = 0) {
        $stmt = $this->db->prepare(
            "SELECT id, user_id, action, status, details, ip_address, user_agent, 
                    resource_type, resource_id, timestamp 
             FROM audit_logs 
             WHERE user_id = ? 
             ORDER BY timestamp DESC 
             LIMIT ? OFFSET ?"
        );

        $stmt->bind_param('iii', $userId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get all logs (admin only)
     */
    public function getAllLogs($limit = 500, $offset = 0, $filters = []) {
        $query = "SELECT id, user_id, action, status, details, ip_address, user_agent, 
                         resource_type, resource_id, timestamp 
                  FROM audit_logs WHERE 1=1";

        $params = [];
        $types = '';

        if (!empty($filters['action'])) {
            $query .= " AND action = ?";
            $params[] = $filters['action'];
            $types .= 's';
        }

        if (!empty($filters['status'])) {
            $query .= " AND status = ?";
            $params[] = $filters['status'];
            $types .= 's';
        }

        if (!empty($filters['user_id'])) {
            $query .= " AND user_id = ?";
            $params[] = $filters['user_id'];
            $types .= 'i';
        }

        if (!empty($filters['start_date'])) {
            $query .= " AND DATE(timestamp) >= ?";
            $params[] = $filters['start_date'];
            $types .= 's';
        }

        if (!empty($filters['end_date'])) {
            $query .= " AND DATE(timestamp) <= ?";
            $params[] = $filters['end_date'];
            $types .= 's';
        }

        $query .= " ORDER BY timestamp DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get log count
     */
    public function getLogCount($filters = []) {
        $query = "SELECT COUNT(*) as count FROM audit_logs WHERE 1=1";
        $params = [];
        $types = '';

        if (!empty($filters['action'])) {
            $query .= " AND action = ?";
            $params[] = $filters['action'];
            $types .= 's';
        }

        if (!empty($filters['status'])) {
            $query .= " AND status = ?";
            $params[] = $filters['status'];
            $types .= 's';
        }

        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['count'];
    }

    /**
     * Get user login history
     */
    public function getLoginHistory($userId, $limit = 20) {
        $stmt = $this->db->prepare(
            "SELECT id, action, status, ip_address, user_agent, timestamp 
             FROM audit_logs 
             WHERE user_id = ? AND action = 'LOGIN' 
             ORDER BY timestamp DESC 
             LIMIT ?"
        );

        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get failed login attempts
     */
    public function getFailedLogins($limit = 100) {
        $stmt = $this->db->prepare(
            "SELECT id, user_id, ip_address, timestamp 
             FROM audit_logs 
             WHERE action = 'LOGIN' AND status = 'FAILED' 
             ORDER BY timestamp DESC 
             LIMIT ?"
        );

        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Export logs to CSV (for admin)
     * Note: Logs are never deleted - only exported
     */
    public function exportToCSV($filters = []) {
        $logs = $this->getAllLogs(999999, 0, $filters);
        
        $csv = "ID,User ID,Action,Status,Details,IP Address,User Agent,Timestamp\n";
        
        foreach ($logs as $log) {
            $csv .= sprintf(
                '%d,%d,%s,%s,"%s",%s,%s,%s' . "\n",
                $log['id'],
                $log['user_id'],
                $log['action'],
                $log['status'],
                str_replace('"', '""', $log['details']),
                $log['ip_address'],
                $log['user_agent'],
                $log['timestamp']
            );
        }

        return $csv;
    }

    /**
     * Get audit statistics
     */
    public function getStatistics() {
        $stats = [];

        // Total logins
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM audit_logs WHERE action = 'LOGIN' AND status = 'SUCCESS'");
        $stats['total_logins'] = $stmt->fetch_assoc()['count'];

        // Failed logins
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM audit_logs WHERE action = 'LOGIN' AND status = 'FAILED'");
        $stats['failed_logins'] = $stmt->fetch_assoc()['count'];

        // Total users
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM audit_logs WHERE action = 'REGISTRATION' AND status = 'SUCCESS'");
        $stats['total_registrations'] = $stmt->fetch_assoc()['count'];

        // Profile updates
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM audit_logs WHERE action = 'UPDATE_PROFILE' AND status = 'SUCCESS'");
        $stats['profile_updates'] = $stmt->fetch_assoc()['count'];

        return $stats;
    }
}
?>
