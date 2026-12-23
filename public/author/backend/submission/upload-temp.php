<?php
/**
 * Per-file server validation + temp store.
 * "Accepted" in the UI must come from this endpoint, not client JS alone.
 */
ob_start();
require_once dirname(__DIR__, 4) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 4) . '/auth/database/db.php';

header('Content-Type: application/json; charset=utf-8');

function bjiks_temp_json(bool $ok, string $message, array $extra = []): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    echo json_encode(array_merge(['success' => $ok, 'message' => $message], $extra));
    exit;
}

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'author') {
    bjiks_temp_json(false, 'Please sign in as an author.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    bjiks_temp_json(false, 'Invalid request method.');
}

$slot = trim((string) ($_POST['slot'] ?? ''));
$slotRules = [
    'titleFile' => ['label' => 'Title File', 'subdir' => 'titles', 'ext' => ['doc', 'docx', 'pages', 'rtf', 'rtfd'], 'max_mb' => 10, 'required' => true],
    'msFile' => ['label' => 'Manuscript File', 'subdir' => 'manuscripts', 'ext' => ['doc', 'docx', 'pages', 'rtf', 'rtfd'], 'max_mb' => 20, 'required' => true],
    'suppFile' => ['label' => 'Supplementary File', 'subdir' => 'supplementary', 'ext' => [], 'max_mb' => 50, 'required' => false],
    'copyrightFile' => ['label' => 'Copyright File', 'subdir' => 'copyright', 'ext' => ['pdf', 'doc', 'docx'], 'max_mb' => 10, 'required' => false],
    'revisedFile' => ['label' => 'Revised Article File', 'subdir' => 'revised', 'ext' => ['doc', 'docx', 'pages', 'rtf', 'rtfd'], 'max_mb' => 20, 'required' => false],
];

if (!isset($slotRules[$slot])) {
    bjiks_temp_json(false, 'Unknown upload slot.');
}

$rules = $slotRules[$slot];
$action = trim((string) ($_POST['action'] ?? 'upload'));

if (!isset($_SESSION['submission_temps']) || !is_array($_SESSION['submission_temps'])) {
    $_SESSION['submission_temps'] = [];
}

if ($action === 'clear') {
    $prev = $_SESSION['submission_temps'][$slot] ?? null;
    if (is_array($prev) && !empty($prev['path'])) {
        $abs = dirname(__DIR__, 4) . '/' . ltrim(str_replace('\\', '/', (string) $prev['path']), '/');
        if (is_file($abs)) {
            @unlink($abs);
        }
    }
    unset($_SESSION['submission_temps'][$slot]);
    bjiks_temp_json(true, $rules['label'] . ' cleared.');
}

if (!isset($_FILES['file']) || !is_array($_FILES['file'])) {
    bjiks_temp_json(false, $rules['label'] . ' is required.');
}

$file = $_FILES['file'];
$errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
if ($errorCode === UPLOAD_ERR_NO_FILE) {
    bjiks_temp_json(false, $rules['label'] . ' is required.');
}
if ($errorCode !== UPLOAD_ERR_OK) {
    $limit = ini_get('upload_max_filesize') ?: 'server limit';
    $map = [
        UPLOAD_ERR_INI_SIZE => "{$rules['label']} exceeds server limit (upload_max_filesize={$limit}).",
        UPLOAD_ERR_FORM_SIZE => "{$rules['label']} exceeds form size limit.",
        UPLOAD_ERR_PARTIAL => "{$rules['label']} was only partially uploaded.",
        UPLOAD_ERR_NO_TMP_DIR => 'Server temp folder missing.',
        UPLOAD_ERR_CANT_WRITE => 'Server could not write the uploaded file.',
        UPLOAD_ERR_EXTENSION => 'A PHP extension blocked the upload.',
    ];
    bjiks_temp_json(false, $map[$errorCode] ?? ("Failed to upload {$rules['label']} (code {$errorCode})."));
}

$maxBytes = (int) $rules['max_mb'] * 1024 * 1024;
if ((int) $file['size'] <= 0) {
    bjiks_temp_json(false, $rules['label'] . ' is empty.');
}
if ((int) $file['size'] > $maxBytes) {
    bjiks_temp_json(false, $rules['label'] . ' exceeds ' . $rules['max_mb'] . ' MB.');
}

$originalName = trim(str_replace('\\', '/', (string) ($file['name'] ?? 'file')));
$originalName = preg_replace('/\s+\./', '.', $originalName) ?? $originalName;
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$extension = preg_replace('/[^a-z0-9]/', '', $extension ?? '') ?? '';

$mime = strtolower(trim((string) ($file['type'] ?? '')));
$mimeToExt = [
    'application/msword' => 'doc',
    'application/vnd.ms-word' => 'doc',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    'application/pdf' => 'pdf',
    'application/rtf' => 'rtf',
    'text/rtf' => 'rtf',
];
$allowed = $rules['ext'];
if (($extension === '' || ($allowed !== [] && !in_array($extension, $allowed, true)))
    && isset($mimeToExt[$mime])
    && ($allowed === [] || in_array($mimeToExt[$mime], $allowed, true))
) {
    $extension = $mimeToExt[$mime];
}

if ($allowed !== [] && !in_array($extension, $allowed, true)) {
    bjiks_temp_json(
        false,
        'Rejected: .' . ($extension !== '' ? $extension : '?') . ' not allowed for ' . $rules['label']
        . '. Allowed: .' . implode(', .', $allowed)
    );
}
if ($extension === '') {
    $extension = 'bin';
}

$authorId = (int) $_SESSION['user_id'];
$projectRoot = dirname(__DIR__, 4);
$tmpDir = $projectRoot . '/uploads/tmp/' . $authorId;
if (!is_dir($tmpDir) && !mkdir($tmpDir, 0755, true) && !is_dir($tmpDir)) {
    bjiks_temp_json(false, 'Could not create temp upload folder. Check uploads/tmp permissions.');
}
if (!is_writable($tmpDir)) {
    bjiks_temp_json(false, 'Temp upload folder is not writable (uploads/tmp).');
}

// Remove previous temp for this slot
$prev = $_SESSION['submission_temps'][$slot] ?? null;
if (is_array($prev) && !empty($prev['path'])) {
    $oldAbs = $projectRoot . '/' . ltrim(str_replace('\\', '/', (string) $prev['path']), '/');
    if (is_file($oldAbs)) {
        @unlink($oldAbs);
    }
}

$token = bin2hex(random_bytes(8));
$safeSlot = preg_replace('/[^a-zA-Z0-9_\-]/', '', $slot) ?: 'file';
$filename = $safeSlot . '_' . $token . '.' . $extension;
$relative = 'uploads/tmp/' . $authorId . '/' . $filename;
$absolute = $projectRoot . '/' . $relative;

$tmp = (string) ($file['tmp_name'] ?? '');
if ($tmp === '' || !is_uploaded_file($tmp)) {
    bjiks_temp_json(false, 'Invalid temp upload. Please try again.');
}
if (!move_uploaded_file($tmp, $absolute)) {
    bjiks_temp_json(false, 'Server rejected save for ' . $rules['label'] . '. Check uploads/ permissions.');
}

$_SESSION['submission_temps'][$slot] = [
    'path' => $relative,
    'name' => basename($originalName),
    'ext' => $extension,
    'subdir' => $rules['subdir'],
    'size' => (int) $file['size'],
    'uploaded_at' => time(),
];

$sizeMb = number_format(((int) $file['size']) / (1024 * 1024), 2);
bjiks_temp_json(true, 'Server accepted: ' . basename($originalName) . ' (' . $sizeMb . ' MB)', [
    'slot' => $slot,
    'file_name' => basename($originalName),
    'size_mb' => $sizeMb,
    'temp_path' => $relative,
]);
