<?php
/**
 * BJIKS Admin Issues Management
 * Complete blog management system with CRUD operations
 */

// Start session first
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../pages/db.php';

// Handle form submissions
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$issue_id = $_GET['id'] ?? $_POST['issue_id'] ?? null;

// Handle issue operations
// Form submissions (POST requests)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add':
            handleAddIssue();
            break;
        case 'edit':
            handleEditIssue();
            break;
        case 'delete':
            handleDeleteIssue($issue_id);
            break;
    }
}

// Toggle status can be triggered by GET request (eye icon click)
if ($action === 'toggle_status' && $issue_id) {
    handleToggleStatus($issue_id);
}

// Delete can be triggered by GET request (trash icon click)
if ($action === 'delete' && $issue_id) {
    handleDeleteIssue($issue_id);
}

function handleAddIssue() {
    try {
        global $conn;
        
        $title = sanitize_input($_POST['title']);
        $slug = createSlug($title);
        $content = $_POST['content'];
        $excerpt = sanitize_input($_POST['excerpt']);
        $meta_title = sanitize_input($_POST['meta_title']);
        $meta_description = sanitize_input($_POST['meta_description']);
        $meta_keywords = sanitize_input($_POST['meta_keywords']);
        $status = $_POST['status'] ?? 'draft';
        $author_name = sanitize_input($_POST['author_name']);
        $category = sanitize_input($_POST['category']);
        $volume = (int)$_POST['volume'];
        $issue = (int)$_POST['issue'];
        
        // Handle featured image upload
        $featured_image = null;
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleIssueImageUpload('featured_image');
            if ($uploadResult['success']) {
                $featured_image = $uploadResult['filename'];
            }
        }
        
        $stmt = $conn->prepare("
            INSERT INTO issues (title, slug, content, excerpt, featured_image, meta_title, meta_description, meta_keywords, status, author_name, category, volume, issue, published_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        
        $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $meta_title, $meta_description, $meta_keywords, $status, $author_name, $category, $volume, $issue, $published_at]);
        
        $_SESSION['success'] = "Issue created successfully!";
        
        header('Location: current_issues.php');
        exit;
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error creating issue: " . $e->getMessage();
        header('Location: current_issues.php?action=new');
        exit;
    }
}

function handleEditIssue() {
    try {
        global $conn;
        $issue_id = $_POST['issue_id'];
        
        $title = sanitize_input($_POST['title']);
        $slug = createSlug($title, $issue_id);
        $content = $_POST['content'];
        $excerpt = sanitize_input($_POST['excerpt']);
        $meta_title = sanitize_input($_POST['meta_title']);
        $meta_description = sanitize_input($_POST['meta_description']);
        $meta_keywords = sanitize_input($_POST['meta_keywords']);
        $status = $_POST['status'] ?? 'draft';
        $author_name = sanitize_input($_POST['author_name']);
        $category = sanitize_input($_POST['category']);
        $volume = (int)$_POST['volume'];
        $issue = (int)$_POST['issue'];
        
        // Handle featured image upload
        $featured_image = $_POST['current_featured_image'] ?? null;
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleIssueImageUpload('featured_image');
            if ($uploadResult['success']) {
                // Delete old image if exists
                if ($featured_image && file_exists('../uploads/' . $featured_image)) {
                    unlink('../uploads/' . $featured_image);
                }
                $featured_image = $uploadResult['filename'];
            }
        }
        
        $stmt = $conn->prepare("
            UPDATE issues SET 
                title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, 
                meta_title = ?, meta_description = ?, meta_keywords = ?, status = ?, 
                author_name = ?, category = ?, volume = ?, issue = ?, published_at = CASE WHEN ? = 'published' AND published_at IS NULL THEN NOW() ELSE published_at END
            WHERE id = ?
        ");
        
        $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $meta_title, $meta_description, $meta_keywords, $status, $author_name, $category, $volume, $issue, $status, $issue_id]);
        
        $_SESSION['success'] = "Issue updated successfully!";
        
        header('Location: current_issues.php');
        exit;
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating issue: " . $e->getMessage();
        header('Location: current_issues.php?action=edit&id=' . $issue_id);
        exit;
    }
}

function handleDeleteIssue($issue_id) {
    try {
        global $conn;
        
        // Get issue info for logging and image cleanup
        $stmt = $conn->prepare("SELECT title, featured_image FROM issues WHERE id = ?");
        $stmt->execute([$issue_id]);
        $issue = $stmt->fetch_assoc();
        
        if ($issue) {
            // Delete featured image if exists
            if ($issue['featured_image'] && file_exists('../uploads/' . $issue['featured_image'])) {
                unlink('../uploads/' . $issue['featured_image']);
            }
            
            // Delete issue
            $stmt = $conn->prepare("DELETE FROM issues WHERE id = ?");
            $stmt->execute([$issue_id]);
            
            $_SESSION['success'] = "Issue deleted successfully!";
        }
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error deleting issue: " . $e->getMessage();
    }
    
    header('Location: current_issues.php');
    exit;
}

