<?php
ob_start();
require_once dirname(__DIR__, 4) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 4) . '/auth/database/db.php';

header('Content-Type: application/json');

if (!function_exists('sanitize_input')) {
    function sanitize_input($data) {
        return trim(strip_tags((string) $data));
    }
}

if (!function_exists('sanitize_rich_text')) {
    function sanitize_rich_text($html) {
        $html = trim((string) $html);
        if ($html === '') {
            return null;
        }

        // Quill empty editor payloads
        $plain = trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($plain === '') {
            return null;
        }

        $clean = trim(strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><a>'));
        $clean = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $clean) ?? $clean;

        return $clean !== '' ? $clean : null;
    }
}

function send_json_response($success, $message, $data = []) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

function bjiks_upload_error_message(int $errorCode, string $label, int $maxMb = 0): string
{
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $limit = ini_get('upload_max_filesize') ?: 'server limit';
            return "{$label} is too large for the server (PHP upload_max_filesize={$limit}"
                . ($maxMb > 0 ? ", form max {$maxMb} MB" : '')
                . '). Ask hosting to raise upload_max_filesize and post_max_size, or upload a smaller file.';
        case UPLOAD_ERR_PARTIAL:
            return "{$label} was only partially uploaded. Please try again.";
        case UPLOAD_ERR_NO_FILE:
            return "{$label} is required";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Server temp folder missing. Cannot upload {$label}.";
        case UPLOAD_ERR_CANT_WRITE:
            return "Server disk write failed for {$label}. Check uploads/ permissions.";
        case UPLOAD_ERR_EXTENSION:
            return "A PHP extension blocked {$label}. Contact the administrator.";
        default:
            return "Failed to upload {$label} (error code {$errorCode}).";
    }
}

