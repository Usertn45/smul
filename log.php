<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';
require_once 'session_handler.php';

$handler = new MySessionHandler($conn);
session_set_save_handler($handler, true);
session_start();

$timeout_duration = 1800;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$log_file = __DIR__ . '/logs/activity.log';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Activity Log</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1>Activity Log</h1>
    <div class="logs">
        <?php
        if (file_exists($log_file) && is_readable($log_file)) {
            $log_content = file_get_contents($log_file);
            echo nl2br(htmlspecialchars($log_content));
        } else {
            echo "Log file not found or unreadable.";
        }
        ?>
    </div>
</body>
</html>
