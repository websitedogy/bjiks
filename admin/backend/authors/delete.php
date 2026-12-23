<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/author-delete.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../authors/');
    exit;
}

if (!$conn instanceof mysqli) {
    $_SESSION['admin_error'] = 'Database connection not available.';
    header('Location: ../authors/');
    exit;
}

$result = bjiks_admin_delete_author($conn, (int) ($_POST['author_id'] ?? 0));

if ($result['ok']) {
    $_SESSION['admin_success'] = $result['message'];
} else {
    $_SESSION['admin_error'] = $result['message'];
}

$redirect = '../authors/?page=' . max(1, (int) ($_POST['return_page'] ?? 1));
$return_search = trim((string) ($_POST['return_search'] ?? ''));
if ($return_search !== '') {
    $redirect .= '&search=' . urlencode($return_search);
}

header('Location: ' . $redirect);
exit;
