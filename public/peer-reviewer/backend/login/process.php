<?php
require_once dirname(__DIR__, 4) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 4) . '/auth/database/db.php';
require_once dirname(__DIR__, 4) . '/auth/includes/portal-auth.php';
require_once dirname(__DIR__, 4) . '/auth/includes/url-helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/login/');
    exit;
}

$login_identifier = trim($_POST['email'] ?? $_POST['login_identifier'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$next = bjiks_sanitize_reviewer_redirect($_POST['next'] ?? null);
$return_to = bjiks_sanitize_portal_return_url(
    $_POST['return_to'] ?? null,
    '../../frontend/login/'
);

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['reviewer_login_error'] = 'Unable to connect. Please try again later.';
    header('Location: ' . $return_to);
    exit;
}

$result = bjiks_login_reviewer($conn, $login_identifier, $password);
if (!$result['ok']) {
    $_SESSION['reviewer_login_error'] = $result['message'];
    header('Location: ' . $return_to);
    exit;
}

unset($_SESSION['reviewer_login_error'], $_SESSION['portal_login_error']);
bjiks_establish_reviewer_session($result['user']);

$base = bjiks_web_base_path();
if (!preg_match('#^https?://#i', $next)) {
    $next = ($base === '' ? '' : $base) . '/' . ltrim($next, '/');
}
header('Location: ' . $next);
exit;