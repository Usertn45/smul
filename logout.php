<?php
require_once 'config.php';
require_once 'session_handler.php';

// Create and register the session handler
$handler = new MySessionHandler($conn);
session_set_save_handler($handler, true);
session_start();

// Clear all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: index.php');
exit;
?>
