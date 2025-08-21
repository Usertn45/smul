<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1>User Login</h1>
<?php
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $login = login($_POST['username'], $_POST['password']);
        echo $login ? '<p class="welcome-message">Login successful</p>' : '<p style="color:red;">Login failed</p>';
    } elseif (isset($_POST['logout'])) {
        logout();
        echo '<p>Logged out</p>';
    }
}

if (isset($_SESSION['user'])) {
    echo '<div class="welcome-message">Welcome, ' . htmlspecialchars($_SESSION['user']) . '</div>';
    echo '<form method="POST"><button name="logout" type="submit">Logout</button></form>';
} else {
    echo '<form method="POST">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login" type="submit">Login</button>
    </form>';
}
?>
</body>
</html>
