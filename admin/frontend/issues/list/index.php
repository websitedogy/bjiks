<?php
/**
 * BJIKS Admin Issues Management
 * Complete blog management system with CRUD operations
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

require_once __DIR__ . '/../../../includes/db.php';
require_once dirname(__DIR__, 4) . '/public/includes/issue-helpers.php';

bjiks_ensure_issue_status_schema($conn);

$action   = $_POST['action'] ?? $_GET['action'] ?? '';
$issue_id = $_GET['id'] ?? $_POST['issue_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add':   handleAddIssue();          break;
        case 'edit':  handleEditIssue();          break;
        case 'new_builder_draft': handleNewBuilderDraft(); break;
        case 'publish_now': handlePublishNow($issue_id); break;
        case 'delete':handleDeleteIssue($issue_id); break;
    }
}

if ($action === 'toggle_status' && $issue_id) handleToggleStatus($issue_id);
if ($action === 'delete'        && $issue_id) handleDeleteIssue($issue_id);

function bjiks_issue_pdf_href(?string $pdf_file): string {
    $file = trim((string) $pdf_file);
    if ($file === '') {
        return '';
    }

    $file = str_replace('\\', '/', $file);
    $file = preg_replace('#^(\.\./)+#', '', $file) ?? $file;
    $file = ltrim($file, '/');
    if (strpos($file, 'uploads/pdfs/') !== 0) {
        $file = 'uploads/pdfs/' . ltrim($file, '/');
    }

    $project_root = dirname(__DIR__, 4);
    $absolute = $project_root . '/' . $file;
    if (!is_file($absolute)) {
        return '';
    }

    if (!function_exists('bjiks_web_base_path')) {
        $helpers = $project_root . '/public/includes/url-helpers.php';
        if (is_file($helpers)) {
            require_once $helpers;
        }
    }
    $base = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
    $segments = array_map('rawurlencode', explode('/', $file));
    return ($base === '' ? '' : $base) . '/' . implode('/', $segments);
}

function bjiks_issue_pdf_upload_dir(): string {
    $dir = dirname(__DIR__, 4) . '/uploads/pdfs/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return $dir;
}

function bjiks_issue_publication_values(mysqli $conn, string $requested_status, string $scheduled_utc_input, ?string $existing_published_at = null, ?string $existing_status = null): array {
    if (!in_array($requested_status, ['draft', 'published', 'scheduled', 'archived'], true)) {
        throw new InvalidArgumentException('Choose a valid issue status.');
    }

    if ($requested_status === 'scheduled') {
        $scheduled_at = DateTime::createFromFormat('!Y-m-d\TH:i:s', $scheduled_utc_input, new DateTimeZone('UTC'));
        $date_errors = DateTime::getLastErrors();
        if (
            !$scheduled_at
            || ($date_errors !== false && ($date_errors['warning_count'] > 0 || $date_errors['error_count'] > 0))
            || $scheduled_at->format('Y-m-d\TH:i:s') !== $scheduled_utc_input
        ) {
            throw new InvalidArgumentException('Enter a valid scheduled publication date and time.');
        }

        $scheduled_utc = $scheduled_at->format('Y-m-d H:i:s');
        $stmt = $conn->prepare("
            SELECT DATE_FORMAT(CONVERT_TZ(?, '+00:00', @@session.time_zone), '%Y-%m-%d %H:%i:%s') AS scheduled_at,
                   ? > UTC_TIMESTAMP() AS is_future
        ");
        if (!$stmt) {
            throw new RuntimeException('Could not validate the scheduled publication time.');
        }
        $stmt->bind_param('ss', $scheduled_utc, $scheduled_utc);
        $stmt->execute();
        $schedule_check = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $published_at = (string) ($schedule_check['scheduled_at'] ?? '');
        if ($published_at === '') {
            throw new RuntimeException('Could not convert the scheduled publication time to the database time zone.');
        }
        if ((int) ($schedule_check['is_future'] ?? 0) !== 1) {
            throw new InvalidArgumentException('Scheduled publication time must be in the future.');
        }

        return ['status' => 'scheduled', 'published_at' => $published_at, 'scheduled' => true];
    }

    $now_result = $conn->query("SELECT DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s') AS db_now");
    if (!$now_result) {
        throw new RuntimeException('Could not read the database clock.');
    }
    $db_now = (string) ($now_result->fetch_assoc()['db_now'] ?? '');
    if ($db_now === '') {
        throw new RuntimeException('Could not read the database clock.');
    }

    if ($requested_status === 'published') {
        if ($existing_status === 'published' && $existing_published_at !== null && $existing_published_at <= $db_now) {
            return ['status' => 'published', 'published_at' => $existing_published_at, 'scheduled' => false];
        }
        return ['status' => 'published', 'published_at' => $db_now, 'scheduled' => false];
    }

    if ($requested_status === 'draft') {
        return ['status' => 'draft', 'published_at' => null, 'scheduled' => false];
    }

    $archive_date = $existing_published_at;
    if (
        $archive_date === null
        || (in_array($existing_status, ['published', 'scheduled'], true) && $archive_date > $db_now)
    ) {
        $archive_date = $db_now;
    }

    return ['status' => 'archived', 'published_at' => $archive_date, 'scheduled' => false];
}

function handleNewBuilderDraft() {
    global $conn;
    try {
        $title = 'Untitled Draft';
        $slug = createSlug($title);
        $excerpt = '';
        $meta_title = $title;
        $meta_description = '';
        $meta_keywords = '';
        $focus_keyword = '';
        $secondary_keywords = '';
        $h1_heading = $title;
        $canonical_url = '';
        $og_image = '';
        $robots_index = 'noindex';
        $status = 'draft';
        $author_name = 'Editorial Office';
        $volume = 1;
        $issue_number = 1;
        $published_at = null;
        $pdf_file = null;
        $year = 2025 + $volume;
        $issueEndDates = [
            1 => '03-31',
            2 => '06-30',
            3 => '09-30',
            4 => '12-31',
        ];
        $data = $year . '-' . ($issueEndDates[$issue_number] ?? '12-31');
        $doi_suffix = '';

        $stmt = $conn->prepare("
            INSERT INTO issues (
                title, slug, excerpt, meta_title, meta_description, meta_keywords,
                focus_keyword, secondary_keywords, h1_heading, canonical_url, og_image,
                robots_index, status, author_name, volume, issue, published_at, pdf_file,
                data, doi_suffix
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$stmt) {
            throw new RuntimeException($conn->error ?: 'Could not prepare draft creation.');
        }
        $stmt->bind_param(
            'ssssssssssssssiissss',
            $title,
            $slug,
            $excerpt,
            $meta_title,
            $meta_description,
            $meta_keywords,
            $focus_keyword,
            $secondary_keywords,
            $h1_heading,
            $canonical_url,
            $og_image,
            $robots_index,
            $status,
            $author_name,
            $volume,
            $issue_number,
            $published_at,
            $pdf_file,
            $data,
            $doi_suffix
        );
        if (!$stmt->execute()) {
            throw new RuntimeException($stmt->error ?: 'Could not create the draft.');
        }
        $new_issue_id = $stmt->insert_id;
        $stmt->close();

        header('Location: ../builder/?issue_id=' . (int) $new_issue_id);
        exit;
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error creating builder draft: ' . $e->getMessage();
        header('Location: ./');
        exit;
    }
}

/* ── CRUD functions ── */
function handleAddIssue() {
    global $conn;
    try {
        $title       = sanitize_input($_POST['title']);
        $slug        = createSlug($title);
        $excerpt     = sanitize_input($_POST['excerpt']);
        $meta_title  = $title;
        $meta_desc   = $excerpt;
        $meta_kw     = '';
        $focus_kw    = '';
        $secondary   = '';
        $h1_heading  = $title;
        $canonical   = '';
        $robots      = 'index';
        $og_image    = '';
        $requested_status = sanitize_input($_POST['status'] ?? 'draft');
        $publication = bjiks_issue_publication_values($conn, $requested_status, trim((string) ($_POST['scheduled_at_utc'] ?? '')));
        $status      = $publication['status'];
        $author      = sanitize_input($_POST['author_name']);
        $volume      = (int) ($_POST['volume'] ?? 1);
        $issue       = (int) ($_POST['issue'] ?? 1);
        $data        = sanitize_input($_POST['data']);
        if ($data === '') {
            $issueEndDates = [1 => '03-31', 2 => '06-30', 3 => '09-30', 4 => '12-31'];
            $data = (2025 + $volume) . '-' . ($issueEndDates[$issue] ?? '12-31');
        }
        $doi_suffix  = bjiks_normalize_doi_suffix($_POST['doi_suffix'] ?? '');
        $pub         = $publication['published_at'];
        if ($author === '') {
            $author = 'Editorial Office';
        }
        
        // Handle PDF upload
        $pdf_file = null;
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['pdf_file'];
            $allowed_types = ['application/pdf'];
            $max_size = 10 * 1024 * 1024; // 10MB
            
            if (!in_array($file['type'], $allowed_types, true) && strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
                $_SESSION['error'] = "Only PDF files are allowed.";
                header('Location: ./?action=new'); exit;
            }
            
            if ($file['size'] > $max_size) {
                $_SESSION['error'] = "PDF file size must be less than 10MB.";
                header('Location: ./?action=new'); exit;
            }
            
            // Create uploads directory if it doesn't exist
            $upload_dir = bjiks_issue_pdf_upload_dir();
            
            // Generate unique filename
            $filename = 'issue_' . uniqid() . '.pdf';
            $upload_path = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $pdf_file = $filename;
            } else {
                $_SESSION['error'] = "Failed to upload PDF file.";
                header('Location: ./?action=new'); exit;
            }
        }

        $stmt = $conn->prepare("
    INSERT INTO issues (title,slug,excerpt,meta_title,meta_description,meta_keywords,focus_keyword,secondary_keywords,h1_heading,canonical_url,og_image,robots_index,status,author_name,volume,issue,published_at,pdf_file,data,doi_suffix)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");
        if (!$stmt) {
            throw new Exception($conn->error ?: 'Could not prepare insert.');
        }
$stmt->execute([$title,$slug,$excerpt,$meta_title,$meta_desc,$meta_kw,$focus_kw,$secondary,$h1_heading,$canonical,$og_image,$robots,$status,$author,$volume,$issue,$pub,$pdf_file,$data,$doi_suffix]);
        if ($stmt->errno) {
            throw new Exception($stmt->error);
        }
        if ($status === 'published' && !$publication['scheduled']) {
            bjiks_sync_archived_issues($conn);
        }
        $_SESSION['success'] = "Issue created successfully!";
        header('Location: ./'); exit;
    } catch (Exception $e) {
        $_SESSION['error'] = "Error creating issue: " . $e->getMessage();
        header('Location: ./?action=new'); exit;
    }
}

