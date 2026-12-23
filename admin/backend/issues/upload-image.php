<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized.']);
    exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/page-content-helpers.php';

$articleId = (int) ($_POST['issue_id'] ?? $_GET['issue_id'] ?? 0);
if ($articleId <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid article ID.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'ok'     => true,
        'images' => bjiks_list_page_images($articleId),
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

$stmt = $conn->prepare('SELECT id FROM issues WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $articleId);
$stmt->execute();
if (!$stmt->get_result()->fetch_assoc()) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Article not found.']);
    exit;
}
$stmt->close();

$result = bjiks_handle_page_image_upload($articleId);
echo json_encode($result);
