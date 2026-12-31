<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/../../includes/db.php';

$issueId = (int) ($_POST['issue_id'] ?? 0);
$pageContent = (string) ($_POST['page_content'] ?? '');
$title = trim((string) ($_POST['title'] ?? ''));
if ($issueId <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid issue ID.']);
    exit;
}

$stmt = $conn->prepare('SELECT status FROM issues WHERE id = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not prepare autosave.']);
    exit;
}
$stmt->bind_param('i', $issueId);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not load the issue for autosave.']);
    exit;
}
$issue = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$issue) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Issue not found.']);
    exit;
}

if ($issue['status'] === 'draft' && $title !== '') {
    $stmt = $conn->prepare('UPDATE issues SET page_content = ?, title = ? WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('ssi', $pageContent, $title, $issueId);
    }
} else {
    $stmt = $conn->prepare('UPDATE issues SET page_content = ? WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('si', $pageContent, $issueId);
    }
}
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not prepare autosave update.']);
    exit;
}
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save builder changes.']);
    exit;
}
$stmt->close();

echo json_encode(['ok' => true]);