function handleEditIssue() {
    global $conn;
    try {
        $issue_id    = $_POST['issue_id'];
        $title       = sanitize_input($_POST['title']);
        $slug        = createSlug($title, $issue_id);
        $excerpt     = sanitize_input($_POST['excerpt']);
        $meta_title  = $title;
        $meta_desc   = $excerpt;
        $meta_kw     = '';
        $focus_kw    = '';
        $secondary   = '';
        $h1_heading  = $title;
        $canonical   = '';
        $robots      = 'index';
        $og_image    = '';
        $requested_status = sanitize_input($_POST['status'] ?? 'draft');
        $author      = sanitize_input($_POST['author_name']);
        $data        = sanitize_input($_POST['data']);
        $volume      = (int) ($_POST['volume'] ?? 1);
        $issue       = (int) ($_POST['issue'] ?? 1);
        if ($data === '') {
            $issueEndDates = [1 => '03-31', 2 => '06-30', 3 => '09-30', 4 => '12-31'];
            $data = (2025 + $volume) . '-' . ($issueEndDates[$issue] ?? '12-31');
        }
        $doi_suffix  = bjiks_normalize_doi_suffix($_POST['doi_suffix'] ?? '');
        if ($author === '') {
            $author = 'Editorial Office';
        }
        
        // Preserve existing PDF unless a new file is uploaded
        $pdf_file = null;
        $existing_stmt = $conn->prepare("SELECT pdf_file, status, published_at FROM issues WHERE id=?");
        $existing_stmt->execute([(int) $issue_id]);
        $existing_row = $existing_stmt->get_result()->fetch_assoc();
        $pdf_file = $existing_row['pdf_file'] ?? null;
        $publication = bjiks_issue_publication_values(
            $conn,
            $requested_status,
            trim((string) ($_POST['scheduled_at_utc'] ?? '')),
            $existing_row['published_at'] ?? null,
            $existing_row['status'] ?? null
        );
        $status = $publication['status'];
        $pub = $publication['published_at'];

        // Handle PDF upload
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['pdf_file'];
            $allowed_types = ['application/pdf'];
            $max_size = 10 * 1024 * 1024; // 10MB
            
            if (!in_array($file['type'], $allowed_types, true) && strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
                $_SESSION['error'] = "Only PDF files are allowed.";
                header('Location: ./?action=edit&id=' . $issue_id); exit;
            }
            
            if ($file['size'] > $max_size) {
                $_SESSION['error'] = "PDF file size must be less than 10MB.";
                header('Location: ./?action=edit&id=' . $issue_id); exit;
            }
            
            // Create uploads directory if it doesn't exist
            $upload_dir = bjiks_issue_pdf_upload_dir();
            
            // Generate unique filename
            $filename = 'issue_' . uniqid() . '.pdf';
            $upload_path = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $pdf_file = $filename;
            } else {
                $_SESSION['error'] = "Failed to upload PDF file.";
                header('Location: ./?action=edit&id=' . $issue_id); exit;
            }
        }

        $stmt = $conn->prepare("
            UPDATE issues SET
                title=?,slug=?,excerpt=?,meta_title=?,meta_description=?,meta_keywords=?,
                focus_keyword=?,secondary_keywords=?,h1_heading=?,canonical_url=?,og_image=?,robots_index=?,
                status=?,author_name=?,volume=?,issue=?,pdf_file=?,data=?,doi_suffix=?,
                published_at=?
            WHERE id=?
        ");
        if (!$stmt) {
            throw new Exception($conn->error ?: 'Could not prepare update.');
        }
        $stmt->execute([$title,$slug,$excerpt,$meta_title,$meta_desc,$meta_kw,$focus_kw,$secondary,$h1_heading,$canonical,$og_image,$robots,$status,$author,$volume,$issue,$pdf_file,$data,$doi_suffix,$pub,(int) $issue_id]);
        if ($stmt->errno) {
            throw new Exception($stmt->error);
        }
        if ($status === 'published' && !$publication['scheduled']) {
            bjiks_sync_archived_issues($conn);
        }
        $_SESSION['success'] = "Issue updated successfully!";
        header('Location: ./'); exit;
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating issue: " . $e->getMessage();
        header('Location: ./?action=edit&id=' . $issue_id); exit;
    }
}

