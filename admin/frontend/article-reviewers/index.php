<?php
/**
 * BJIKS Admin Article Reviewers Management
 * Manage editors and reviewers for articles
 */

// Start session first
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login/');
    exit;
}

// Include database connection
require_once __DIR__ . '/../../includes/db.php';

// Handle form submissions
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$article_id = $_GET['article_id'] ?? $_POST['article_id'] ?? null;

// Handle edit_reviewer action
if ($action === 'edit_reviewer') {
    handleEditReviewer();
    exit;
}

// Get article info
$article = null;
if ($article_id) {
    try {
        $stmt = $conn->prepare("SELECT id, title FROM issues WHERE id = ?");
        $stmt->execute([$article_id]);
        $result = $stmt->get_result();
        $article = $result->fetch_assoc();
    } catch (Exception $e) {
        $_SESSION['error'] = "Error loading article: " . $e->getMessage();
    }
}

// Handle reviewer operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add_reviewer':
            handleAddReviewer();
            break;
        case 'delete_reviewer':
            handleDeleteReviewer();
            break;
    }
}

function handleAddReviewer() {
    try {
        global $conn;
        
        $article_id = $_POST['article_id'];
        $reviewer_name = sanitize_input($_POST['reviewer_name']);
        $reviewer_institution = sanitize_input($_POST['reviewer_institution']);
        $reviewer_type = sanitize_input($_POST['reviewer_type']);
        $email = sanitize_input($_POST['email']);
        
        $stmt = $conn->prepare("
            INSERT INTO article_reviewers (article_id, reviewer_name, reviewer_institution, reviewer_type, email)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([$article_id, $reviewer_name, $reviewer_institution, $reviewer_type, $email]);
        
        $_SESSION['success'] = "Reviewer added successfully!";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error adding reviewer: " . $e->getMessage();
    }
    
    header('Location: ../article-reviewers/?article_id=' . $article_id);
    exit;
}

function handleEditReviewer() {
    try {
        global $conn;
        
        $reviewer_id = $_POST['reviewer_id'];
        $article_id = $_POST['article_id'];
        $reviewer_name = sanitize_input($_POST['reviewer_name']);
        $reviewer_institution = sanitize_input($_POST['reviewer_institution']);
        $reviewer_type = sanitize_input($_POST['reviewer_type']);
        $email = sanitize_input($_POST['email']);

        $existing_pdf = null;
        $existStmt = $conn->prepare('SELECT pdf_file FROM article_reviewers WHERE id = ? AND article_id = ? LIMIT 1');
        if ($existStmt) {
            $existStmt->bind_param('ii', $reviewer_id, $article_id);
            $existStmt->execute();
            $existRow = $existStmt->get_result()->fetch_assoc();
            $existStmt->close();
            $existing_pdf = $existRow['pdf_file'] ?? null;
        }
        $pdf_file = $existing_pdf;
        
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES['pdf_file']['name'];
            $file_tmp = $_FILES['pdf_file']['tmp_name'];
            $file_size = $_FILES['pdf_file']['size'];
            
            $allowed_types = ['application/pdf'];
            $max_size = 10 * 1024 * 1024;
            
            if (in_array($_FILES['pdf_file']['type'], $allowed_types, true) && $file_size <= $max_size) {
                $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $unique_name = uniqid('', true) . '.' . $file_extension;
                $upload_dir = dirname(__DIR__, 3) . '/uploads/reviewers/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $upload_path = $upload_dir . $unique_name;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $pdf_file = $unique_name;
                }
            }
        }
        
        $stmt = $conn->prepare("
            UPDATE article_reviewers 
            SET reviewer_name = ?, reviewer_institution = ?, reviewer_type = ?, email = ?, pdf_file = ?
            WHERE id = ? AND article_id = ?
        ");
        
        $stmt->execute([$reviewer_name, $reviewer_institution, $reviewer_type, $email, $pdf_file, $reviewer_id, $article_id]);
        
        $_SESSION['success'] = "Reviewer updated successfully!";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating reviewer: " . $e->getMessage();
    }
    
    header('Location: ../article-reviewers/?article_id=' . $article_id);
    exit;
}

function handleDeleteReviewer() {
    try {
        global $conn;
        
        $reviewer_id = $_POST['reviewer_id'];
        $article_id = $_POST['article_id'];
        
        $stmt = $conn->prepare("DELETE FROM article_reviewers WHERE id = ? AND article_id = ?");
        $stmt->execute([$reviewer_id, $article_id]);
        
        $_SESSION['success'] = "Reviewer deleted successfully!";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error deleting reviewer: " . $e->getMessage();
    }
    
    header('Location: ../article-reviewers/?article_id=' . $article_id);
    exit;
}

