<?php
require_once dirname(__DIR__, 3) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 3) . '/auth/database/db.php';
require_once __DIR__ . '/author-helpers.php';

$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$author_login_href = $webBase . '/auth/frontend/login.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'author') {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $redirect = 'public/author/frontend/dashboard/';
    if (preg_match('#/(public/author/.+?)(?:\?|$)#', $script, $matches)) {
        $redirect = ltrim($matches[1], '/');
        if (!str_ends_with($redirect, '/')) {
            $redirect = dirname($redirect) . '/';
        }
    }
    header('Location: ' . $author_login_href . '?redirect=' . rawurlencode($redirect));
    exit;
}

$author_id = (int) $_SESSION['user_id'];
$author_name = $_SESSION['full_name'] ?? 'Author';
$author_email = trim((string) ($_SESSION['email'] ?? ''));

if ($author_email === '' && $conn instanceof mysqli) {
    $stmt = $conn->prepare('SELECT email, given_name, family_name FROM authors WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $author_id);
        $stmt->execute();
        $author = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($author) {
            $author_email = trim((string) $author['email']);
            $_SESSION['email'] = $author_email;
            if (empty($_SESSION['full_name'])) {
                $_SESSION['full_name'] = trim(($author['given_name'] ?? '') . ' ' . ($author['family_name'] ?? ''));
                $author_name = $_SESSION['full_name'] ?: 'Author';
            }
        }
    }
}

$frontend_base = '../';
$backend_base = '../../backend/';
?>
