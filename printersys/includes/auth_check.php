<?php
/**
 * Authentication Check
 * Include this file at the top of protected pages
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect(BASE_URL . 'login.php');
}

// Check session timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    redirect(BASE_URL . 'login.php?timeout=1');
}

// Update last activity time
$_SESSION['last_activity'] = time();

// Get database connection
$conn = getDBConnection();
?>
