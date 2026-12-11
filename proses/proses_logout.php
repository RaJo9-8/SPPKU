<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode logout tidak valid");
}

$token = $_POST['token'] ?? '';
if (!isset($_SESSION['token']) || !is_string($_SESSION['token']) || !is_string($token)
    || !hash_equals($_SESSION['token'], $token)) {
    http_response_code(403);
    exit("Token logout tidak valid");
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookie['path'],
        $cookie['domain'],
        $cookie['secure'],
        $cookie['httponly']
    );
}

session_destroy();
header('Location: index.php?page=login');
exit;

