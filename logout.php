<?php
require_once 'includes/config.php';

// Destroy all session data
session_start();
session_destroy();

// Clear any session cookies
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirect to login page
redirect('login.php');
?>
