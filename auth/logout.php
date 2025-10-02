<?php
require_once __DIR__ . '/../lib/auth.php';

// Logout user
auth_logout();

// Redirect to home page
header('Location: ../index.php');
exit;
?>