// Get current reviewers for this article
$reviewers = [];
if ($article_id) {
    try {
        $stmt = $conn->prepare("
            SELECT id, reviewer_name, reviewer_institution, reviewer_type, email, pdf_file, created_at
            FROM article_reviewers 
            WHERE article_id = ? 
            ORDER BY reviewer_type ASC, id ASC
        ");
        $stmt->execute([$article_id]);
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $reviewers[] = $row;
        }
    } catch (Exception $e) {
        $error_msg = "Error loading reviewers: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Article Reviewers - BJIKS Admin</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    

<link rel="stylesheet" href="./assets/css/article-reviewers.css">
</head>
<body>
    <!-- Include Admin Navbar -->
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>
    
    <div class="admin-container">
        <!-- Sidebar -->
        <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="content-header">
                <h1 class="content-title">
                    <i class="material-icons">people</i>
                    Manage Article Reviewers
                </h1>
                <?php if ($article): ?>
                    <div class="article-info">
                        <strong>Article:</strong> <?php echo htmlspecialchars($article['title']); ?>
                    </div>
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

            <?php if ($article): ?>
                <!-- Add Reviewer Form -->
                <div class="form-container">
                    <h2 style="margin-bottom: 25px;">Add New Reviewer</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_reviewer">
                        <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Reviewer Name *</label>
                            <input type="text" name="reviewer_name" class="form-control" required placeholder="Enter reviewer name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Institution *</label>
                            <input type="text" name="reviewer_institution" class="form-control" required placeholder="Enter institution name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Type *</label>
                            <select name="reviewer_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="editor">Editor</option>
                                <option value="reviewer">Reviewer</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email (optional)">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">PDF File</label>
                            <input type="file" name="pdf_file" class="form-control" accept=".pdf" style="padding: 8px; border: 2px dashed var(--border);">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Save Reviewer
                        </button>
                    </form>
                </div>

                <!-- Reviewers List -->
                <div class="reviewers-container">
                    <div class="reviewers-header">
                        <h2 class="reviewers-title">Current Reviewers (<?php echo count($reviewers); ?>)</h2>
                    </div>

                    <?php if (empty($reviewers)): ?>
                        <div style="padding: 40px; text-align: center; color: var(--text-mid);">
                            <i class="fas fa-users" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                            <p>No reviewers found for this article.</p>
                        </div>
                    <?php else: ?>
                        <table class="reviewer-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Institution</th>
                                    <th>Type</th>
                                    <th>Email</th>
                                    <th>PDF</th>
                                    <th>Added</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reviewers as $reviewer): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reviewer['reviewer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($reviewer['reviewer_institution']); ?></td>
                                        <td>
                                            <span class="type-badge type-<?php echo $reviewer['reviewer_type']; ?>">
                                                <?php echo ucfirst($reviewer['reviewer_type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($reviewer['email'] ?? '—'); ?></td>
                                        <td>
                                            <?php if (!empty($reviewer['pdf_file'])):
                                                if (!function_exists('bjiks_web_base_path')) {
                                                    require_once dirname(__DIR__, 3) . '/public/includes/url-helpers.php';
                                                }
                                                $rb = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
                                                $pdfHref = ($rb === '' ? '' : $rb) . '/uploads/reviewers/' . rawurlencode((string) $reviewer['pdf_file']);
                                            ?>
                                                <a href="<?php echo htmlspecialchars($pdfHref, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" style="color: var(--gold); text-decoration: none; font-size: 12px;">
                                                    View PDF
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #999;">No PDF</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($reviewer['created_at'])); ?></td>
                                        <td>
                                            <div style="display: flex; gap: 5px;">
                                                <button type="button" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;" onclick="editReviewer(<?php echo $reviewer['id']; ?>, '<?php echo htmlspecialchars($reviewer['reviewer_name']); ?>', '<?php echo htmlspecialchars($reviewer['reviewer_institution']); ?>', '<?php echo $reviewer['reviewer_type']; ?>', '<?php echo htmlspecialchars($reviewer['email'] ?? ''); ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete_reviewer">
                                                    <input type="hidden" name="reviewer_id" value="<?php echo $reviewer['id']; ?>">
                                                    <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>">
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this reviewer?');">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div style="padding: 40px; text-align: center; color: var(--text-mid);">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                    <p>Please select an article first.</p>
                    <p><a href="../issues/list/" class="btn btn-primary">Go to Issues</a></p>
                </div>
            <?php endif; ?>
        </main>
    </div>


<script src="./assets/js/article-reviewers.js"></script>
</body>
</html>
