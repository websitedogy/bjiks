<?php
/**
 * Redeem a one-time admin impersonation token and open the portal dashboard.
 */

require_once __DIR__ . '/../includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../includes/impersonation.php';
require_once __DIR__ . '/../includes/portal-auth.php';

$token = trim((string) ($_GET['token'] ?? ''));

if ($token === '' || !($conn instanceof mysqli) || $conn->connect_error) {
    header('Location: ../frontend/login.php');
    exit;
}

$payload = bjiks_impersonation_redeem_token($conn, $token);
if ($payload === null) {
    header('Location: ../frontend/login.php');
    exit;
}

$role = $payload['role'];
$user_id = (int) $payload['user_id'];

if ($role === 'author') {
    $stmt = $conn->prepare('SELECT id, email, given_name, family_name, user_id FROM authors WHERE id = ? LIMIT 1');
} else {
    $stmt = $conn->prepare('SELECT id, email, full_name, user_id, status FROM reviewers WHERE id = ? LIMIT 1');
}

if (!$stmt) {
    header('Location: ../frontend/login.php');
    exit;
}

$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: ../frontend/login.php');
    exit;
}

// Fresh portal session (BJIKS_PORTAL cookie — not admin PHPSESSID).
bjiks_start_portal_session(true);

if ($role === 'author') {
    bjiks_establish_author_session($user);
    $_SESSION['admin_impersonating'] = true;
    if (!empty($payload['admin_id'])) {
        $_SESSION['impersonated_by_admin_id'] = (int) $payload['admin_id'];
    }
    session_write_close();
    header('Location: ' . bjiks_portal_post_login_url('author'));
    exit;
}

bjiks_establish_reviewer_session($user);
$_SESSION['admin_impersonating'] = true;
if (!empty($payload['admin_id'])) {
    $_SESSION['impersonated_by_admin_id'] = (int) $payload['admin_id'];
}
session_write_close();
header('Location: ' . bjiks_portal_post_login_url('reviewer'));
exit;