function upload_submission_file($file_key, $upload_subdir, $manuscript_id, $label, array $allowed_extensions, $required = true, $max_mb = 20) {
    // Prefer server-verified temp from upload-temp.php
    $temps = $_SESSION['submission_temps'] ?? [];
    if (isset($temps[$file_key]) && is_array($temps[$file_key]) && !empty($temps[$file_key]['path'])) {
        $projectRoot = dirname(__DIR__, 4);
        $tempRel = ltrim(str_replace('\\', '/', (string) $temps[$file_key]['path']), '/');
        if (strpos($tempRel, 'uploads/tmp/') !== 0) {
            send_json_response(false, "Invalid temp path for $label.");
        }
        $tempAbs = $projectRoot . '/' . $tempRel;
        if (!is_file($tempAbs)) {
            if ($required) {
                send_json_response(false, "$label must be Accepted on the server first. Click Submit on that file again.");
            }
            return null;
        }

        $extension = strtolower((string) ($temps[$file_key]['ext'] ?? pathinfo($tempAbs, PATHINFO_EXTENSION)));
        $extension = preg_replace('/[^a-z0-9]/', '', $extension ?? '') ?? 'bin';
        if ($allowed_extensions !== [] && !in_array($extension, $allowed_extensions, true)) {
            send_json_response(false, "Invalid file type for $label");
        }

        $destDir = $projectRoot . '/uploads/' . $upload_subdir . '/';
        if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            send_json_response(false, "Could not create upload folder for $label.");
        }
        $slug = strtolower(str_replace(' ', '_', $label));
        $filename = $manuscript_id . '_' . $slug . '.' . $extension;
        $filepath = 'uploads/' . $upload_subdir . '/' . $filename;
        $destAbs = $projectRoot . '/' . $filepath;

        if (!@rename($tempAbs, $destAbs)) {
            if (!@copy($tempAbs, $destAbs)) {
                send_json_response(false, "Failed to finalize $label on server.");
            }
            @unlink($tempAbs);
        }
        unset($_SESSION['submission_temps'][$file_key]);
        return $filepath;
    }

    if (!isset($_FILES[$file_key]) || !is_array($_FILES[$file_key])) {
        if ($required) {
            send_json_response(false, "$label must be Accepted on the server first (click Submit under the file).");
        }
        return null;
    }

    $file = $_FILES[$file_key];
    $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($errorCode === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            send_json_response(false, "$label is required");
        }
        return null;
    }

    if ($errorCode !== UPLOAD_ERR_OK) {
        send_json_response(false, bjiks_upload_error_message($errorCode, $label, (int) $max_mb));
    }

    $max_bytes = (int) $max_mb * 1024 * 1024;
    if ($max_bytes > 0 && (int) $file['size'] > $max_bytes) {
        send_json_response(false, "$label exceeds the maximum size of {$max_mb} MB");
    }

    // Normalize "name .doc" / "file.DOC " → extension "doc"
    $originalName = trim(str_replace('\\', '/', (string) ($file['name'] ?? 'file')));
    $originalName = preg_replace('/\s+\./', '.', $originalName) ?? $originalName;
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $extension = preg_replace('/[^a-z0-9]/', '', $extension ?? '') ?? '';

    // MIME fallback — Windows/Mac sometimes send .doc with odd names
    $mime = strtolower(trim((string) ($file['type'] ?? '')));
    $mimeToExt = [
        'application/msword' => 'doc',
        'application/vnd.ms-word' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/rtf' => 'rtf',
        'text/rtf' => 'rtf',
        'application/x-iwork-pages-sffpages' => 'pages',
    ];
    if (($extension === '' || ($allowed_extensions !== [] && !in_array($extension, $allowed_extensions, true)))
        && isset($mimeToExt[$mime])
        && ($allowed_extensions === [] || in_array($mimeToExt[$mime], $allowed_extensions, true))
    ) {
        $extension = $mimeToExt[$mime];
    }

    if ($allowed_extensions !== [] && !in_array($extension, $allowed_extensions, true)) {
        send_json_response(false, "Invalid file type for $label (got ." . ($extension !== '' ? $extension : '?') . '). Allowed: .' . implode(', .', $allowed_extensions));
    }
    if ($extension === '') {
        $extension = 'bin';
    }

    $projectRoot = dirname(__DIR__, 4);
    $upload_dir = $projectRoot . '/uploads/' . $upload_subdir . '/';
    if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true) && !is_dir($upload_dir)) {
        send_json_response(false, "Could not create upload folder for $label. Check uploads/ permissions on the server.");
    }
    if (!is_writable($upload_dir)) {
        send_json_response(false, "Upload folder is not writable for $label (uploads/{$upload_subdir}/). Set folder permissions to 755 or 775.");
    }

    $slug = strtolower(str_replace(' ', '_', $label));
    $filename = $manuscript_id . '_' . $slug . '.' . $extension;
    $filepath = 'uploads/' . $upload_subdir . '/' . $filename;
    $absolute = $projectRoot . '/' . $filepath;

    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        send_json_response(false, "Invalid temp upload for $label. Please try again.");
    }

    if (!move_uploaded_file($tmp, $absolute)) {
        send_json_response(false, "Failed to save $label to disk. Check uploads/{$upload_subdir}/ permissions.");
    }

    return $filepath;
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'author') {
    send_json_response(false, 'You must be logged in as an author to submit a manuscript.');
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    send_json_response(false, 'Database connection failed. Please contact the administrator.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(false, 'Invalid request method.');
}

$required_fields = ['articleType', 'articleTitle', 'abstractText', 'keywords'];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        send_json_response(false, "Missing required field: $field");
    }
}

$compliance_fields = [
    'compliance_original', 'compliance_consent', 'compliance_format',
    'compliance_blind', 'compliance_copyright', 'compliance_interest'
];
foreach ($compliance_fields as $field) {
    if (!isset($_POST[$field]) || $_POST[$field] !== 'on') {
        send_json_response(false, 'All compliance checkboxes must be checked');
    }
}

$manuscript_id = 'BJIKS-' . date('Y') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);

