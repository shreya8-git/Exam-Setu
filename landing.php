<?php
require_once 'includes/config.php';

// If user is already logged in, redirect to main site
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    redirect('index.php');
}

// If user is not logged in, redirect to login page
redirect('login.php');
?>
