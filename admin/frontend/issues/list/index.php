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

$action   = $_POST['action'] ?? $_GET['action'] ?? '';
$issue_id = $_GET['id'] ?? $_POST['issue_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add':   handleAddIssue();          break;
        case 'edit':  handleEditIssue();          break;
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
        $status      = sanitize_input($_POST['status']);
        $author      = sanitize_input($_POST['author_name']);
        $data        = sanitize_input($_POST['data']);
        $volume      = (int) ($_POST['volume'] ?? 1);
        $issue       = (int) ($_POST['issue'] ?? 1);
        $doi_suffix  = bjiks_normalize_doi_suffix($_POST['doi_suffix'] ?? '');
        $pub         = date('Y-m-d H:i:s');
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
        if ($status === 'published') {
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
        $status      = sanitize_input($_POST['status']);
        $author      = sanitize_input($_POST['author_name']);
        $data        = sanitize_input($_POST['data']);
                $volume      = (int) ($_POST['volume'] ?? 1);
        $issue       = (int) ($_POST['issue'] ?? 1);
        $doi_suffix  = bjiks_normalize_doi_suffix($_POST['doi_suffix'] ?? '');
        if ($author === '') {
            $author = 'Editorial Office';
        }
        
        // Preserve existing PDF unless a new file is uploaded
        $pdf_file = null;
        $existing_stmt = $conn->prepare("SELECT pdf_file FROM issues WHERE id=?");
        $existing_stmt->execute([(int) $issue_id]);
        $existing_row = $existing_stmt->get_result()->fetch_assoc();
        $pdf_file = $existing_row['pdf_file'] ?? null;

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
                published_at = CASE WHEN ? = 'published' AND published_at IS NULL THEN NOW() ELSE published_at END
            WHERE id=?
        ");
        if (!$stmt) {
            throw new Exception($conn->error ?: 'Could not prepare update.');
        }
        $stmt->execute([$title,$slug,$excerpt,$meta_title,$meta_desc,$meta_kw,$focus_kw,$secondary,$h1_heading,$canonical,$og_image,$robots,$status,$author,$volume,$issue,$pdf_file,$data,$doi_suffix,$status,(int) $issue_id]);
        if ($stmt->errno) {
            throw new Exception($stmt->error);
        }
        if ($status === 'published') {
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
            $new_status  = ($issue['status'] === 'published') ? 'draft' : 'published';
            $published_at= ($new_status === 'published') ? date('Y-m-d H:i:s') : null;
            $stmt = $conn->prepare("UPDATE issues SET status=?,published_at=? WHERE id=?");
            $stmt->execute([$new_status, $published_at, $issue_id]);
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
        $stmt = $conn->prepare("SELECT * FROM issues WHERE id=?");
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
        SELECT id,title,slug,excerpt,status,view_count,created_at,updated_at,published_at,author_name,volume,issue,pdf_file,data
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
                        <select name="status" class="form-control">
                            <?php foreach (['draft','published','archived'] as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo ($current_issue['status'] ?? '') === $s ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($s); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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
                                    <span class="status-badge status-<?php echo $issue['status']; ?>">
                                        <?php echo ucfirst($issue['status']); ?>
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
                                           title="<?php echo $issue['status'] === 'published' ? 'Unpublish' : 'Publish'; ?>"
                                           onclick="return confirm('<?php echo $issue['status'] === 'published' ? 'Unpublish' : 'Publish'; ?> this issue?')">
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
</body>
</html>