$doc_types = ['doc', 'docx', 'pages', 'rtf', 'rtfd'];
$title_filepath = upload_submission_file('titleFile', 'titles', $manuscript_id, 'Title File', $doc_types, true, 10);
$ms_filepath = upload_submission_file('msFile', 'manuscripts', $manuscript_id, 'Manuscript File', $doc_types, true, 20);
$supp_filepath = upload_submission_file(
    'suppFile',
    'supplementary',
    $manuscript_id,
    'Supplementary File',
    [], // any file type
    false,
    50
);
$copyright_filepath = upload_submission_file(
    'copyrightFile',
    'copyright',
    $manuscript_id,
    'Copyright File',
    ['pdf', 'doc', 'docx'],
    false,
    10
);
$revised_filepath = upload_submission_file(
    'revisedFile',
    'revised',
    $manuscript_id,
    'Revised Article File',
    $doc_types,
    false,
    20
);

$author_id = (int) $_SESSION['user_id'];
$author_email = trim((string) ($_SESSION['email'] ?? ''));

if ($author_email === '') {
    $stmt = $conn->prepare('SELECT email FROM authors WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $author_id);
        $stmt->execute();
        $author = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($author) {
            $author_email = trim((string) $author['email']);
            $_SESSION['email'] = $author_email;
        }
    }
}

if ($author_email === '') {
    send_json_response(false, 'Author account could not be verified. Please log in again.');
}

$verify = $conn->prepare('SELECT id FROM authors WHERE id = ? AND LOWER(TRIM(email)) = LOWER(TRIM(?)) LIMIT 1');
if (!$verify) {
    send_json_response(false, 'Database error verifying author account.');
}
$verify->bind_param('is', $author_id, $author_email);
$verify->execute();
if (!$verify->get_result()->fetch_assoc()) {
    $verify->close();
    send_json_response(false, 'Author account could not be verified. Please log in again.');
}
$verify->close();

$article_type = sanitize_input($_POST['articleType']);
$previous_manuscript_id = ($article_type === 'resubmit' && !empty($_POST['prevManuscriptId']))
    ? sanitize_input($_POST['prevManuscriptId'])
    : null;
$title = sanitize_input($_POST['articleTitle']);
$abstract = sanitize_input($_POST['abstractText']);
$keywords = sanitize_input($_POST['keywords']);
$editor_comments = !empty($_POST['editorComments']) ? sanitize_rich_text($_POST['editorComments']) : null;

$sql = "INSERT INTO manuscripts (
    manuscript_id, author_id, article_type, previous_manuscript_id,
    title, abstract, keywords, editor_comments,
    title_file, manuscript_file, supplementary_file, copyright_file, revised_article_file,
    compliance_original, compliance_consent, compliance_format,
    compliance_blind, compliance_copyright, compliance_interest,
    status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 1, 1, 1, 1, 1, 'submitted')";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    send_json_response(false, 'Database error preparing statement: ' . $conn->error);
}

$stmt->bind_param(
    'sisssssssssss',
    $manuscript_id,
    $author_id,
    $article_type,
    $previous_manuscript_id,
    $title,
    $abstract,
    $keywords,
    $editor_comments,
    $title_filepath,
    $ms_filepath,
    $supp_filepath,
    $copyright_filepath,
    $revised_filepath
);

if ($stmt->execute()) {
    // Clear any leftover temps for this author session
    if (!empty($_SESSION['submission_temps']) && is_array($_SESSION['submission_temps'])) {
        $root = dirname(__DIR__, 4);
        foreach ($_SESSION['submission_temps'] as $tmpMeta) {
            if (!is_array($tmpMeta) || empty($tmpMeta['path'])) {
                continue;
            }
            $p = $root . '/' . ltrim(str_replace('\\', '/', (string) $tmpMeta['path']), '/');
            if (is_file($p) && strpos(str_replace('\\', '/', $p), '/uploads/tmp/') !== false) {
                @unlink($p);
            }
        }
        unset($_SESSION['submission_temps']);
    }
    send_json_response(true, 'Manuscript submitted successfully', ['manuscript_id' => $manuscript_id]);
}

send_json_response(false, 'Database error executing statement: ' . $stmt->error);
