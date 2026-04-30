<?php
/**
 * Check Admin Access
 * Include on pages that require admin role
 */

require_once __DIR__ . '/check_auth.php';
require_once __DIR__ . '/../classes/RBAC.php';

$rbac = new RBAC();

// Check if user is admin
if (!$rbac->isAdmin($userId)) {
    header('Location: ' . APP_URL . '/pages/unauthorized.php');
    exit;
}
?>
