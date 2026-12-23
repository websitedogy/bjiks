<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

$manuscript_id = isset($_GET['manuscript_id']) ? (int) $_GET['manuscript_id'] : 0;
$file_type = $_GET['type'] ?? 'manuscript';

if ($manuscript_id <= 0) {
    http_response_code(400);
    exit('Invalid manuscript ID');
}

$row = ($conn instanceof mysqli && !$conn->connect_error)
    ? bjiks_fetch_reviewer_manuscript($conn, $reviewer_id, $manuscript_id)
    : null;

if (!$row) {
    http_response_code(403);
    exit('You are not authorized to download this manuscript.');
}

$file_map = [
    'manuscript' => $row['manuscript_file'] ?? '',
    'title' => $row['title_file'] ?? '',
    'supplementary' => $row['supplementary_file'] ?? '',
];

$relative_path = $file_map[$file_type] ?? null;

if ($file_type === 'manuscript' && empty($relative_path)) {
    $relative_path = $row['title_file'] ?? '';
}

if (empty($relative_path)) {
    http_response_code(404);
    exit('No file available for download.');
}

$full_path = realpath(dirname(__DIR__, 4) . '/' . ltrim(str_replace('\\', '/', (string) $relative_path), '/'));
$uploads_root = realpath(dirname(__DIR__, 4) . '/uploads');

if (!$full_path || !$uploads_root || strpos($full_path, $uploads_root) !== 0 || !is_file($full_path)) {
    http_response_code(404);
    exit('File not found.');
}

$extension = strtolower(pathinfo($full_path, PATHINFO_EXTENSION));
$mime_types = [
    'pdf' => 'application/pdf',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'doc' => 'application/msword',
    'tex' => 'application/x-tex',
    'zip' => 'application/zip',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'csv' => 'text/csv',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
];

$download_name = ($row['manuscript_id'] ?? 'manuscript') . '_for_review.' . $extension;

header('Content-Type: ' . ($mime_types[$extension] ?? 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . $download_name . '"');
header('Content-Length: ' . filesize($full_path));
header('Cache-Control: no-store, no-cache, must-revalidate');
readfile($full_path);
exit;
