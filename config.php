<?php
// config.php
//session_start();
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Use the MySQL user (often 'root')
define('DB_PASS', ''); // Use your MySQL password (often empty for 'root' on XAMPP)
define('DB_NAME', 'smul_db');

// MySQLi Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
