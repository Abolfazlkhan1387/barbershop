<?php
// Clear all caches and force refresh
session_start();

// Clear session data
session_destroy();
session_start();

// Clear any cached data
if (function_exists('opcache_reset')) {
    opcache_reset();
}

// Redirect to home page
header('Location: index.php');
exit;
?>
