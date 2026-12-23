<?php
require_once dirname(__DIR__, 2) . '/includes/author-auth.php';
require_once dirname(__DIR__, 2) . '/includes/author-helpers.php';

$manuscript_ref = trim((string) ($_GET['id'] ?? ''));
$file_type = trim((string) ($_GET['type'] ?? 'manuscript'));

if ($manuscript_ref === '') {
    http_response_code(400);
    exit('Invalid manuscript ID.');
}

$row = ($conn && $author_email !== '')
    ? bjiks_fetch_author_manuscript($conn, $manuscript_ref, $author_id, $author_email)
    : null;

if (!$row) {
    http_response_code(403);
    exit('You are not authorized to download this file.');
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
if ($file_type === 'manuscript' && $relative_path === '') {
    $relative_path = trim((string) ($row['title_file'] ?? ''));
    $file_type = $relative_path !== '' ? 'title' : 'manuscript';
}

if ($relative_path === '') {
    http_response_code(404);
    exit('No file available.');
}

$relative_path = ltrim(str_replace('\\', '/', $relative_path), '/');
$full_path = realpath(dirname(__DIR__, 4) . '/' . $relative_path);
$uploads_root = realpath(dirname(__DIR__, 4) . '/uploads');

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
