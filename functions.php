<?php
// functions.php

require_once 'config.php';



$users = [
    [
        'username' => 'Guna',
        'password' => password_hash('gunas123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ],
    [
        'username' => 'user_in',
        'password' => password_hash('user45', PASSWORD_DEFAULT),
        'role' => 'user'
    ]
];


function login($username, $password) {
    global $users;
    foreach ($users as $user) {
        if ($user['username'] == $username && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $user['role'];
            log_action("$username logged in.");
            return true;
        }
    }
    log_action("Failed login attempt for $username");
    return false;
}

function logout() {
    session_destroy();
    log_action("User logged out.");
}

// Logging function
function log_action($action) {
    $line = date('Y-m-d H:i:s') . " - $action" . PHP_EOL;
    file_put_contents(__DIR__ . '/logs/activity.log', $line, FILE_APPEND);
}

// Example DB function
function get_users_from_db() {
    global $conn;
    $result = $conn->query("SELECT id, username, role FROM users");
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>
