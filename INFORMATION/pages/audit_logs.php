<?php
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../classes/AuditLog.php';

$auditLog = new AuditLog();

// Get pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 50;
$offset = ($page - 1) * $limit;

// Get filters
$filters = [];
if (!empty($_GET['action'])) {
    $filters['action'] = $_GET['action'];
}
if (!empty($_GET['status'])) {
    $filters['status'] = $_GET['status'];
}

$logs = $auditLog->getAllLogs($limit, $offset, $filters);
$totalCount = $auditLog->getLogCount($filters);
$totalPages = ceil($totalCount / $limit);

// Handle export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $csv = $auditLog->exportToCSV($filters);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="audit_logs_' . date('Y-m-d_H-i-s') . '.csv"');
    echo $csv;
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs - Secure Authentication System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-right a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
        }
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: center;
        }
        .filters select,
        .filters input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .filters button {
            padding: 8px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .controls a {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #f9f9f9;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-success {
            background: #d4edda;
            color: #155724;
        }
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #667eea;
        }
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        .pagination .active {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Audit Logs</h1>
        <div class="nav-right">
            <a href="admin.php">Admin Panel</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="section">
            <div class="controls">
                <h2>System Activity Log</h2>
                <a href="?export=csv<?php echo !empty($filters) ? '&' . http_build_query($filters) : ''; ?>">
                    📥 Export to CSV
                </a>
            </div>

            <div class="filters">
                <form method="GET" style="display: flex; gap: 20px; width: 100%; flex-wrap: wrap; align-items: center;">
                    <select name="action">
                        <option value="">All Actions</option>
                        <option value="LOGIN" <?php echo isset($filters['action']) && $filters['action'] === 'LOGIN' ? 'selected' : ''; ?>>Login</option>
                        <option value="LOGOUT" <?php echo isset($filters['action']) && $filters['action'] === 'LOGOUT' ? 'selected' : ''; ?>>Logout</option>
                        <option value="REGISTRATION" <?php echo isset($filters['action']) && $filters['action'] === 'REGISTRATION' ? 'selected' : ''; ?>>Registration</option>
                        <option value="UPDATE_PROFILE" <?php echo isset($filters['action']) && $filters['action'] === 'UPDATE_PROFILE' ? 'selected' : ''; ?>>Update Profile</option>
                        <option value="DELETE_ACCOUNT" <?php echo isset($filters['action']) && $filters['action'] === 'DELETE_ACCOUNT' ? 'selected' : ''; ?>>Delete Account</option>
                    </select>

                    <select name="status">
                        <option value="">All Status</option>
                        <option value="SUCCESS" <?php echo isset($filters['status']) && $filters['status'] === 'SUCCESS' ? 'selected' : ''; ?>>Success</option>
                        <option value="FAILED" <?php echo isset($filters['status']) && $filters['status'] === 'FAILED' ? 'selected' : ''; ?>>Failed</option>
                    </select>

                    <button type="submit">Filter</button>
                    <a href="audit_logs.php" style="background: #6c757d; padding: 8px 20px; color: white; border-radius: 5px; text-decoration: none;">Clear</a>
                </form>
            </div>

            <p style="color: #666; margin-bottom: 20px;">Total: <strong><?php echo $totalCount; ?></strong> records</p>

            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th>Details</th>
                        <th>IP Address</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #999;">No logs found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($log['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($log['action']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($log['status']); ?>">
                                        <?php echo htmlspecialchars($log['status']); ?>
                                    </span>
                                </td>
                                <td title="<?php echo htmlspecialchars($log['details']); ?>">
                                    <?php echo htmlspecialchars(substr($log['details'], 0, 50)); ?>
                                </td>
                                <td><?php echo htmlspecialchars($log['ip_address']); ?></td>
                                <td><?php echo date('M d, H:i:s', strtotime($log['timestamp'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=1<?php echo !empty($filters) ? '&' . http_build_query($filters) : ''; ?>">« First</a>
                    <a href="?page=<?php echo $page - 1; ?><?php echo !empty($filters) ? '&' . http_build_query($filters) : ''; ?>">‹ Previous</a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?><?php echo !empty($filters) ? '&' . http_build_query($filters) : ''; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo !empty($filters) ? '&' . http_build_query($filters) : ''; ?>">Next ›</a>
                    <a href="?page=<?php echo $totalPages; ?><?php echo !empty($filters) ? '&' . http_build_query($filters) : ''; ?>">Last »</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