function handleDeleteIssue($issue_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT title FROM issues WHERE id=?");
        $stmt->execute([$issue_id]);
        $issue = $stmt->get_result()->fetch_assoc();
        if ($issue) {
            $stmt = $conn->prepare("DELETE FROM issues WHERE id=?");
            $stmt->execute([$issue_id]);
            $_SESSION['success'] = "Issue deleted successfully!";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Error deleting issue: " . $e->getMessage();
    }
    header('Location: ./'); exit;
}

function handleToggleStatus($issue_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT status, volume, issue FROM issues WHERE id=?");
        $stmt->execute([$issue_id]);
        $issue = $stmt->get_result()->fetch_assoc();
        if ($issue) {
            $new_status  = in_array($issue['status'], ['published', 'scheduled'], true) ? 'draft' : 'published';
            $stmt = $conn->prepare("UPDATE issues SET status=?,published_at=IF(?='published', NOW(), NULL) WHERE id=?");
            $stmt->execute([$new_status, $new_status, $issue_id]);
            if ($new_status === 'published') {
                bjiks_sync_archived_issues($conn);
            }
            $_SESSION['success'] = "Issue status updated to $new_status!";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating status: " . $e->getMessage();
    }
    header('Location: ./'); exit;
}

function handlePublishNow($issue_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("
            SELECT status, published_at,
                   (status = 'scheduled' OR (status = 'published' AND published_at > NOW())) AS is_scheduled
            FROM issues
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([(int) $issue_id]);
        $issue = $stmt->get_result()->fetch_assoc();

        if (!$issue || !(int) $issue['is_scheduled']) {
            throw new InvalidArgumentException('Only a scheduled issue can be published early.');
        }

        $publication = bjiks_issue_publication_values(
            $conn,
            'published',
            '',
            $issue['published_at'] ?? null,
            (string) $issue['status']
        );
        $update = $conn->prepare('UPDATE issues SET status = ?, published_at = ? WHERE id = ?');
        $update->execute([$publication['status'], $publication['published_at'], (int) $issue_id]);
        bjiks_sync_archived_issues($conn);
        $_SESSION['success'] = 'Scheduled issue published successfully!';
    } catch (Exception $e) {
        $_SESSION['error'] = 'Could not publish scheduled issue: ' . $e->getMessage();
    }

    header('Location: ./');
    exit;
}

