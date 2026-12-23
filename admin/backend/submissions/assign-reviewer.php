<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';

$frontend_base = '../../frontend/';
$login_url = $frontend_base . 'login/';
$default_list = $frontend_base . 'submissions/list/?stage=all';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . $login_url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $default_list);
    exit;
}

$redirect_to = $default_list;
if (!empty($_SERVER['HTTP_REFERER'])) {
    $ref = parse_url((string) $_SERVER['HTTP_REFERER']);
    $path = str_replace('\\', '/', (string) ($ref['path'] ?? ''));
    $query = [];
    if (!empty($ref['query'])) {
        parse_str((string) $ref['query'], $query);
    }

    if (str_contains($path, '/submissions/list')) {
        $stage = (string) ($query['stage'] ?? 'all');
        $allowed = ['all', 'new', 'awaiting', 'reviews_received', 'decided'];
        if (!in_array($stage, $allowed, true)) {
            $stage = 'all';
        }
        $redirect_to = $frontend_base . 'submissions/list/?stage=' . rawurlencode($stage);
    } elseif (str_contains($path, '/submissions/detail')) {
        $ms = trim((string) ($query['id'] ?? ''));
        $redirect_to = $ms !== ''
            ? $frontend_base . 'submissions/detail/?id=' . rawurlencode($ms)
            : $default_list;
    } elseif (str_contains($path, '/submissions/dashboard')) {
        $redirect_to = $frontend_base . 'submissions/dashboard/';
    }
}

function bjiks_assign_redirect(string $url, array $extraQuery = []): void
{
    if ($extraQuery !== []) {
        $sep = str_contains($url, '?') ? '&' : '?';
        $url .= $sep . http_build_query($extraQuery);
    }
    header('Location: ' . $url);
    exit;
}

if (empty($_POST['manuscript_id']) || empty($_POST['reviewer_id']) || empty($_POST['deadline'])) {
    $_SESSION['reviewer_assign_error'] = 'Missing required fields.';
    bjiks_assign_redirect($redirect_to);
}

$manuscript_id = (int) $_POST['manuscript_id'];
$reviewer_id = (int) $_POST['reviewer_id'];
$deadline = sanitize_input($_POST['deadline']);

if ($manuscript_id <= 0 || $reviewer_id <= 0 || $deadline === '') {
    $_SESSION['reviewer_assign_error'] = 'Invalid assignment data.';
    bjiks_assign_redirect($redirect_to);
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['reviewer_assign_error'] = 'Database connection failed.';
    bjiks_assign_redirect($redirect_to);
}

$reviewer_check = $conn->prepare("SELECT id FROM reviewers WHERE id = ? AND status IN ('active', 'approved') LIMIT 1");
if (!$reviewer_check) {
    $_SESSION['reviewer_assign_error'] = 'Could not validate reviewer.';
    bjiks_assign_redirect($redirect_to);
}
$reviewer_check->bind_param('i', $reviewer_id);
$reviewer_check->execute();
if (!$reviewer_check->get_result()->fetch_assoc()) {
    $reviewer_check->close();
    $_SESSION['reviewer_assign_error'] = 'Selected reviewer is not active.';
    bjiks_assign_redirect($redirect_to);
}
$reviewer_check->close();

$dup_check = $conn->prepare('SELECT id FROM reviewer_assignments WHERE manuscript_id = ? AND reviewer_id = ? LIMIT 1');
if ($dup_check) {
    $dup_check->bind_param('ii', $manuscript_id, $reviewer_id);
    $dup_check->execute();
    if ($dup_check->get_result()->fetch_assoc()) {
        $dup_check->close();
        $_SESSION['reviewer_assign_error'] = 'This reviewer is already assigned to this manuscript.';
        bjiks_assign_redirect($redirect_to);
    }
    $dup_check->close();
}

$invitation_token = bin2hex(random_bytes(32));

$sql = 'INSERT INTO reviewer_assignments (manuscript_id, reviewer_id, invitation_token, deadline)
        VALUES (?, ?, ?, ?)';
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['reviewer_assign_error'] = 'Could not prepare assignment.';
    bjiks_assign_redirect($redirect_to);
}
$stmt->bind_param('iiss', $manuscript_id, $reviewer_id, $invitation_token, $deadline);

if (!$stmt->execute()) {
    $err = $stmt->error;
    $stmt->close();
    $_SESSION['reviewer_assign_error'] = 'Error assigning reviewer: ' . $err;
    bjiks_assign_redirect($redirect_to);
}
$stmt->close();

$update_stmt = $conn->prepare("UPDATE manuscripts SET status = 'under_review' WHERE id = ?");
if ($update_stmt) {
    $update_stmt->bind_param('i', $manuscript_id);
    $update_stmt->execute();
    $update_stmt->close();
}

$info_stmt = $conn->prepare("
    SELECT m.manuscript_id AS ms_code, m.title,
           rev.full_name AS reviewer_name, rev.email AS reviewer_email
    FROM manuscripts m
    JOIN reviewers rev ON rev.id = ?
    WHERE m.id = ?
    LIMIT 1
");
$info = null;
if ($info_stmt) {
    $info_stmt->bind_param('ii', $reviewer_id, $manuscript_id);
    $info_stmt->execute();
    $info = $info_stmt->get_result()->fetch_assoc();
    $info_stmt->close();
}

$_SESSION['reviewer_assign_success'] = [
    'manuscript_internal_id' => $manuscript_id,
    'manuscript_code' => $info['ms_code'] ?? '',
    'manuscript_title' => $info['title'] ?? '',
    'reviewer_name' => $info['reviewer_name'] ?? '',
    'reviewer_email' => $info['reviewer_email'] ?? '',
    'deadline' => $deadline,
];

bjiks_assign_redirect($redirect_to, ['success' => 'assigned']);
