<?php
require_once __DIR__ . '/../../includes/author-auth.php';
require_once __DIR__ . '/../../includes/review-display.php';

// Get manuscript ID from URL parameter
$manuscript_id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($manuscript_id)) {
    header('Location: ../dashboard/');
    exit;
}

$manuscript = ($conn && $author_email !== '')
    ? bjiks_fetch_author_manuscript($conn, $manuscript_id, $author_id, $author_email)
    : null;

if (!$manuscript) {
    header('Location: ../dashboard/');
    exit;
}

$reviews = bjiks_fetch_manuscript_reviews($conn, (int) $manuscript['id']);

// Viewing a status-update manuscript marks that notification as read
require_once __DIR__ . '/../../includes/author-notifications.php';
$notifStatuses = ['under_review', 'revision_required', 'accepted', 'rejected'];
if (in_array((string) ($manuscript['status'] ?? ''), $notifStatuses, true)) {
    $eventAt = $manuscript['updated_at'] ?? $manuscript['submission_date'] ?? $manuscript['created_at'] ?? null;
    $key = bjiks_notification_event_key(
        (string) $manuscript['manuscript_id'],
        (string) $manuscript['status'],
        $eventAt !== null ? (string) $eventAt : null
    );
    bjiks_mark_notification_keys_seen([$key]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manuscript Details – BJIKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <?php bjiks_review_display_styles(); ?>
    <link rel="stylesheet" href="./assets/css/manuscript-detail.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <?php 
            $page_title = 'Manuscript Details';
            include __DIR__ . '/../../includes/navbar.php'; 
        ?>
        
        <!-- Content Container -->
        <div class="content-container">
            <!-- Back Button -->
            <a href="../submissions/" class="btn-back" style="margin-bottom: 24px;">
                <span class="material-icons">arrow_back</span>
                Back to Submissions
            </a>
            
            <!-- Detail Card -->
            <div class="detail-card">
                <div class="detail-header">
                    <div class="detail-title">
                        <h1><?php echo e($manuscript['title']); ?></h1>
                        <div class="manuscript-id">ID: <?php echo htmlspecialchars($manuscript['manuscript_id'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?> | Type: <?php echo ucfirst($manuscript['article_type']); ?></div>
                    </div>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <span class="status-badge status-<?php echo $manuscript['status']; ?>">
                            <?php echo str_replace('_', ' ', ucfirst($manuscript['status'])); ?>
                        </span>
                        <?php if ($manuscript['status'] === 'submitted' || $manuscript['status'] === 'revision_required'): ?>
                        <a href="../edit-manuscript/?id=<?php echo htmlspecialchars($manuscript['manuscript_id']); ?>" class="btn-edit">
                            <span class="material-icons">edit</span>
                            Edit
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="detail-grid">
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
                $author_files = [
                    'title' => ['label' => 'Title Page', 'column' => 'title_file'],
                    'manuscript' => ['label' => 'Manuscript', 'column' => 'manuscript_file'],
                    'supplementary' => ['label' => 'Supplementary', 'column' => 'supplementary_file'],
                    'copyright' => ['label' => 'Copyright Form', 'column' => 'copyright_file'],
                    'revised' => ['label' => 'Revised Article', 'column' => 'revised_article_file'],
                ];
                $has_author_files = false;
                foreach ($author_files as $meta) {
                    if (!empty($manuscript[$meta['column']])) {
                        $has_author_files = true;
                        break;
                    }
                }
                if ($has_author_files):
                ?>
                <div class="detail-section">
                    <h3>Submitted Files</h3>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;">
                        <?php foreach ($author_files as $type => $meta):
                            if (empty($manuscript[$meta['column']])) {
                                continue;
                            }
                        ?>
                        <li>
                            <a href="../../backend/download/manuscript.php?id=<?php echo urlencode($manuscript['manuscript_id']); ?>&amp;type=<?php echo urlencode($type); ?>"
                               target="_blank" rel="noopener"
                               style="color: var(--navy); text-decoration: underline; font-weight: 500;">
                                <?php echo e($meta['label']); ?>
                                (<?php echo e(strtoupper((string) pathinfo($manuscript[$meta['column']], PATHINFO_EXTENSION))); ?>)
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($reviews)): ?>
            <div class="detail-card">
                <?php bjiks_render_peer_reviews($reviews, 'author'); ?>
            </div>
            <?php endif; ?>
        </div>
    </main>
    
    <script src="./assets/js/manuscript-detail.js"></script>
</body>
</html>
