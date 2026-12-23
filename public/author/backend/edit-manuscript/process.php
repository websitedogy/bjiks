<?php
require_once dirname(__DIR__, 2) . '/includes/author-auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/submissions/');
    exit;
}

$manuscript_id = trim((string) ($_POST['manuscript_id'] ?? ''));
$article_title = trim((string) ($_POST['articleTitle'] ?? ''));
$abstract = trim((string) ($_POST['abstractText'] ?? ''));
$keywords = trim((string) ($_POST['keywords'] ?? ''));
$editor_comments = trim((string) ($_POST['editorComments'] ?? ''));

function bjiks_edit_redirect(string $manuscript_id, string $errorKey, string $detail = ''): void
{
    if ($detail !== '') {
        $_SESSION['edit_manuscript_error'] = $detail;
    }
    header('Location: ../../frontend/edit-manuscript/index.php?id=' . rawurlencode($manuscript_id) . '&error=' . rawurlencode($errorKey));
    exit;
}

if ($manuscript_id === '' || $article_title === '' || $abstract === '' || $keywords === '') {
    bjiks_edit_redirect($manuscript_id, 'missing_fields', 'Please fill in all required fields.');
}

$manuscript = ($conn && $author_email !== '')
    ? bjiks_fetch_author_manuscript($conn, $manuscript_id, $author_id, $author_email)
    : null;

if (!$manuscript) {
    header('Location: ../../frontend/submissions/?error=not_found');
    exit;
}

function bjiks_edit_upload_error_message(int $errorCode, string $label): string
{
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $limit = ini_get('upload_max_filesize') ?: 'server limit';
            return "{$label} is too large for the server (PHP upload_max_filesize={$limit}). Increase this in Hostinger PHP settings, or upload a smaller file.";
        case UPLOAD_ERR_PARTIAL:
            return "{$label} was only partially uploaded. Please try again.";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Server temp folder missing. Cannot upload {$label}.";
        case UPLOAD_ERR_CANT_WRITE:
            return "Server could not write {$label}. Check disk space / permissions.";
        case UPLOAD_ERR_EXTENSION:
            return "A PHP extension blocked {$label}.";
        default:
            return "Failed to upload {$label} (error code {$errorCode}).";
    }
}

function bjiks_edit_upload_file(
    string $file_key,
    string $upload_subdir,
    string $manuscript_id,
    string $label,
    array $allowed_extensions,
    int $max_bytes,
    ?string $existing_path
): ?string {
    if (!isset($_FILES[$file_key]) || !is_array($_FILES[$file_key])) {
        return $existing_path;
    }

    $file = $_FILES[$file_key];
    $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($errorCode === UPLOAD_ERR_NO_FILE) {
        return $existing_path;
    }

    if ($errorCode !== UPLOAD_ERR_OK) {
        bjiks_edit_redirect($manuscript_id, 'upload_failed', bjiks_edit_upload_error_message($errorCode, $label));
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
        'application/x-tex' => 'tex',
        'text/x-tex' => 'tex',
    ];
    if (($extension === '' || ($allowed_extensions !== [] && !in_array($extension, $allowed_extensions, true)))
        && isset($mimeToExt[$mime])
        && ($allowed_extensions === [] || in_array($mimeToExt[$mime], $allowed_extensions, true))
    ) {
        $extension = $mimeToExt[$mime];
    }

    if ($allowed_extensions !== [] && !in_array($extension, $allowed_extensions, true)) {
        bjiks_edit_redirect(
            $manuscript_id,
            'invalid_file',
            "Invalid file type for {$label} (got ." . ($extension !== '' ? $extension : '?') . '). Allowed: .' . implode(', .', $allowed_extensions)
        );
    }
    if ($extension === '') {
        $extension = 'bin';
    }

    if ((int) $file['size'] > $max_bytes) {
        $maxMb = (int) round($max_bytes / (1024 * 1024));
        bjiks_edit_redirect($manuscript_id, 'file_too_large', "{$label} exceeds the maximum size of {$maxMb} MB.");
    }

    $projectRoot = dirname(__DIR__, 4);
    $upload_dir = $projectRoot . '/uploads/' . $upload_subdir . '/';
    if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true) && !is_dir($upload_dir)) {
        bjiks_edit_redirect($manuscript_id, 'upload_failed', "Could not create uploads/{$upload_subdir}/. Set folder permissions to 755 or 775.");
    }
    if (!is_writable($upload_dir)) {
        bjiks_edit_redirect($manuscript_id, 'upload_failed', "uploads/{$upload_subdir}/ is not writable. Set folder permissions to 755 or 775 on the VPS.");
    }

    $slug = strtolower(str_replace(' ', '_', $label));
    $safeId = preg_replace('/[^A-Za-z0-9\-]/', '', $manuscript_id) ?: 'manuscript';
    $filename = $safeId . '_' . $slug . '.' . $extension;
    $filepath = 'uploads/' . $upload_subdir . '/' . $filename;
    $absolute = $projectRoot . '/' . $filepath;

    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        bjiks_edit_redirect($manuscript_id, 'upload_failed', "Invalid temp upload for {$label}. Please try again.");
    }

    if (!move_uploaded_file($tmp, $absolute)) {
        bjiks_edit_redirect($manuscript_id, 'upload_failed', "Failed to save {$label} to disk. Check uploads/{$upload_subdir}/ permissions.");
    }

    return $filepath;
}

