<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    redirect(BASE_URL . 'login.php');
} else {
    redirect(BASE_URL . 'dashboard.php');
}
?>
