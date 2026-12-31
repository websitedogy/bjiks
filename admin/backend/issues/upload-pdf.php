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
if ($issueId <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid issue ID.']);
    exit;
}

$stmt = $conn->prepare('SELECT id FROM issues WHERE id = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not prepare issue lookup.']);
    exit;
}
$stmt->bind_param('i', $issueId);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not verify the issue.']);
    exit;
}
$issue = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$issue) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Issue not found.']);
    exit;
}

if (!isset($_FILES['pdf_file']) || !is_array($_FILES['pdf_file'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Choose a PDF file to upload.']);
    exit;
}

$file = $_FILES['pdf_file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'PDF upload failed. Check the file size and try again.']);
    exit;
}
if ((int) $file['size'] <= 0 || (int) $file['size'] > 10 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'PDF file size must be between 1 byte and 10 MB.']);
    exit;
}
if (strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Only PDF files are allowed.']);
    exit;
}

$handle = fopen($file['tmp_name'], 'rb');
$signature = $handle ? fread($handle, 5) : false;
if ($handle) {
    fclose($handle);
}
if ($signature !== '%PDF-') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'The selected file is not a valid PDF.']);
    exit;
}

$uploadDir = dirname(__DIR__, 3) . '/uploads/pdfs/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not create the PDF upload directory.']);
    exit;
}

try {
    $filename = 'issue_' . $issueId . '_' . bin2hex(random_bytes(8)) . '.pdf';
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not create a safe PDF filename.']);
    exit;
}

$targetPath = $uploadDir . $filename;
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not store the uploaded PDF.']);
    exit;
}

$pdfPath = 'uploads/pdfs/' . $filename;
$stmt = $conn->prepare('UPDATE issues SET pdf_file = ? WHERE id = ?');
if (!$stmt) {
    unlink($targetPath);
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not prepare the PDF record update.']);
    exit;
}
$stmt->bind_param('si', $filename, $issueId);
if (!$stmt->execute()) {
    $stmt->close();
    unlink($targetPath);
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save the uploaded PDF record.']);
    exit;
}
$stmt->close();

echo json_encode([
    'ok' => true,
    'pdf_url' => $pdfPath,
    'file_name' => $filename,
]);
