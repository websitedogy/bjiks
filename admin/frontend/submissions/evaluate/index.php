<?php
session_start();
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/submissions-data.php';
require_once __DIR__ . '/../../../includes/manuscript-status.php';
require_once __DIR__ . '/../../../includes/editorial-review.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

$manuscript_ref = trim((string) ($_GET['id'] ?? ''));
if ($manuscript_ref === '') {
    header('Location: ../list/?stage=all');
    exit;
}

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
        WHERE m.manuscript_id = ? OR CAST(m.id AS CHAR) = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $manuscript_ref, $manuscript_ref);
$stmt->execute();
$manuscript = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$manuscript) {
    header('Location: ../list/?stage=all');
    exit;
}

$evaluation_stmt = $conn->prepare("
    SELECT r.*
    FROM reviews r
    INNER JOIN reviewers rev ON rev.id = r.reviewer_id
    WHERE r.manuscript_id = ?
      AND (
          LOWER(TRIM(rev.email)) = 'editorial.board@bjiks.system'
          OR UPPER(TRIM(rev.user_id)) = 'BJIKS-EDITORIAL'
          OR LOWER(TRIM(rev.full_name)) = 'editorial board'
      )
    ORDER BY r.review_date DESC, r.id DESC
    LIMIT 1
");
$existing_evaluation = null;
if ($evaluation_stmt) {
    $evaluation_stmt->bind_param('i', $manuscript['id']);
    $evaluation_stmt->execute();
    $existing_evaluation = $evaluation_stmt->get_result()->fetch_assoc() ?: null;
    $evaluation_stmt->close();
}

$files = bjiks_manuscript_submission_files($manuscript);
$flash_error = $_SESSION['admin_error'] ?? null;
unset($_SESSION['admin_error']);
if (!is_string($flash_error)) {
    $flash_error = null;
}

$detail_href = '../detail/?id=' . rawurlencode((string) $manuscript['manuscript_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editorial Evaluation – BJIKS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/evaluate.css">
</head>
<body>
<?php include __DIR__ . '/../../../includes/navbar.php'; ?>
<?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="container">
        <a href="<?php echo e($detail_href); ?>" class="btn-back">
            <span class="material-icons">arrow_back</span>
            Back to Manuscript
        </a>

        <div class="page-head">
            <div>
                <h1><?php echo $existing_evaluation ? 'Edit Editorial Evaluation' : 'Editorial Evaluation'; ?></h1>
                <p><?php echo $existing_evaluation
                    ? 'Correct the submitted evaluation. Saving updates the author-facing comments and manuscript decision.'
                    : 'Submit the same peer-review evaluation as a reviewer — decision updates manuscript status immediately.'; ?></p>
            </div>
            <span class="ms-chip"><?php echo e($manuscript['manuscript_id']); ?></span>
        </div>

        <?php if (!empty($flash_error)): ?>
        <div class="flash error"><?php echo e($flash_error); ?></div>
        <?php endif; ?>

        <form method="POST" action="../../../backend/submissions/submit-evaluation.php" id="adminEvalForm" novalidate>
            <input type="hidden" name="manuscript_id" value="<?php echo (int) $manuscript['id']; ?>">
            <input type="hidden" name="manuscript_code" value="<?php echo e($manuscript['manuscript_id']); ?>">
            <input type="hidden" name="evaluation_id" value="<?php echo (int) ($existing_evaluation['id'] ?? 0); ?>">

            <div class="section-card">
                <div class="section-header">
                    <div class="section-num">1</div>
                    <div>
                        <h2>Ethics &amp; Conflict of Interest</h2>
                        <p>Required declarations before submitting the evaluation</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="ethics-list">
                        <label class="ethics-item" data-ethics>
                            <input type="checkbox" name="ethics_conflict" id="ethics_conflict" required <?php echo !empty($existing_evaluation['ethics_conflict']) ? 'checked' : ''; ?>>
                            <span><strong>No Conflict of Interest</strong> — evaluation is free of personal, professional, or financial bias.</span>
                        </label>
                        <label class="ethics-item" data-ethics>
                            <input type="checkbox" name="ethics_expertise" id="ethics_expertise" required <?php echo !empty($existing_evaluation['ethics_expertise']) ? 'checked' : ''; ?>>
                            <span><strong>Subject Expertise</strong> — editorial office has sufficient basis to decide on this manuscript.</span>
                        </label>
                        <label class="ethics-item" data-ethics>
                            <input type="checkbox" name="ethics_confidentiality" id="ethics_confidentiality" required <?php echo !empty($existing_evaluation['ethics_confidentiality']) ? 'checked' : ''; ?>>
                            <span><strong>Confidentiality</strong> — unpublished content will be handled confidentially.</span>
                        </label>
                        <label class="ethics-item" data-ethics>
                            <input type="checkbox" name="ethics_objectivity" id="ethics_objectivity" required <?php echo !empty($existing_evaluation['ethics_objectivity']) ? 'checked' : ''; ?>>
                            <span><strong>Objectivity</strong> — decision is based on scholarly merit and journal standards.</span>
                        </label>
                        <label class="ethics-item" data-ethics>
                            <input type="checkbox" name="ethics_timeliness" id="ethics_timeliness" required <?php echo !empty($existing_evaluation['ethics_timeliness']) ? 'checked' : ''; ?>>
                            <span><strong>Timeliness</strong> — this evaluation is submitted as an official editorial action.</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <div class="section-num">2</div>
                    <div>
                        <h2>Manuscript Summary</h2>
                        <p>Admin view — author identity is visible</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="summary-label">Manuscript ID</div>
                            <div class="summary-value"><?php echo e($manuscript['manuscript_id']); ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-label">Article Type</div>
                            <div class="summary-value"><?php echo e(ucfirst((string) ($manuscript['article_type'] ?? '—'))); ?></div>
                        </div>
                        <div class="summary-item full">
                            <div class="summary-label">Title</div>
                            <div class="summary-value"><?php echo e($manuscript['title']); ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-label">Author</div>
                            <div class="summary-value"><?php echo e($manuscript['author_name'] ?? '—'); ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-label">Author Email</div>
                            <div class="summary-value"><?php echo e($manuscript['author_email'] ?? '—'); ?></div>
                        </div>
                    </div>
                    <div class="summary-label">Abstract</div>
                    <div class="abstract-box"><?php echo nl2br(e($manuscript['abstract'] ?? 'No abstract provided.')); ?></div>
                    <?php if (!empty($files)): ?>
                    <div class="file-links">
                        <?php foreach ($files as $file): ?>
                        <a class="download-btn" href="<?php echo e($file['url']); ?>" target="_blank" rel="noopener">
                            <span class="material-icons">download</span>
                            <?php echo e($file['label']); ?><?php echo $file['ext'] !== '' ? ' (' . e($file['ext']) . ')' : ''; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <div class="section-num">3</div>
                    <div>
                        <h2>Reviewer Feedback</h2>
                        <p>Internal notes and comments shared with the author</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="feedback-group">
                        <label class="feedback-label" for="editor_comments">Editor Board Comments</label>
                        <p class="feedback-hint"><span class="material-icons">lock</span> Private — visible only in admin</p>
                        <textarea name="editor_comments" id="editor_comments" class="wysiwyg-source" placeholder="Confidential editorial notes..."><?php echo e($existing_evaluation['editor_comments'] ?? ''); ?></textarea>
                        <div id="editor_comments_wysiwyg" class="wysiwyg-editor"></div>
                    </div>
                    <div class="feedback-group">
                        <label class="feedback-label" for="author_comments">Comments for the Author *</label>
                        <p class="feedback-hint"><span class="material-icons">person_off</span> Shared with the author (identity shown as Editorial Board / Peer Reviewer)</p>
                        <textarea name="author_comments" id="author_comments" class="wysiwyg-source" required placeholder="Constructive feedback for the author..."><?php echo e($existing_evaluation['author_comments'] ?? ''); ?></textarea>
                        <div id="author_comments_wysiwyg" class="wysiwyg-editor"></div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <div class="section-num">4</div>
                    <div>
                        <h2>Editorial Recommendation</h2>
                        <p>Select the final decision for this manuscript</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="rec-grid">
                        <label class="rec-option" data-rec>
                            <input type="radio" name="recommendation" value="accept" required <?php echo ($existing_evaluation['recommendation'] ?? '') === 'accept' ? 'checked' : ''; ?>>
                            <div class="rec-icon accept"><span class="material-icons">check_circle</span></div>
                            <div class="rec-text"><strong>Accept</strong><span>Ready for publication</span></div>
                        </label>
                        <label class="rec-option" data-rec>
                            <input type="radio" name="recommendation" value="minor" <?php echo ($existing_evaluation['recommendation'] ?? '') === 'minor' ? 'checked' : ''; ?>>
                            <div class="rec-icon minor"><span class="material-icons">edit_note</span></div>
                            <div class="rec-text"><strong>Minor Revision</strong><span>Small corrections needed</span></div>
                        </label>
                        <label class="rec-option" data-rec>
                            <input type="radio" name="recommendation" value="major" <?php echo ($existing_evaluation['recommendation'] ?? '') === 'major' ? 'checked' : ''; ?>>
                            <div class="rec-icon major"><span class="material-icons">construction</span></div>
                            <div class="rec-text"><strong>Major Revision</strong><span>Significant rework required</span></div>
                        </label>
                        <label class="rec-option" data-rec>
                            <input type="radio" name="recommendation" value="reject" <?php echo ($existing_evaluation['recommendation'] ?? '') === 'reject' ? 'checked' : ''; ?>>
                            <div class="rec-icon reject"><span class="material-icons">cancel</span></div>
                            <div class="rec-text"><strong>Reject</strong><span>Not suitable for BJIKS</span></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="submit-bar">
                <p>Ethics + recommendation required. Author comments will appear on the author manuscript page.</p>
                <button type="submit" class="submit-btn" id="submitBtn" disabled>
                    <span class="material-icons"><?php echo $existing_evaluation ? 'save' : 'send'; ?></span>
                    <?php echo $existing_evaluation ? 'Save Evaluation Changes' : 'Submit Editorial Evaluation'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script src="./assets/js/evaluate.js"></script>
</body>
</html>
