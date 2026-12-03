<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = new PDO(
    'mysql:host=localhost;dbname=milktea_shop;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);


function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}


function require_login()
{
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit;
    }
}


function csrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}


function verify_csrf()
{
    if (!hash_equals(csrf(), $_POST['csrf'] ?? '')) {
        die('Invalid form token.');
    }
}
