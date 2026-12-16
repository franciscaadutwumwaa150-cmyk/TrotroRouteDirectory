<?php
session_start();
require __DIR__ . '/database.php';

// Makes text safe to show on a page
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Sends visitors who are not logged in to the login page
function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// CSRF: a secret value that only our own forms know
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf()
{
    $sent = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    if (!hash_equals(csrf_token(), $sent)) {
        exit('Form expired. Go back, refresh and try again.');
    }
}