function handleToggleStatus($issue_id) {
    try {
        global $conn;
        
        $stmt = $conn->prepare("SELECT status FROM issues WHERE id = ?");
        $stmt->execute([$issue_id]);
        $issue = $stmt->fetch_assoc();
        
        if ($issue) {
            $new_status = ($issue['status'] === 'published') ? 'draft' : 'published';
            $published_at = ($new_status === 'published') ? date('Y-m-d H:i:s') : null;
            
            $stmt = $conn->prepare("UPDATE issues SET status = ?, published_at = ? WHERE id = ?");
            $stmt->execute([$new_status, $published_at, $issue_id]);
            
            $_SESSION['success'] = "Issue status updated to $new_status!";
        }
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating status: " . $e->getMessage();
    }
    
    header('Location: current_issues.php');
    exit;
}

function createSlug($title, $exclude_id = null) {
    global $conn;
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Check for uniqueness
    $original_slug = $slug;
    $counter = 1;
    
    while (true) {
        $query = "SELECT id FROM issues WHERE slug = ?";
        $params = [$slug];
        
        if ($exclude_id) {
            $query .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        
        if (!$stmt->fetch()) {
            break;
        }
        
        $slug = $original_slug . '-' . $counter;
        $counter++;
    }
    
    return $slug;
}

function handleIssueImageUpload($fileInputName) {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    $file = $_FILES[$fileInputName];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmpName = $file['tmp_name'];
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Allowed image types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    // Check file size (5MB max)
    if ($fileSize > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit (5MB)'];
    }
    
    // Check file extension
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Generate unique filename
    $newFileName = 'issue_' . uniqid() . '.' . $fileType;
    $uploadPath = '../uploads/' . $newFileName;
    
    // Create upload directory if it doesn't exist
    if (!is_dir('../uploads')) {
        mkdir('../uploads', 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($fileTmpName, $uploadPath)) {
        return ['success' => true, 'filename' => $newFileName, 'original_name' => $fileName];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

// Get current issue data for editing
$current_issue = null;
if ($action === 'edit' && $issue_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM issues WHERE id = ?");
        $stmt->execute([$issue_id]);
        $current_issue = $stmt->fetch_assoc();
    } catch (Exception $e) {
        $_SESSION['error'] = "Error loading issue data";
    }
}

// Get all issues for listing
$issues = [];
try {
    $stmt = $conn->prepare("
        SELECT id, title, slug, excerpt, status, view_count, created_at, updated_at, published_at, author_name, category
        FROM issues 
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $issues[] = $row;
    }
} catch (Exception $e) {
    $error_msg = "Error loading issues: " . $e->getMessage();
    $_SESSION['error'] = $error_msg;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issues Management - BJIKS Admin</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- TinyMCE Editor -->
    <script src="https://cdn.tiny.cloud/1/cdo3zd0et7da3bv6mtki8iojktqnnqnmf004yhnx9ucxry98/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    <style>
        /* BJIKS Color Scheme */
        :root {
            --navy: #002147;
            --navy-dark: #001630;
            --navy-mid: #003070;
            --gold: #D4AF37;
            --gold-light: #F0D078;
            --gold-pale: #FAF3D3;
            --gold-dark: #A8880F;
            --off-white: #F8F6F0;
            --light-grey: #F2F0EA;
            --border: #E4DFC8;
            --text-dark: #1A1A1A;
            --text-mid: #555;
            --text-light: #888;
            --white: #fff;
            --serif: 'Playfair Display', Georgia, serif;
            --sans: 'DM Sans', system-ui, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--sans);
            background: var(--off-white);
            color: var(--text-dark);
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 20px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }

        .content-header {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.08);
            border: 1px solid var(--border);
            margin-bottom: 25px;
        }

        .content-title {
            font-family: var(--serif);
            font-size: 32px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content-title .material-icons {
            color: var(--gold);
            font-size: 36px;
        }

        .content-subtitle {
            color: var(--text-mid);
            font-size: 16px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--navy);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--navy-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 33, 71, 0.4);
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
        }

        .btn-gold:hover {
            background: var(--gold-dark);
            color: var(--white);
        }

        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            color: white;
        }

        .btn-secondary {
            background: var(--text-mid);
            color: white;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Issue Form Styles */
        .issue-form-container {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.08);
            border: 1px solid var(--border);
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: var(--sans);
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Issue List Styles */
        .issue-list-container {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.08);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .issue-list-header {
            padding: 20px 25px;
            background: var(--navy);
            color: var(--white);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .issue-list-title {
            font-size: 20px;
            font-weight: 600;
        }

        .issue-table {
            width: 100%;
            border-collapse: collapse;
        }

        .issue-table th {
            background: var(--light-grey);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--text-dark);
            border-bottom: 2px solid var(--border);
        }

        .issue-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }

        .issue-table tr:hover {
            background: var(--off-white);
        }

        .issue-title {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .issue-excerpt {
            color: var(--text-mid);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .issue-meta {
            font-size: 12px;
            color: var(--text-mid);
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-published {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .status-draft {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
        }

        .status-archived {
            background: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            color: #721c24;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        /* Image Upload Styles */
        .image-upload-area {
            border: 2px dashed var(--border);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: border-color 0.3s ease;
        }

        .image-upload-area:hover {
            border-color: var(--gold);
        }

        .current-image {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .issue-table {
                font-size: 14px;
            }

            .issue-table th,
            .issue-table td {
                padding: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .content-title {
                font-size: 24px;
            }

            .btn-primary {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Include Admin Navbar -->
    <?php include 'admin-navbar.php'; ?>
    
    <div class="admin-container">
        <!-- Sidebar -->
        <?php include 'admin-sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="content-header">
                <h1 class="content-title">
                    <i class="material-icons">library_books</i>
                    Issues Management
                </h1>
                <p class="content-subtitle">Create and manage journal issues</p>
                <?php if ($action !== 'new' && $action !== 'edit'): ?>
                    <a href="?action=new" class="btn btn-primary" style="margin-top: 15px;">
                        <i class="fas fa-plus"></i> Create New Issue
                    </a>
                <?php endif; ?>
            </div>

            <!-- Alerts -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Issue Form (for new/edit) -->
            <?php if ($action === 'new' || $action === 'edit'): ?>
                <div class="issue-form-container">
                    <h2 style="margin-bottom: 25px; color: var(--text-dark);">
                        <?php echo $action === 'edit' ? 'Edit Issue' : 'Create New Issue'; ?>
                    </h2>

                    <form method="POST" enctype="multipart/form-data" id="issueForm">
                        <input type="hidden" name="action" value="<?php echo $action === 'new' ? 'add' : $action; ?>">
                        <input type="hidden" name="issue_id" value="<?php echo $current_issue['id'] ?? ''; ?>">
                        <input type="hidden" name="current_featured_image" value="<?php echo $current_issue['featured_image'] ?? ''; ?>">

                        <div class="form-group">
                            <label class="form-label">Issue Title *</label>
                            <input type="text" name="title" class="form-control" required
                                   value="<?php echo $current_issue['title'] ?? ''; ?>"
                                   placeholder="Enter issue title">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Volume *</label>
                                <input type="number" name="volume" class="form-control" required
                                       value="<?php echo $current_issue['volume'] ?? '1'; ?>"
                                       placeholder="Volume number" min="1">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Issue *</label>
                                <input type="number" name="issue" class="form-control" required
                                       value="<?php echo $current_issue['issue'] ?? '1'; ?>"
                                       placeholder="Issue number" min="1">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Author Name</label>
                                <input type="text" name="author_name" class="form-control"
                                       value="<?php echo $current_issue['author_name'] ?? ''; ?>"
                                       placeholder="Author name">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-control">
                                    <option value="">Select Category</option>
                                    <option value="Education" <?php echo ($current_issue['category'] ?? '') === 'Education' ? 'selected' : ''; ?>>Education</option>
                                    <option value="Agriculture" <?php echo ($current_issue['category'] ?? '') === 'Agriculture' ? 'selected' : ''; ?>>Agriculture</option>
                                    <option value="Cultural Heritage" <?php echo ($current_issue['category'] ?? '') === 'Cultural Heritage' ? 'selected' : ''; ?>>Cultural Heritage</option>
                                    <option value="Healthcare" <?php echo ($current_issue['category'] ?? '') === 'Healthcare' ? 'selected' : ''; ?>>Healthcare</option>
                                    <option value="Environment" <?php echo ($current_issue['category'] ?? '') === 'Environment' ? 'selected' : ''; ?>>Environment</option>
                                    <option value="Economics" <?php echo ($current_issue['category'] ?? '') === 'Economics' ? 'selected' : ''; ?>>Economics</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="draft" <?php echo ($current_issue['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo ($current_issue['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                                    <option value="archived" <?php echo ($current_issue['status'] ?? '') === 'archived' ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Excerpt</label>
                                <input type="text" name="excerpt" class="form-control"
                                       value="<?php echo $current_issue['excerpt'] ?? ''; ?>"
                                       placeholder="Brief description (optional)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Content *</label>
                            <textarea name="content" id="issueContent" class="form-control" rows="15"
                                      placeholder="Write your issue content here..."><?php echo $current_issue['content'] ?? ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Featured Image (Optional)</label>
                            <div class="image-upload-area">
                                <input type="file" name="featured_image" id="featuredImage" accept="image/*" style="display: none;">
                                <label for="featuredImage" style="cursor: pointer;">
                                    <i class="fas fa-cloud-upload-alt" style="font-size: 24px; color: var(--gold);"></i>
                                    <p style="margin: 10px 0 5px 0; color: var(--text-mid);">Click to upload featured image (optional)</p>
                                    <small style="color: var(--text-mid);">Allowed: JPG, PNG, GIF, WebP (Max: 5MB)</small>
                                </label>
                            </div>
                            <?php if ($current_issue['featured_image'] ?? ''): ?>
                                <div style="margin-top: 10px;">
                                    <small style="color: var(--text-mid);">Current image:</small><br>
                                    <img src="../uploads/<?php echo $current_issue['featured_image']; ?>" alt="Current featured image" class="current-image">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 25px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                <?php echo $action === 'edit' ? 'Update Issue' : 'Create Issue'; ?>
                            </button>
                            <a href="current_issues.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Issue List -->
            <?php if ($action !== 'new' && $action !== 'edit'): ?>
                <div class="issue-list-container">
                    <div class="issue-list-header">
                        <h2 class="issue-list-title">All Issues</h2>
                        <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 14px;">
                            <?php echo count($issues); ?> issues
                        </span>
                    </div>

                    <?php if (empty($issues)): ?>
                        <div style="padding: 40px; text-align: center; color: var(--text-mid);">
                            <i class="fas fa-newspaper" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                            <p>No issues found. <a href="?action=new">Create your first issue</a></p>
                        </div>
                    <?php else: ?>
                        <table class="issue-table">
                            <thead>
                                <tr>
                                    <th>Issue</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Views</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($issues as $issue): ?>
                                    <tr>
                                        <td>
                                            <div class="issue-title"><?php echo htmlspecialchars($issue['title']); ?></div>
                                            <?php if ($issue['excerpt']): ?>
                                                <div class="issue-excerpt"><?php echo htmlspecialchars(substr($issue['excerpt'], 0, 100)) . '...'; ?></div>
                                            <?php endif; ?>
                                            <div class="issue-meta">
                                                Slug: <?php echo htmlspecialchars($issue['slug']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($issue['author_name']); ?></td>
                                        <td><?php echo htmlspecialchars($issue['category']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $issue['status']; ?>">
                                                <?php echo ucfirst($issue['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo number_format($issue['view_count'] ?? 0); ?></td>
                                        <td>
                                            <div class="issue-meta">
                                                <?php echo date('M j, Y', strtotime($issue['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?action=edit&id=<?php echo $issue['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?action=toggle_status&id=<?php echo $issue['id']; ?>" 
                                                   class="btn btn-sm btn-<?php echo $issue['status'] === 'published' ? 'warning' : 'success'; ?>"
                                                   onclick="return confirm('Are you sure you want to <?php echo $issue['status'] === 'published' ? 'unpublish' : 'publish'; ?> this issue?')">
                                                    <i class="fas fa-<?php echo $issue['status'] === 'published' ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                                <a href="?action=delete&id=<?php echo $issue['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this issue? This action cannot be undone.')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#issueContent',
            height: 400,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | preview media | help',
            content_style: 'body { font-family: DM Sans, sans-serif; font-size: 14px; }',
            setup: function(editor) {
                // Add form validation before submission
                editor.on('init', function() {
                    const form = document.getElementById('issueForm');
                    if (form) {
                        form.addEventListener('submit', function(e) {
                            const content = tinymce.get('issueContent').getContent();
                            if (content.trim() === '') {
                                e.preventDefault();
                                alert('Please enter issue content before submitting.');
                                tinymce.get('issueContent').focus();
                                return false;
                            }
                        });
                    }
                });
            }
        });

        // Image upload preview
        document.getElementById('featuredImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('img');
                    preview.src = e.target.result;
                    preview.style.maxWidth = '200px';
                    preview.style.marginTop = '10px';
                    preview.style.borderRadius = '8px';
                    
                    const container = document.querySelector('.image-upload-area');
                    const existingPreview = container.querySelector('img');
                    if (existingPreview) {
                        container.removeChild(existingPreview);
                    }
                    container.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
