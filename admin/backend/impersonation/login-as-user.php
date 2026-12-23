<?php
/**
 * Admin "Login as User" — create a one-time token, then hand off to portal session.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/db.php';
require_once dirname(__DIR__, 3) . '/auth/includes/impersonation.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../frontend/login/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/dashboard/');
    exit;
}

$role = strtolower(trim((string) ($_POST['role'] ?? '')));
$user_id = (int) ($_POST['user_id'] ?? 0);
$return_to = trim((string) ($_POST['return_to'] ?? '../../frontend/dashboard/'));
// Allow relative admin frontend returns only (no absolute/external URLs).
if (
    $return_to === ''
    || str_contains($return_to, '://')
    || str_starts_with($return_to, '/')
    || !preg_match('#^\.\./\.\./frontend/(authors|reviewers|dashboard)/#', $return_to)
) {
    $return_to = '../../frontend/dashboard/';
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['admin_error'] = 'Database connection failed.';
    header('Location: ' . $return_to);
    exit;
}

if ($user_id <= 0 || !in_array($role, ['author', 'reviewer'], true)) {
    $_SESSION['admin_error'] = 'Invalid user selected.';
    header('Location: ' . $return_to);
    exit;
}

if ($role === 'author') {
    $stmt = $conn->prepare('SELECT id FROM authors WHERE id = ? LIMIT 1');
} else {
    $stmt = $conn->prepare('SELECT id FROM reviewers WHERE id = ? LIMIT 1');
}

if (!$stmt) {
    $_SESSION['admin_error'] = 'Could not load user account.';
    header('Location: ' . $return_to);
    exit;
}

$stmt->bind_param('i', $user_id);
$stmt->execute();
$exists = (bool) $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$exists) {
    $_SESSION['admin_error'] = ucfirst($role) . ' not found.';
    header('Location: ' . $return_to);
    exit;
}

$admin_id = isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
$token = bjiks_impersonation_create_token($conn, $role, $user_id, $admin_id, 120);

if ($token === null) {
    $_SESSION['admin_error'] = 'Could not start user session. Please try again.';
    header('Location: ' . $return_to);
    exit;
}

// Keep admin session intact; portal page opens its own session from the token.
header('Location: ../../../auth/backend/impersonate.php?token=' . rawurlencode($token));
exit;
