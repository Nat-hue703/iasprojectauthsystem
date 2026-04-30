<?php
/**
 * Home Page / Index
 * Redirects to login if not authenticated
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Auth.php';

$auth = new Auth();

// If logged in, go to dashboard
if ($auth->isLoggedIn()) {
    header('Location: pages/dashboard.php');
    exit;
}

// Otherwise redirect to login
header('Location: pages/login.php');
exit;
?>
