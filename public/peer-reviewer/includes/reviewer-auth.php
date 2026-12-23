<?php
require_once dirname(__DIR__, 3) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 3) . '/auth/database/db.php';
require_once __DIR__ . '/reviewer-helpers.php';
require_once __DIR__ . '/reviewer-paths.php';

$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$reviewer_login_href = $webBase . '/auth/frontend/login.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'reviewer') {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $redirect = 'public/peer-reviewer/frontend/dashboard/';
    if (preg_match('#/(public/peer-reviewer/.+?)(?:\?|$)#', $script, $matches)) {
        $redirect = ltrim($matches[1], '/');
        if (!str_ends_with($redirect, '/') && !str_ends_with($redirect, '.php')) {
            $redirect .= '/';
        }
        if (str_ends_with($redirect, '.php')) {
            $redirect = dirname($redirect) . '/';
        }
    }
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    if ($qs !== '') {
        $redirect .= (str_contains($redirect, '?') ? '&' : '?') . $qs;
    }
    header('Location: ' . $reviewer_login_href . '?redirect=' . rawurlencode($redirect));
    exit;
}

$reviewer_id = (int) $_SESSION['user_id'];
$reviewer_row = ($conn instanceof mysqli && !$conn->connect_error)
    ? bjiks_fetch_reviewer_by_id($conn, $reviewer_id)
    : null;

$is_admin_impersonating = !empty($_SESSION['admin_impersonating']);
if (!$reviewer_row || (!$is_admin_impersonating && !bjiks_reviewer_is_active_status($reviewer_row['status'] ?? ''))) {
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    header('Location: ' . $reviewer_login_href);
    exit;
}

$reviewer_name = trim((string) ($reviewer_row['full_name'] ?? $_SESSION['full_name'] ?? 'Reviewer'));
$reviewer_email = trim((string) ($reviewer_row['email'] ?? $_SESSION['email'] ?? ''));
$reviewer_initials = strtoupper(substr($reviewer_name !== '' ? $reviewer_name : 'R', 0, 1));

$_SESSION['user_id'] = (int) $reviewer_row['id'];
$_SESSION['role'] = 'reviewer';
$_SESSION['full_name'] = $reviewer_name;
$_SESSION['email'] = $reviewer_email;
$_SESSION['reviewer_user_id'] = $reviewer_row['user_id'] ?? ($_SESSION['reviewer_user_id'] ?? '');