function createSlug($title, $exclude_id = null) {
    global $conn;
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string) $title)), '-');
    if ($slug === '') {
        $slug = 'issue';
    }
    $original = $slug;
    $counter = 1;
    while (true) {
        if ($exclude_id) {
            $stmt = $conn->prepare('SELECT id FROM issues WHERE slug = ? AND id != ? LIMIT 1');
            $ex = (int) $exclude_id;
            $stmt->bind_param('si', $slug, $ex);
        } else {
            $stmt = $conn->prepare('SELECT id FROM issues WHERE slug = ? LIMIT 1');
            $stmt->bind_param('s', $slug);
        }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row) {
            break;
        }
        $slug = $original . '-' . $counter++;
    }
    return $slug;
}

/* ── Load edit data ── */
$current_issue = null;
if ($action === 'edit' && $issue_id) {
    try {
        $stmt = $conn->prepare("
            SELECT *, (status = 'scheduled' OR (status = 'published' AND published_at > NOW())) AS is_scheduled,
                   UNIX_TIMESTAMP(published_at) AS scheduled_timestamp
            FROM issues WHERE id=?
        ");
        $stmt->execute([$issue_id]);
        $current_issue = $stmt->get_result()->fetch_assoc();
    } catch (Exception $e) {
        $_SESSION['error'] = "Error loading issue data";
    }
}

/* ── Pagination ── */
$records_per_page = 5;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

$total_records = 0;
try {
    $cs = $conn->prepare("SELECT COUNT(*) as total FROM issues");
    $cs->execute();
    $total_records = $cs->get_result()->fetch_assoc()['total'];
} catch (Exception $e) { $_SESSION['error'] = $e->getMessage(); }

$total_pages = ceil($total_records / $records_per_page);

$issues = [];
try {
    $stmt = $conn->prepare("
        SELECT id,title,slug,excerpt,status,view_count,created_at,updated_at,published_at,
               (status = 'scheduled' OR (status = 'published' AND published_at > NOW())) AS is_scheduled,
               author_name,volume,issue,pdf_file,data
        FROM issues ORDER BY created_at DESC LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("ii", $records_per_page, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $issues[] = $row;
} catch (Exception $e) { $_SESSION['error'] = $e->getMessage(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Issues Management - BJIKS Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<script src="https://cdn.tiny.cloud/1/cdo3zd0et7da3bv6mtki8iojktqnnqnmf004yhnx9ucxry98/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>


<link rel="stylesheet" href="./assets/css/issues-list.css">
</head>
<body>

<?php include __DIR__ . '/../../../includes/navbar.php'; ?>

<div class="admin-container">
    <?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

    <main class="main-content">

        <!-- Header -->
        <div class="content-header">
            <div class="header-left">
                <h1 class="content-title">
                    <i class="material-icons">library_books</i>
                    Issues Management
                </h1>
                <p class="content-subtitle">Create, publish, and maintain journal issues in one official dashboard.</p>
                <span class="meta-chip">Admin Module</span>
            </div>
            <?php if ($action !== 'new' && $action !== 'edit'): ?>
                <a href="?action=new" class="btn btn-primary header-cta">
                    <i class="fas fa-plus"></i> Create New Issue
                </a>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="new_builder_draft">
                    <button type="submit" class="btn btn-gold header-cta">
                        <i class="fas fa-file-alt"></i> New Builder Draft
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Alerts -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- ── Form ── -->
        <?php if ($action === 'new' || $action === 'edit'): ?>
        <div class="issue-form-container">
            <h2 class="form-title">
                <?php echo $action === 'edit' ? 'Edit Issue' : 'Create New Issue'; ?>
            </h2>
            <form method="POST" enctype="multipart/form-data" id="issueForm">
                <input type="hidden" name="action"   value="<?php echo $action === 'new' ? 'add' : $action; ?>">
                <input type="hidden" name="issue_id" value="<?php echo $current_issue['id'] ?? ''; ?>">

                <div class="form-group">
                    <label class="form-label">Issue Title *</label>
                    <input type="text" name="title" class="form-control" required
                           value="<?php echo htmlspecialchars($current_issue['title'] ?? ''); ?>"
                           placeholder="Enter issue title">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Volume *</label>
                        <input type="number" name="volume" class="form-control" required min="1"
                               value="<?php echo $current_issue['volume'] ?? '1'; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Issue *</label>
                        <input type="number" name="issue" class="form-control" required min="1"
                               value="<?php echo $current_issue['issue'] ?? '1'; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Author Name</label>
                        <input type="text" name="author_name" class="form-control"
                               value="<?php echo htmlspecialchars($current_issue['author_name'] ?? ''); ?>"
                               placeholder="Author name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">DOI Link</label>
                        <div class="doi-input-wrap">
                            <span class="doi-prefix"><?php echo htmlspecialchars(BJIKS_DOI_PREFIX); ?>/</span>
                            <input type="text" name="doi_suffix" class="form-control"
                                   value="<?php echo htmlspecialchars($current_issue['doi_suffix'] ?? ''); ?>"
                                   placeholder="e.g. bjiks.2026.0101"
                                   autocomplete="off">
                        </div>
                        <small class="doi-hint">
                            Fixed prefix; enter only the suffix. Full link:
                            <code><?php echo htmlspecialchars(BJIKS_DOI_PREFIX); ?>/<em>suffix</em></code>
                        </small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" id="issueStatus" class="form-control">
                            <option value="draft" <?php echo ($current_issue && !$current_issue['is_scheduled'] && $current_issue['status'] === 'draft') || !$current_issue ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $current_issue && !$current_issue['is_scheduled'] && $current_issue['status'] === 'published' ? 'selected' : ''; ?>>Publish Now</option>
                            <option value="scheduled" <?php echo $current_issue && $current_issue['is_scheduled'] ? 'selected' : ''; ?>>Schedule</option>
                            <option value="archived" <?php echo $current_issue && $current_issue['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                        </select>
                    </div>
                    <div class="form-group" id="scheduledAtGroup">
                        <label class="form-label" for="scheduledAt">Publish Date &amp; Time</label>
                        <input type="datetime-local" id="scheduledAt" class="form-control"
                               data-scheduled-timestamp="<?php echo htmlspecialchars((string) ($current_issue['scheduled_timestamp'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="scheduled_at_utc" id="scheduledAtUtc">
                        <small style="color: var(--text-mid);">Uses your browser's local time.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Excerpt</label>
                        <input type="text" name="excerpt" class="form-control"
                               value="<?php echo htmlspecialchars($current_issue['excerpt'] ?? ''); ?>"
                               placeholder="Brief description (optional)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date" name="data" class="form-control"
                               value="<?php echo htmlspecialchars($current_issue['data'] ?? ''); ?>"
                               placeholder="Select date">
                    </div>
                    <div class="form-group">
                        <label class="form-label">PDF Upload</label>
                        <input type="file" name="pdf_file" class="form-control" accept="application/pdf">
                        <small style="color: var(--text-mid);">Upload PDF file (optional)</small>
                        <?php if (!empty($current_issue['pdf_file'])): ?>
                            <?php $current_pdf_href = bjiks_issue_pdf_href($current_issue['pdf_file']); ?>
                            <div class="current-pdf-wrap">
                                <div class="current-pdf-head">
                                    <small class="current-pdf-name">
                                        Current file: <?php echo htmlspecialchars($current_issue['pdf_file']); ?>
                                    </small>
                                    <?php if ($current_pdf_href !== ''): ?>
                                    <div class="current-pdf-actions">
                                        <a class="pdf-mini-btn" target="_blank" rel="noopener"
                                           href="<?php echo htmlspecialchars($current_pdf_href); ?>">
                                            <i class="fas fa-up-right-from-square"></i> Open
                                        </a>
                                        <a class="pdf-mini-btn" download
                                           href="<?php echo htmlspecialchars($current_pdf_href); ?>">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php if ($current_pdf_href !== ''): ?>
                                <iframe class="current-pdf-preview"
                                    src="<?php echo htmlspecialchars($current_pdf_href); ?>#toolbar=0&navpanes=0">
                                </iframe>
                                <?php else: ?>
                                <div class="pdf-missing-note">
                                    Stored PDF file not found on server. Please upload the PDF again to fix this issue.
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <?php echo $action === 'edit' ? 'Update Issue' : 'Create Issue'; ?>
                    </button>
                    <a href="./" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- ── Issue List ── -->
        <?php if ($action !== 'new' && $action !== 'edit'): ?>
        <div class="issue-list-container">

            <div class="issue-list-header">
                <h2 class="issue-list-title">All Issues</h2>
                <span class="issue-count-badge">
                    <?php echo $total_records; ?> issues
                </span>
            </div>

            <?php if (empty($issues)): ?>
                <div style="padding:40px;text-align:center;color:var(--text-mid);">
                    <i class="fas fa-newspaper" style="font-size:48px;margin-bottom:15px;opacity:.5;display:block;"></i>
                    <p>No issues found. <a href="?action=new" style="color:var(--navy);font-weight:600;">Create your first issue</a></p>
                </div>
            <?php else: ?>

                <!-- KEY FIX: scroll wrapper contains ONLY the table -->
                <div class="table-scroll-wrapper">
                    <table class="issue-table">
                        <thead>
                            <tr>
                                <th class="col-vol">Volume</th>
                                <th class="col-issue">Issue</th>
                                <th class="col-title">Title</th>
                                <th class="col-author">Author</th>
                                <th class="col-status">Status</th>
                                <th class="col-views">Views</th>
                                <th class="col-date">Created</th>
                                <th class="col-pdf">PDF</th>
                                <th class="col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($issues as $issue): ?>
                            <tr>
                                <td class="col-vol">
                                    <div class="volume-issue">Vol <?php echo htmlspecialchars($issue['volume'] ?? 'N/A'); ?></div>
                                </td>
                                <td class="col-issue">
                                    <div class="volume-issue">No. <?php echo htmlspecialchars($issue['issue'] ?? 'N/A'); ?></div>
                                </td>
                                <td class="col-title">
                                    <div class="issue-title"><?php echo htmlspecialchars($issue['title']); ?></div>
                                </td>
                                <td class="col-author"><?php echo htmlspecialchars($issue['author_name'] ?? '—'); ?></td>
                                <td class="col-status">
                                    <?php $display_status = $issue['is_scheduled'] ? 'scheduled' : $issue['status']; ?>
                                    <span class="status-badge status-<?php echo htmlspecialchars($display_status, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo ucfirst($display_status); ?>
                                    </span>
                                </td>
                                <td class="col-views" style="text-align:center;">
                                    <?php echo number_format($issue['view_count'] ?? 0); ?>
                                </td>
                                <td class="col-date">
                                    <span class="issue-meta"><?php echo date('M j, Y', strtotime($issue['created_at'])); ?></span>
                                </td>
                                <td class="col-pdf">
                                    <?php if (!empty($issue['pdf_file'])): ?>
                                        <?php $table_pdf_href = bjiks_issue_pdf_href($issue['pdf_file']); ?>
                                        <?php if ($table_pdf_href !== ''): ?>
                                        <a href="<?php echo htmlspecialchars($table_pdf_href); ?>"
                                           target="_blank" class="btn btn-sm btn-info" title="Download PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        <?php else: ?>
                                        <span style="color:#b3261e;font-size:12px;">Missing file</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-light);">No PDF</span>
                                    <?php endif; ?>
                                </td>
                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <?php if (!empty($issue['is_scheduled'])): ?>
                                        <form method="post" style="display:inline;margin:0;" onsubmit="return confirm('Publish this scheduled issue now?');">
                                            <input type="hidden" name="action" value="publish_now">
                                            <input type="hidden" name="issue_id" value="<?php echo (int) $issue['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success" title="Publish this scheduled issue now">
                                                <i class="fas fa-paper-plane"></i> Publish Now
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <!-- Edit -->
                                        <a href="?action=edit&id=<?php echo $issue['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- Page Editor -->
                                        <a href="../editor/?issue_id=<?php echo $issue['id']; ?>" class="btn btn-sm btn-info" title="Page Editor">
                                            <i class="fas fa-code"></i> Page
                                        </a>
                                        <!-- Manual Page Builder -->
                                        <a href="../builder/?issue_id=<?php echo $issue['id']; ?>" class="btn btn-sm btn-gold" title="Manual Page Builder (No Code)">
                                            <i class="fas fa-sliders-h"></i> Manual
                                        </a>
                                        <!-- Toggle Status -->
                                        <a href="?action=toggle_status&id=<?php echo $issue['id']; ?>"
                                           class="btn btn-sm <?php echo $issue['status'] === 'published' ? 'btn-warning' : 'btn-success'; ?>"
                                           title="<?php echo $issue['status'] === 'published' ? ($issue['is_scheduled'] ? 'Cancel Schedule' : 'Unpublish') : 'Publish'; ?>"
                                           onclick="return confirm('<?php echo $issue['status'] === 'published' ? ($issue['is_scheduled'] ? 'Cancel this schedule' : 'Unpublish') : 'Publish'; ?> this issue?')">
                                            <i class="fas fa-<?php echo $issue['status'] === 'published' ? 'eye-slash' : 'eye'; ?>"></i>
                                        </a>
                                        <!-- Delete -->
                                        <a href="?action=delete&id=<?php echo $issue['id']; ?>"
                                           class="btn btn-sm btn-danger"
                                           title="Delete"
                                           onclick="return confirm('Delete this issue? This cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div><!-- /table-scroll-wrapper -->

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination-wrapper">
                    <div class="pagination">
                        <?php
                        $base = strtok($_SERVER['REQUEST_URI'], '?');
                        $qp   = $_GET; unset($qp['page']);
                        $base = $base . (count($qp) ? '?' . http_build_query($qp) . '&' : '?');
                        ?>
                        <?php if ($page > 1): ?>
                            <a href="<?php echo $base; ?>page=<?php echo $page-1; ?>" class="page-link">
                                <i class="fas fa-chevron-left"></i> Prev
                            </a>
                        <?php endif; ?>
                        <?php for ($i = max(1,$page-2); $i <= min($total_pages,$page+2); $i++): ?>
                            <a href="<?php echo $base; ?>page=<?php echo $i; ?>"
                               class="page-link <?php echo $i===$page ? 'active':''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        <?php if ($page < $total_pages): ?>
                            <a href="<?php echo $base; ?>page=<?php echo $page+1; ?>" class="page-link">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="pagination-info">
                        Showing <?php echo $offset+1; ?>–<?php echo min($offset+$records_per_page,$total_records); ?>
                        of <?php echo $total_records; ?> issues
                    </div>
                </div>
                <?php endif; ?>

            <?php endif; ?>
        </div><!-- /issue-list-container -->
        <?php endif; ?>

    </main>
</div><!-- /admin-container -->



<script src="./assets/js/issues-list.js"></script>
<script>
    (function () {
        var status = document.getElementById('issueStatus');
        var scheduleGroup = document.getElementById('scheduledAtGroup');
        var scheduledAt = document.getElementById('scheduledAt');
        var scheduledAtUtc = document.getElementById('scheduledAtUtc');
        var form = document.getElementById('issueForm');
        if (!status || !scheduleGroup || !scheduledAt || !scheduledAtUtc || !form) return;

        function formatLocalDateTime(date) {
            var pad = function (value) { return String(value).padStart(2, '0'); };
            return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate())
                + 'T' + pad(date.getHours()) + ':' + pad(date.getMinutes());
        }

        var timestamp = Number(scheduledAt.getAttribute('data-scheduled-timestamp'));
        if (timestamp > 0) {
            scheduledAt.value = formatLocalDateTime(new Date(timestamp * 1000));
        }

        function updateScheduleField() {
            var scheduling = status.value === 'scheduled';
            scheduleGroup.style.display = scheduling ? '' : 'none';
            scheduledAt.required = scheduling;
        }

        status.addEventListener('change', updateScheduleField);
        form.addEventListener('submit', function (event) {
            scheduledAtUtc.value = '';
            if (status.value !== 'scheduled') return;

            var localDate = new Date(scheduledAt.value);
            if (!scheduledAt.value || Number.isNaN(localDate.getTime())) {
                event.preventDefault();
                scheduledAt.reportValidity();
                return;
            }
            scheduledAtUtc.value = localDate.toISOString().slice(0, 19);
        });
        updateScheduleField();
    })();
</script>
</body>
</html>