<?php
session_start();
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/review-display.php';
require_once __DIR__ . '/../../../includes/submissions-data.php';
require_once __DIR__ . '/../../../includes/editorial-review.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

// Get manuscript ID from URL parameter
$manuscript_id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($manuscript_id)) {
    header('Location: ../dashboard/');
    exit;
}

// Get manuscript details (admin can view all manuscripts)
$sql = "SELECT m.*,
        COALESCE(
            NULLIF(TRIM(CONCAT(COALESCE(a.given_name, ''), ' ', COALESCE(a.family_name, ''))), ''),
            u.full_name,
            'Unknown Author'
        ) AS author_name,
        COALESCE(a.email, u.email) AS author_email
        FROM manuscripts m
        LEFT JOIN authors a ON m.author_id = a.id
        LEFT JOIN users u ON m.author_id = u.id
        WHERE m.manuscript_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $manuscript_id);
$stmt->execute();
$result = $stmt->get_result();
$manuscript = $result->fetch_assoc();

if (!$manuscript) {
    header('Location: ../dashboard/');
    exit;
}

$flash_success = $_SESSION['admin_success'] ?? null;
$flash_error = $_SESSION['admin_error'] ?? ($_SESSION['reviewer_assign_error'] ?? null);
unset($_SESSION['admin_success'], $_SESSION['admin_error'], $_SESSION['reviewer_assign_error']);
if (isset($_GET['success']) && $_GET['success'] === 'assigned' && !empty($_SESSION['reviewer_assign_success'])) {
    $info = $_SESSION['reviewer_assign_success'];
    unset($_SESSION['reviewer_assign_success']);
    if (is_array($info)) {
        $flash_success = trim((string) ($info['reviewer_name'] ?? 'Reviewer')) . ' assigned successfully.';
    }
}
if (!is_string($flash_success)) {
    $flash_success = null;
}
if (!is_string($flash_error)) {
    $flash_error = null;
}

// Get submitted reviews for this manuscript
$reviews = bjiks_fetch_manuscript_reviews($conn, (int) $manuscript['id']);
$has_editorial_evaluation = false;
foreach ($reviews as $review) {
    if (bjiks_is_editorial_board_reviewer($review)) {
        $has_editorial_evaluation = true;
        break;
    }
}

// Get reviewer assignments
$assign_sql = "SELECT ra.*, rev.full_name AS reviewer_name, rev.email AS reviewer_email
               FROM reviewer_assignments ra
               LEFT JOIN reviewers rev ON ra.reviewer_id = rev.id
               WHERE ra.manuscript_id = ?
               ORDER BY ra.invitation_date DESC, ra.id DESC";
$assign_stmt = $conn->prepare($assign_sql);
$assign_stmt->bind_param("i", $manuscript['id']);
$assign_stmt->execute();
$assign_result = $assign_stmt->get_result();
$assignments = [];
while ($row = $assign_result->fetch_assoc()) {
    $assignments[] = $row;
}

$reviewers = bjiks_fetch_active_reviewers($conn);
$assigned_reviewer_ids = array_map(static fn(array $a): int => (int) ($a['reviewer_id'] ?? 0), $assignments);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manuscript Details – BJIKS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <?php bjiks_review_display_styles(); ?>
    

