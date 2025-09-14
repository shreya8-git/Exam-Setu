<?php
require_once 'includes/config.php';

// Check if user is logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    // User is logged in, redirect to dashboard
    redirect('dashboard.php');
} else {
    // User is not logged in, redirect to login page
    redirect('login.php');
}
?>
