<?php
/**
 * Database Connection Handler
 * Manages MySQL database connections using MySQLi
 */

class Database {
    private $connection;
    private static $instance = null;

    /**
     * Singleton pattern to ensure single database connection
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor - Initialize database connection
     */
    private function __construct() {
        $this->connection = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME,
            DB_PORT
        );

        // Check connection
        if ($this->connection->connect_error) {
            error_log('Database Connection Error: ' . $this->connection->connect_error);
            die('Database connection failed. Please try again later.');
        }

        // Set charset to utf8mb4
        $this->connection->set_charset("utf8mb4");
    }

    /**
     * Get connection object
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Execute SELECT query
     */
    public function select($query, $params = []) {
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            error_log('Prepare Error: ' . $this->connection->error);
            return false;
        }

        if (!empty($params)) {
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            error_log('Execute Error: ' . $stmt->error);
            return false;
        }

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Execute INSERT/UPDATE/DELETE queries
     */
    public function query($query, $params = []) {
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            error_log('Prepare Error: ' . $this->connection->error);
            return false;
        }

        if (!empty($params)) {
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            error_log('Execute Error: ' . $stmt->error);
            return false;
        }

        return true;
    }

    /**
     * Get last inserted ID
     */
    public function getLastId() {
        return $this->connection->insert_id;
    }

    /**
     * Get affected rows
     */
    public function getAffectedRows() {
        return $this->connection->affected_rows;
    }

    /**
     * Close connection
     */
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserializing
     */
    public function __wakeup() {}
}
?>
