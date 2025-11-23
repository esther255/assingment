<?php
include"$conn.php";

// clear session
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 36000, $params['path'], $params['domain'] ?? $_SERVER['HTTP_HOST']);
session_destroy();

// clear remember cookie and DB token if present
if (!empty($_COOKIE['remember'])) {
    $parts = explode(':', $_COOKIE['remember']);
    if (count($parts) === 2) {
        $selector = $parts[0];
        clear_remember_cookie($conn, $selector);
    } else {
        clear_remember_cookie($conn);
    }
}

header('Location: login.php');
exit;
