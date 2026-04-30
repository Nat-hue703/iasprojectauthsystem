<?php
/**
 * Session and Authentication Check
 * Include this file on pages that require login
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Auth.php';

$auth = new Auth();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: ' . APP_URL . '/pages/login.php');
    exit;
}

// Verify session is still valid
if (!$auth->verifySession()) {
    header('Location: ' . APP_URL . '/pages/login.php?error=Session expired');
    exit;
}

// Get current user info
$userId = $auth->getCurrentUserId();
$userRole = $auth->getCurrentUserRole();
$userEmail = $_SESSION['email'] ?? '';
?>
