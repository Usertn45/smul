<?php
include 'functions.php';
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

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $login = login($_POST['username'], $_POST['password']);
    if ($login) {
        $_SESSION['login_time'] = time();
        $message = '<div class="success">Login successful</div>';
    } else {
        $message = '<div class="error">Login failed. Invalid username or password.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>User Login</title>
<style>
    body {
        background: #f0f4f8;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .login-container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        width: 300px;
        box-sizing: border-box;
        text-align: center;
    }
    h1 {
        margin-bottom: 20px;
        color: #333;
    }
    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    button:hover {
        background: #0056b3;
    }
    .welcome-message {
        font-size: 18px;
        color: #28a745;
        margin-bottom: 15px;
    }
    .success {
        color: #28a745;
        margin-bottom: 15px;
    }
    .error {
        color: #dc3545;
        margin-bottom: 15px;
    }
    a.logout-link {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        color: #dc3545;
        font-weight: bold;
    }
    a.logout-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="login-container">
        <h1>User Login</h1>
        <?php
        echo $message;

        if (isset($_SESSION['user'])) {
            echo '<div class="welcome-message">Welcome, ' . htmlspecialchars($_SESSION['user']) . '</div>';
            echo '<a class="logout-link" href="logout.php">Logout</a>';
        } else {
            ?>
            <form method="POST" action="">
                <input type="text" name="username" placeholder="Username" required autofocus />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit" name="login">Login</button>
            </form>
            <?php
        }
        ?>
    </div>
</body>
</html>
