<?php
require_once __DIR__ . '/../includes/check_auth.php';
require_once __DIR__ . '/../classes/UserProfile.php';
require_once __DIR__ . '/../classes/RBAC.php';

$userProfile = new UserProfile();
$rbac = new RBAC();
$profile = $userProfile->getProfile($userId);
$isAdmin = $rbac->isAdmin($userId);
$roleId = $auth->getCurrentUserRole();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Secure Authentication System</title>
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar h1 {
            font-size: 24px;
        }
        .nav-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .nav-right a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .nav-right a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .logout-btn {
            background: rgba(255, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .welcome-card h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .welcome-card p {
            color: #666;
            font-size: 16px;
        }
        .role-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 20px;
        }
        .card p {
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .card a {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .card a:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Secure Authentication System</h1>
        <div class="nav-right">
            <span>Welcome, <?php echo htmlspecialchars($profile['full_name']); ?></span>
            <a href="profile.php">Profile</a>
            <?php if ($isAdmin): ?>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Dashboard</h2>
            <p>Welcome back, <?php echo htmlspecialchars($profile['full_name']); ?>!</p>
            <div class="role-badge"><?php echo $rbac->getRoleName($roleId); ?></div>
        </div>

        <div class="cards-grid">
            <div class="card">
                <h3>👤 My Profile</h3>
                <p>View and update your personal information, contact details, and security settings.</p>
                <a href="profile.php">Go to Profile</a>
            </div>

            <div class="card">
                <h3>🔐 Security</h3>
                <p>Change your password and manage security settings for your account.</p>
                <a href="profile.php#security">Security Settings</a>
            </div>

            <?php if ($isAdmin): ?>
                <div class="card">
                    <h3>📊 Admin Panel</h3>
                    <p>Manage users, view audit logs, and access administrative functions.</p>
                    <a href="admin.php">Go to Admin</a>
                </div>

                <div class="card">
                    <h3>📋 Audit Logs</h3>
                    <p>View system activity logs and user action history.</p>
                    <a href="audit_logs.php">View Logs</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
