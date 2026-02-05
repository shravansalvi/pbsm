<?php
require_once 'config/config.php';
require_once 'includes/functions.php';


// Destroy session
session_unset();
session_destroy();

// Redirect to login page
redirect(BASE_URL . 'login.php');
?>
