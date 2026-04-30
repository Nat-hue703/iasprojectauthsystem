<?php
/**
 * System Verification & Diagnostic Script
 * Run this to verify the authentication system is set up correctly
 */

require_once __DIR__ . '/config/config.php';

// Set error display
ini_set('display_errors', 1);
error_reporting(E_ALL);

$results = [];
$allPassed = true;

echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Verification - Authentication System</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .status-grid {
            display: grid;
            gap: 15px;
            margin-bottom: 30px;
        }
        .status-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .status-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-weight: bold;
        }
        .pass {
            background: #28a745;
        }
        .fail {
            background: #dc3545;
        }
        .warn {
            background: #ffc107;
            color: #333;
        }
        .status-text {
            flex: 1;
        }
        .status-title {
            font-weight: 600;
            color: #333;
        }
        .status-detail {
            font-size: 12px;
            color: #666;
            margin-top: 3px;
        }
        .summary {
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
        }
        .summary.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .summary.partial {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .summary.failed {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .next-steps {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 5px;
            margin-top: 30px;
        }
        .next-steps h3 {
            color: #1976D2;
            margin-top: 0;
        }
        .next-steps ol {
            margin: 10px 0;
            padding-left: 20px;
        }
        .next-steps li {
            margin: 8px 0;
            color: #333;
        }
        a {
            color: #667eea;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 System Verification & Diagnostics</h1>';

// 1. Check PHP Version
$phpVersion = phpversion();
$phpOk = version_compare($phpVersion, '7.4.0') >= 0;
?>

<?php
// 2. Check Required Extensions
$extensions = ['mysqli', 'openssl', 'json', 'hash'];
$extensionsOk = true;
foreach ($extensions as $ext) {
    if (!extension_loaded($ext)) {
        $extensionsOk = false;
        break;
    }
}

// 3. Check Database Connection
$dbOk = false;
$dbMessage = '';
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if (!$conn->connect_error) {
        $dbOk = true;
        $dbMessage = 'Connected to ' . DB_HOST;
        
        // Check if database exists
        $dbSelectOk = $conn->select_db(DB_NAME);
        if (!$dbSelectOk) {
            $dbOk = false;
            $dbMessage = 'Database ' . DB_NAME . ' does not exist';
        } else {
            // Check tables
            $tablesOk = true;
            $requiredTables = ['users', 'audit_logs', 'role_permissions'];
            foreach ($requiredTables as $table) {
                $result = $conn->query("SHOW TABLES LIKE '$table'");
                if (!$result || $result->num_rows === 0) {
                    $tablesOk = false;
                    break;
                }
            }
            if (!$tablesOk) {
                $dbOk = false;
                $dbMessage = 'Missing required database tables';
            }
        }
        $conn->close();
    } else {
        $dbMessage = 'Connection failed: ' . $conn->connect_error;
    }
} catch (Exception $e) {
    $dbMessage = 'Error: ' . $e->getMessage();
}

// 4. Check File Permissions
$logsDir = LOGS_PATH;
$logsDirOk = is_dir($logsDir) && is_writable($logsDir);
if (!is_dir($logsDir)) {
    @mkdir($logsDir, 0755, true);
    $logsDirOk = is_dir($logsDir) && is_writable($logsDir);
}

// 5. Check Required Classes
$classesOk = true;
$requiredClasses = ['Database', 'Security', 'Auth', 'UserProfile', 'RBAC', 'AuditLog'];
foreach ($requiredClasses as $class) {
    $classFile = __DIR__ . '/classes/' . $class . '.php';
    if (!file_exists($classFile)) {
        $classesOk = false;
        break;
    }
}

// 6. Check Required Pages
$pagesOk = true;
$requiredPages = ['login.php', 'signup.php', 'dashboard.php', 'profile.php', 'admin.php', 'logout.php'];
foreach ($requiredPages as $page) {
    $pageFile = __DIR__ . '/pages/' . $page;
    if (!file_exists($pageFile)) {
        $pagesOk = false;
        break;
    }
}

// 7. Check Encryption Configuration
$encryptionOk = strlen(ENCRYPTION_KEY) === 40;
$encryptionMessage = $encryptionOk ? '32-byte key configured' : 'Invalid encryption key length (should be 40 hex chars)';

// 8. Try to instantiate key classes
$classesInstantiate = true;
$instantiateMessage = '';
try {
    require_once __DIR__ . '/classes/Database.php';
    require_once __DIR__ . '/classes/Security.php';
    $db = Database::getInstance();
    $security = new Security();
} catch (Exception $e) {
    $classesInstantiate = false;
    $instantiateMessage = $e->getMessage();
}

// Calculate overall status
$allPassed = $phpOk && $extensionsOk && $dbOk && $logsDirOk && $classesOk && $pagesOk && $encryptionOk && $classesInstantiate;
$hasWarnings = (!$logsDirOk);

echo '<div class="summary ' . ($allPassed ? 'success' : ($hasWarnings ? 'partial' : 'failed')) . '">';
if ($allPassed) {
    echo '✅ All Systems Ready - You can proceed to setup or login';
} elseif ($hasWarnings) {
    echo '⚠️ System Ready But With Warnings - Review items below';
} else {
    echo '❌ Issues Found - Please fix items below before proceeding';
}
echo '</div>';

echo '<div class="status-grid">';

// PHP Version
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($phpOk ? 'pass' : 'fail') . '">' . ($phpOk ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">PHP Version</div>';
echo '<div class="status-detail">Installed: ' . htmlspecialchars($phpVersion) . ' (Required: 7.4+)</div>';
echo '</div></div>';

// Extensions
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($extensionsOk ? 'pass' : 'fail') . '">' . ($extensionsOk ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Required PHP Extensions</div>';
echo '<div class="status-detail">mysqli, openssl, json, hash - ' . ($extensionsOk ? 'All loaded' : 'Some missing') . '</div>';
echo '</div></div>';

// Database
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($dbOk ? 'pass' : 'fail') . '">' . ($dbOk ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Database Connection</div>';
echo '<div class="status-detail">' . htmlspecialchars($dbMessage) . '</div>';
echo '</div></div>';

// Logs Directory
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($logsDirOk ? 'pass' : 'warn') . '">' . ($logsDirOk ? '✓' : '⚠') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Logs Directory</div>';
echo '<div class="status-detail">' . ($logsDirOk ? 'Writable' : 'Not writable or does not exist') . ' (' . htmlspecialchars($logsDir) . ')</div>';
echo '</div></div>';

// Classes
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($classesOk ? 'pass' : 'fail') . '">' . ($classesOk ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Required Classes</div>';
echo '<div class="status-detail">' . ($classesOk ? 'All classes present' : 'Missing classes') . '</div>';
echo '</div></div>';

// Pages
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($pagesOk ? 'pass' : 'fail') . '">' . ($pagesOk ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Required Pages</div>';
echo '<div class="status-detail">' . ($pagesOk ? 'All pages present' : 'Missing pages') . '</div>';
echo '</div></div>';

// Encryption
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($encryptionOk ? 'pass' : 'fail') . '">' . ($encryptionOk ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Encryption Configuration</div>';
echo '<div class="status-detail">' . $encryptionMessage . '</div>';
echo '</div></div>';

// Class Instantiation
echo '<div class="status-item">';
echo '<div class="status-icon ' . ($classesInstantiate ? 'pass' : 'fail') . '">' . ($classesInstantiate ? '✓' : '✗') . '</div>';
echo '<div class="status-text">';
echo '<div class="status-title">Classes Load Successfully</div>';
echo '<div class="status-detail">' . ($classesInstantiate ? 'All classes instantiate correctly' : htmlspecialchars($instantiateMessage)) . '</div>';
echo '</div></div>';

echo '</div>';

// Next Steps
if ($allPassed) {
    echo '<div class="next-steps">';
    echo '<h3>✅ Next Steps:</h3>';
    echo '<ol>';
    echo '<li><a href="setup.php">Run Database Setup</a> (if not already done)</li>';
    echo '<li><a href="pages/login.php">Go to Login Page</a></li>';
    echo '<li>Login with: <strong>admin@example.com</strong> / <strong>Admin@123</strong></li>';
    echo '<li><a href="COMPLETE_SETUP_GUIDE.md" target="_blank">Read Complete Setup Guide</a></li>';
    echo '</ol>';
    echo '</div>';
} else {
    echo '<div class="next-steps">';
    echo '<h3>🔧 Required Actions:</h3>';
    if (!$phpOk) {
        echo '<p>❌ <strong>Upgrade PHP</strong> to version 7.4 or higher</p>';
    }
    if (!$extensionsOk) {
        echo '<p>❌ <strong>Enable required PHP extensions</strong>: mysqli, openssl, json, hash</p>';
    }
    if (!$dbOk) {
        echo '<p>❌ <strong>Fix database issue:</strong> ' . htmlspecialchars($dbMessage) . '</p>';
        echo '<p>→ Try: <a href="setup.php">Run Database Setup</a></p>';
    }
    if (!$logsDirOk) {
        echo '<p>⚠️ <strong>Create/Fix logs directory:</strong> ' . htmlspecialchars($logsDir) . '</p>';
    }
    if (!$classesOk) {
        echo '<p>❌ <strong>Missing class files</strong> - Ensure all files are extracted</p>';
    }
    if (!$pagesOk) {
        echo '<p>❌ <strong>Missing page files</strong> - Ensure all files are extracted</p>';
    }
    if (!$encryptionOk) {
        echo '<p>❌ <strong>Invalid encryption key</strong> - Check ENCRYPTION_KEY in config.php</p>';
    }
    echo '</div>';
}

echo '</body></html>';
