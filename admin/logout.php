<?php
require_once __DIR__ . '/../lib/auth.php';

// Logout user
auth_logout();

// Redirect to login page
header('Location: login.php');
exit;
?>