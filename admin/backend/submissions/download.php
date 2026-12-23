<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    exit('Unauthorized');
}

$manuscript_ref = trim((string) ($_GET['id'] ?? ''));
$file_type = trim((string) ($_GET['type'] ?? 'manuscript'));

if ($manuscript_ref === '') {
    http_response_code(400);
    exit('Invalid manuscript ID.');
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(500);
    exit('Database connection failed.');
}

$stmt = $conn->prepare('SELECT manuscript_id, title_file, manuscript_file, supplementary_file, copyright_file, revised_article_file FROM manuscripts WHERE manuscript_id = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    exit('Could not prepare file lookup.');
}

$stmt->bind_param('s', $manuscript_ref);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    http_response_code(404);
    exit('Manuscript not found.');
}

$file_map = [
    'title' => $row['title_file'] ?? '',
    'manuscript' => $row['manuscript_file'] ?? '',
    'supplementary' => $row['supplementary_file'] ?? '',
    'copyright' => $row['copyright_file'] ?? '',
    'revised' => $row['revised_article_file'] ?? '',
];

if (!array_key_exists($file_type, $file_map)) {
    http_response_code(400);
    exit('Invalid file type.');
}

$relative_path = trim((string) $file_map[$file_type]);

// Default: manuscript, then title page.
if ($file_type === 'manuscript' && $relative_path === '') {
    $relative_path = trim((string) ($row['title_file'] ?? ''));
    $file_type = $relative_path !== '' ? 'title' : 'manuscript';
}

if ($relative_path === '') {
    http_response_code(404);
    exit('No file available.');
}

$relative_path = ltrim(str_replace('\\', '/', $relative_path), '/');
$project_root = dirname(__DIR__, 3); // admin/backend/submissions → project root
$full_path = realpath($project_root . '/' . $relative_path);
$uploads_root = realpath($project_root . '/uploads');

if (!$full_path || !$uploads_root || strpos(str_replace('\\', '/', $full_path), str_replace('\\', '/', $uploads_root)) !== 0 || !is_file($full_path)) {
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

$download_name = ($row['manuscript_id'] ?: 'manuscript') . '_' . $file_type . '.' . $extension;
$disposition = ($extension === 'pdf') ? 'inline' : 'attachment';

if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: ' . ($mime_types[$extension] ?? 'application/octet-stream'));
header('Content-Disposition: ' . $disposition . '; filename="' . $download_name . '"');
header('Content-Length: ' . filesize($full_path));
header('Cache-Control: no-store, no-cache, must-revalidate');
readfile($full_path);
exit;