<link rel="stylesheet" href="./assets/css/manuscript-detail.css">
</head>
<body>
    <!-- Include Admin Navbar -->
    <?php include __DIR__ . '/../../../includes/navbar.php'; ?>
    
    <!-- Include Admin Sidebar -->
    <?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <div class="container">
            <!-- Back Button -->
            <a href="../list/?stage=all" class="btn-back" style="margin-bottom: 24px;">
                <span class="material-icons">arrow_back</span>
                Back to Submissions
            </a>

            <?php if (!empty($flash_success)): ?>
            <div class="flash success"><?php echo e($flash_success); ?></div>
            <?php endif; ?>
            <?php if (!empty($flash_error)): ?>
            <div class="flash error"><?php echo e($flash_error); ?></div>
            <?php endif; ?>

            <!-- Detail Card -->
            <div class="detail-card">
                <div class="detail-header">
                    <div class="detail-title">
                        <h1><?php echo e($manuscript['title']); ?></h1>
                        <div class="manuscript-id">ID: <?php echo htmlspecialchars($manuscript['manuscript_id'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?> | Type: <?php echo ucfirst($manuscript['article_type']); ?></div>
                    </div>
                    <span class="status-badge status-<?php echo $manuscript['status']; ?>">
                        <?php echo str_replace('_', ' ', ucfirst($manuscript['status'])); ?>
                    </span>
                </div>
                
                <div class="detail-grid">
                    <div class="detail-section">
                        <div class="label">Author</div>
                        <div class="value"><?php echo htmlspecialchars($manuscript['author_name']); ?></div>
                    </div>
                    <div class="detail-section">
                        <div class="label">Author Email</div>
                        <div class="value"><?php echo htmlspecialchars($manuscript['author_email']); ?></div>
                    </div>
                    <div class="detail-section">
                        <div class="label">Article Type</div>
                        <div class="value"><?php echo ucfirst($manuscript['article_type']); ?></div>
                    </div>
                    <div class="detail-section">
                        <div class="label">Submission Date</div>
                        <div class="value"><?php echo date('F d, Y', strtotime($manuscript['submission_date'])); ?></div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3>Abstract</h3>
                    <p><?php echo e($manuscript['abstract']); ?></p>
                </div>
                
                <div class="detail-section">
                    <h3>Keywords</h3>
                    <p><?php echo e($manuscript['keywords']); ?></p>
                </div>
                
                <?php
                $author_editor_comments = bjiks_review_plain_text($manuscript['editor_comments'] ?? '');
                if ($author_editor_comments !== ''):
                ?>
                <div class="detail-section">
                    <h3>Comments to Editor</h3>
                    <p style="white-space:pre-wrap;word-break:break-word;"><?php echo e($author_editor_comments); ?></p>
                </div>
                <?php endif; ?>
                
                <?php
                $submission_files = bjiks_manuscript_submission_files($manuscript);
                if (!empty($submission_files)):
                ?>
                <div class="detail-section">
                    <h3>Submitted Files</h3>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;">
                        <?php foreach ($submission_files as $file): ?>
                        <li>
                            <a href="<?php echo e($file['url']); ?>" target="_blank" rel="noopener" style="color: var(--navy); text-decoration: underline; font-weight: 500;">
                                <?php echo e($file['label']); ?><?php echo $file['ext'] !== '' ? ' (' . e($file['ext']) . ')' : ''; ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <!-- Reviewer Assignments -->
            <div class="detail-card">
                <div class="detail-section" style="margin-bottom: 0;">
                    <div class="assignment-head">
                        <h3>Reviewer Assignments</h3>
                        <button type="button" class="btn-assign" onclick="openAssignModal()">
                            <span class="material-icons" style="font-size:18px;">person_add</span>
                            Assign Reviewer
                        </button>
                    </div>
                    <?php if (empty($assignments)): ?>
                    <p class="empty-state-text">No reviewers assigned yet. Use Assign Reviewer to add one.</p>
                    <?php else: ?>
                    <div class="assignment-list">
                        <?php foreach ($assignments as $assignment): ?>
                        <div class="assignment-item">
                            <div>
                                <strong><?php echo e($assignment['reviewer_name'] ?? 'Unknown'); ?></strong>
                                <span style="color:#888;font-size:12px;"> — <?php echo e($assignment['reviewer_email'] ?? ''); ?></span>
                                <?php if (!empty($assignment['deadline'])): ?>
                                <br><span style="font-size:12px;color:#666;">Deadline: <?php echo date('M d, Y', strtotime($assignment['deadline'])); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="assignment-actions">
                                <span class="status-badge status-<?php echo e($assignment['status']); ?>">
                                    <?php echo ucfirst($assignment['status']); ?>
                                </span>
                                <form method="POST"
                                      action="../../../backend/submissions/unassign-reviewer.php"
                                      onsubmit="return confirm('Remove <?php echo htmlspecialchars((string) ($assignment['reviewer_name'] ?? 'this reviewer'), ENT_QUOTES, 'UTF-8'); ?>? Any review they submitted for this manuscript will also be deleted. You can assign another reviewer after.');">
                                    <input type="hidden" name="assignment_id" value="<?php echo (int) $assignment['id']; ?>">
                                    <input type="hidden" name="redirect_kind" value="detail">
                                    <input type="hidden" name="manuscript_code" value="<?php echo e($manuscript['manuscript_id']); ?>">
                                    <button type="submit" class="btn-remove-reviewer" title="Remove reviewer">
                                        <span class="material-icons" style="font-size:16px;">person_remove</span>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Submitted Reviews -->
            <div class="detail-card" id="reviews">
                <div class="assignment-head" style="margin-bottom: 14px;">
                    <h3 style="margin:0;font-family:var(--serif);font-size:18px;color:var(--navy);">Peer Reviews &amp; Editorial Reports</h3>
                    <a class="btn-assign" href="../evaluate/?id=<?php echo urlencode($manuscript['manuscript_id']); ?>">
                        <span class="material-icons" style="font-size:18px;"><?php echo $has_editorial_evaluation ? 'edit' : 'rate_review'; ?></span>
                        <?php echo $has_editorial_evaluation ? 'Edit Editorial Evaluation' : 'Submit Editorial Evaluation'; ?>
                    </a>
                </div>
                <?php bjiks_render_peer_reviews($reviews, 'admin'); ?>
            </div>
        </div>
    </div>

    <div class="modal" id="assignModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Assign Reviewer</h3>
                <button type="button" class="close-btn" onclick="closeAssignModal()">&times;</button>
            </div>
            <form action="../../../backend/submissions/assign-reviewer.php" method="POST">
                <input type="hidden" name="manuscript_id" value="<?php echo (int) $manuscript['id']; ?>">
                <div class="form-group">
                    <label for="reviewer">Select Reviewer</label>
                    <select id="reviewer" name="reviewer_id" required>
                        <option value="">-- Choose a reviewer --</option>
                        <?php foreach ($reviewers as $reviewer): ?>
                            <?php if (in_array((int) $reviewer['id'], $assigned_reviewer_ids, true)) continue; ?>
                        <option value="<?php echo (int) $reviewer['id']; ?>">
                            <?php echo e($reviewer['full_name']); ?> (<?php echo e($reviewer['email']); ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="deadline">Review Deadline</label>
                    <input type="date" id="deadline" name="deadline" required>
                </div>
                <button type="submit" class="btn-assign" style="width:100%;justify-content:center;">Assign Reviewer</button>
            </form>
        </div>
    </div>

    <script>
    function openAssignModal() {
        document.getElementById('assignModal').classList.add('show');
    }
    function closeAssignModal() {
        document.getElementById('assignModal').classList.remove('show');
    }
    document.getElementById('assignModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeAssignModal();
    });
    </script>
</body>
</html>
