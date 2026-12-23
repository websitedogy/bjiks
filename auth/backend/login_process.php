<?php
require_once __DIR__ . '/../includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../includes/portal-auth.php';
require_once __DIR__ . '/../includes/url-helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/login.php');
    exit;
}

if (!$conn instanceof mysqli || $conn->connect_error) {
    $_SESSION['portal_login_error'] = 'Database connection failed. Please try again later.';
    header('Location: ' . ($_POST['return_to'] ?? '../frontend/login.php'));
    exit;
}

$role = strtolower(trim((string) ($_POST['role'] ?? 'author')));
$login_identifier = trim((string) ($_POST['login_identifier'] ?? $_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$return_to = bjiks_sanitize_portal_return_url($_POST['return_to'] ?? null, '../frontend/login.php');

$base = bjiks_web_base_path();

if ($role === 'reviewer') {
    $result = bjiks_login_reviewer($conn, $login_identifier, $password);
    if ($result['ok']) {
        unset($_SESSION['reviewer_login_error'], $_SESSION['portal_login_error']);
        bjiks_establish_reviewer_session($result['user']);
        $next = bjiks_sanitize_reviewer_redirect($_POST['next'] ?? null);
        header('Location: ' . $base . '/' . ltrim($next, '/'));
        exit;
    }

    $_SESSION['reviewer_login_error'] = $result['message'];
    header('Location: ' . $return_to);
    exit;
}

$result = bjiks_login_author($conn, $login_identifier, $password);
if ($result['ok']) {
    unset($_SESSION['author_login_error'], $_SESSION['portal_login_error']);
    bjiks_establish_author_session($result['user']);
    $redirect = bjiks_sanitize_author_redirect($_POST['redirect'] ?? null);
    header('Location: ' . $base . '/' . ltrim($redirect, '/'));
    exit;
}

$_SESSION['author_login_error'] = $result['message'];
header('Location: ' . $return_to);
exit;
