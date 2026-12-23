<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';
require_once __DIR__ . '/../../includes/review-display.php';

$active_nav = 'reviews';
$breadcrumb_items = [
    ['label' => 'Dashboard', 'url' => $frontend_base . 'dashboard/'],
    ['label' => 'My Reviews', 'url' => ''],
];

$reviews = ($conn instanceof mysqli && !$conn->connect_error)
    ? bjiks_fetch_reviewer_reviews($conn, $reviewer_id)
    : [];

$my_reviews_count = count($reviews);

$selected_review_id = isset($_GET['rid']) ? trim((string) $_GET['rid']) : '';
$selected_review = null;
if ($selected_review_id !== '' && $conn instanceof mysqli && !$conn->connect_error) {
    $selected_review = bjiks_fetch_reviewer_review($conn, $reviewer_id, $selected_review_id);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews – BJIKS Reviewer</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../../includes/assets/css/reviewer-layout.css">
    <link rel="stylesheet" href="./assets/css/my-reviews.css">
    <?php bjiks_review_display_styles(); ?>
    
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <div class="welcome-section">
                <h2>My Reviews</h2>
                <p>Manuscripts you have reviewed and the recommendations you submitted to the editorial office.</p>
            </div>

            <div class="reviews-summary">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <span class="material-icons">check_circle</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo (int) $my_reviews_count; ?></h3>
                        <p>Total Reviews Submitted</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <span class="material-icons">thumb_up</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($reviews, fn($r) => ($r['recommendation'] ?? '') === 'accept')); ?></h3>
                        <p>Accept Recommendations</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <span class="material-icons">edit_note</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($reviews, fn($r) => in_array($r['recommendation'] ?? '', ['minor', 'major'], true))); ?></h3>
                        <p>Revision Recommendations</p>
                    </div>
                </div>
            </div>

            <?php if ($selected_review_id !== '' && !$selected_review): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-icons" aria-hidden="true">error_outline</span>
                <span>Review not found or you do not have access to view it.</span>
            </div>
            <?php endif; ?>

            <?php if ($selected_review): ?>
            <div class="review-detail-panel">
                <div class="review-detail-head">
                    <div>
                        <a href="./" class="btn-back-list">
                            <span class="material-icons" style="font-size:18px;">arrow_back</span>
                            Back to all reviews
                        </a>
                        <h3><?php echo e($selected_review['title'] ?? 'Manuscript'); ?></h3>
                        <p style="font-size:14px;color:var(--text-mid);margin-top:4px;">
                            Review ID: <?php echo e($selected_review['review_id'] ?? ''); ?>
                        </p>
                    </div>
                    <?php if (!empty($selected_review['recommendation'])): ?>
                    <span class="peer-rec-badge <?php echo e($selected_review['recommendation']); ?>">
                        <?php echo e(bjiks_review_recommendation_label($selected_review['recommendation'])); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <div class="review-meta-grid">
                    <div class="review-meta-item">
                        <span>Manuscript ID</span>
                        <strong><?php echo e($selected_review['ms_code'] ?? '—'); ?></strong>
                    </div>
                    <div class="review-meta-item">
                        <span>Article Type</span>
                        <strong><?php echo e(ucfirst((string) ($selected_review['article_type'] ?? '—'))); ?></strong>
                    </div>
                    <div class="review-meta-item">
                        <span>Review Submitted</span>
                        <strong>
                            <?php echo !empty($selected_review['review_date'])
                                ? e(date('M d, Y · h:i A', strtotime($selected_review['review_date'])))
                                : '—'; ?>
                        </strong>
                    </div>
                    <div class="review-meta-item">
                        <span>Your Recommendation</span>
                        <strong><?php echo e(bjiks_review_recommendation_label($selected_review['recommendation'] ?? '')); ?></strong>
                    </div>
                </div>

                <div class="feedback-group">
                    <label class="feedback-label">Comments for the Editorial Board</label>
                    <p class="feedback-hint">
                        <span class="material-icons">lock</span>
                        Private — only visible to editors
                    </p>
                    <div class="feedback-display editor-board<?php echo bjiks_review_plain_text($selected_review['editor_comments'] ?? '') === '' ? ' empty' : ''; ?>">
                        <?php
                        $editor = bjiks_review_plain_text($selected_review['editor_comments'] ?? '');
                        echo $editor !== '' ? e($editor) : 'No comments provided.';
                        ?>
                    </div>
                </div>

                <div class="feedback-group">
                    <label class="feedback-label">Comments for the Author</label>
                    <p class="feedback-hint">
                        <span class="material-icons">person_off</span>
                        Submitted in blinded form to the author
                    </p>
                    <div class="feedback-display<?php echo bjiks_review_plain_text($selected_review['author_comments'] ?? '') === '' ? ' empty' : ''; ?>">
                        <?php
                        $author = bjiks_review_plain_text($selected_review['author_comments'] ?? '');
                        echo $author !== '' ? e($author) : 'No comments provided.';
                        ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="section-header">
                <h3><?php echo $selected_review ? 'All Reviews' : 'Submitted Reviews'; ?></h3>
            </div>

            <div class="table-container">
                <?php if ($reviews === []): ?>
                <div class="empty-state">
                    <h3>No reviews submitted yet</h3>
                    <p>When you complete a manuscript evaluation, it will appear here with your recommendation.</p>
                    <a href="<?php echo e($frontend_base); ?>dashboard/" class="action-btn" style="display:inline-flex;margin-top:12px;">Go to Dashboard</a>
                </div>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Review ID</th>
                            <th>Manuscript ID</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Submitted</th>
                            <th>Recommendation</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviews as $review): ?>
                        <tr<?php echo ($selected_review && ($selected_review['review_id'] ?? '') === ($review['review_id'] ?? '')) ? ' style="background:rgba(212,175,55,0.08);"' : ''; ?>>
                            <td><?php echo e($review['review_id'] ?? ''); ?></td>
                            <td><?php echo e($review['ms_code'] ?? ''); ?></td>
                            <td><?php echo e(mb_strlen($review['title'] ?? '') > 50 ? mb_substr($review['title'], 0, 50) . '…' : ($review['title'] ?? '')); ?></td>
                            <td><?php echo e(ucfirst((string) ($review['article_type'] ?? ''))); ?></td>
                            <td>
                                <?php echo !empty($review['review_date'])
                                    ? e(date('M d, Y', strtotime($review['review_date'])))
                                    : '—'; ?>
                            </td>
                            <td>
                                <?php if (!empty($review['recommendation'])): ?>
                                <span class="peer-rec-badge <?php echo e($review['recommendation']); ?>" style="padding:5px 10px;font-size:11px;">
                                    <?php echo e(bjiks_review_recommendation_label($review['recommendation'])); ?>
                                </span>
                                <?php else: ?>
                                —
                                <?php endif; ?>
                            </td>
                            <td>
                                <a class="view-review-link" href="./?rid=<?php echo urlencode($review['review_id'] ?? ''); ?>">View Details</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="../../includes/assets/js/reviewer-layout.js"></script>
</body>
</html>