$doc_types = ['doc', 'docx', 'pdf', 'tex', 'rtf', 'pages'];
$title_file = bjiks_edit_upload_file(
    'titleFile',
    'titles',
    $manuscript_id,
    'Title File',
    $doc_types,
    10 * 1024 * 1024,
    $manuscript['title_file'] ?? null
);
$manuscript_file = bjiks_edit_upload_file(
    'msFile',
    'manuscripts',
    $manuscript_id,
    'Manuscript File',
    $doc_types,
    20 * 1024 * 1024,
    $manuscript['manuscript_file'] ?? null
);
$supplementary_file = bjiks_edit_upload_file(
    'suppFile',
    'supplementary',
    $manuscript_id,
    'Supplementary File',
    [],
    50 * 1024 * 1024,
    $manuscript['supplementary_file'] ?? null
);
$copyright_file = bjiks_edit_upload_file(
    'copyrightFile',
    'copyright',
    $manuscript_id,
    'Copyright File',
    ['pdf', 'doc', 'docx'],
    10 * 1024 * 1024,
    $manuscript['copyright_file'] ?? null
);
$revised_file = bjiks_edit_upload_file(
    'revisedFile',
    'revised',
    $manuscript_id,
    'Revised Article File',
    $doc_types,
    20 * 1024 * 1024,
    $manuscript['revised_article_file'] ?? null
);

if (trim((string) $manuscript_file) === '' && trim((string) $title_file) === '') {
    bjiks_edit_redirect($manuscript_id, 'missing_files', 'Please keep or upload at least a Title File or Manuscript File.');
}

$editor_comments = $editor_comments !== '' ? trim(strip_tags($editor_comments)) : null;
$title_file = $title_file !== null && $title_file !== '' ? $title_file : null;
$manuscript_file = $manuscript_file !== null && $manuscript_file !== '' ? $manuscript_file : null;
$supplementary_file = $supplementary_file !== null && $supplementary_file !== '' ? $supplementary_file : null;
$copyright_file = $copyright_file !== null && $copyright_file !== '' ? $copyright_file : null;
$revised_file = $revised_file !== null && $revised_file !== '' ? $revised_file : null;

$update_sql = "UPDATE manuscripts SET
    title = ?,
    abstract = ?,
    keywords = ?,
    editor_comments = ?,
    title_file = ?,
    manuscript_file = ?,
    supplementary_file = ?,
    copyright_file = ?,
    revised_article_file = ?
    WHERE manuscript_id = ? AND author_id = ?";

$stmt = $conn->prepare($update_sql);
if (!$stmt) {
    bjiks_edit_redirect($manuscript_id, 'update_failed', 'Database prepare failed: ' . $conn->error);
}

$stmt->bind_param(
    'ssssssssssi',
    $article_title,
    $abstract,
    $keywords,
    $editor_comments,
    $title_file,
    $manuscript_file,
    $supplementary_file,
    $copyright_file,
    $revised_file,
    $manuscript_id,
    $author_id
);

if ($stmt->execute()) {
    unset($_SESSION['edit_manuscript_error']);
    header('Location: ../../frontend/manuscript-detail/index.php?id=' . rawurlencode($manuscript_id) . '&success=updated');
    exit;
}

bjiks_edit_redirect($manuscript_id, 'update_failed', 'Could not update manuscript: ' . $stmt->error);
