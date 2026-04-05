<?php
// If student is logged in and trying to access public pages, redirect to dashboard
if (isset($_SESSION['student_id'])) {
    $current_page = basename($_SERVER['PHP_SELF']);
    $public_pages = ['index.php', 'registration.php', 'results.php'];
    
    if (in_array($current_page, $public_pages)) {
        header('Location: dashboard');
        exit();
    }
}
