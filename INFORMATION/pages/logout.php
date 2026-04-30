<?php
require_once __DIR__ . '/../includes/check_auth.php';

// Perform logout
$result = $auth->logout();

// Redirect to login
header('Location: login.php?message=' . urlencode($result['message']));
exit;
?>
