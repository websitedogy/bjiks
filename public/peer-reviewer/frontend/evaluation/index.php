<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

$manuscript_id = isset($_GET['manuscript_id']) ? (int) $_GET['manuscript_id'] : 0;
$manuscript = ($conn instanceof mysqli && !$conn->connect_error && $manuscript_id > 0)
    ? bjiks_fetch_reviewer_manuscript($conn, $reviewer_id, $manuscript_id)
    : null;

if (!$manuscript) {
    http_response_code(403);
    die('You are not authorized to review this manuscript.');
}

$already_completed = (($manuscript['assignment_status'] ?? '') === 'completed');

$deadline_raw = $manuscript['deadline'] ?? null;
$deadline_display = 'Not specified';
$deadline_overdue = false;
if (!empty($deadline_raw)) {
    $deadline_ts = strtotime($deadline_raw);
    if ($deadline_ts) {
        $deadline_display = date('d M Y', $deadline_ts);
        $deadline_overdue = ($deadline_ts < time() && !$already_completed);
    }
}

$review_file = $manuscript['manuscript_file'] ?: ($manuscript['title_file'] ?? '');
$review_ext = $review_file ? strtolower(pathinfo($review_file, PATHINFO_EXTENSION)) : '';
$download_label = ($review_ext === 'pdf') ? 'Download PDF for Review' : 'Download Manuscript for Review';

$error = '';
if (!empty($_SESSION['evaluation_error'])) {
    $error = (string) $_SESSION['evaluation_error'];
    unset($_SESSION['evaluation_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peer Review Evaluation – BJIKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../../includes/assets/css/reviewer-layout.css">
    <link rel="stylesheet" href="./assets/css/evaluation.css">
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h1>BJIKS</h1>
            <span>Reviewer Portal</span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <a href="<?php echo e($frontend_base); ?>dashboard/" class="nav-item">
                    <span class="material-icons">dashboard</span>
                    Dashboard
                </a>
                <a href="./?manuscript_id=<?php echo (int) $manuscript_id; ?>" class="nav-item active">
                    <span class="material-icons">rate_review</span>
                    Evaluation
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Resources</div>
                <a href="../../../pages/submission-guidelines/" class="nav-item">
                    <span class="material-icons">menu_book</span>
                    Guidelines
                </a>
                <a href="../../../pages/reviewer-portal/" class="nav-item">
                    <span class="material-icons">info</span>
                    Peer Review Process
                </a>
            </div>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($reviewer_name, 0, 1)); ?></div>
                <div class="user-details">
                    <h4><?php echo e($reviewer_name); ?></h4>
                    <p>Reviewer</p>
                </div>
            </div>
            <a href="<?php echo e($reviewer_logout_href); ?>" class="logout-btn">
                <span class="material-icons" style="vertical-align: middle; margin-right: 6px; font-size: 16px;">logout</span>
                Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <nav class="navbar">
            <div class="navbar-left">
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle menu">
                    <span class="material-icons">menu</span>
                </button>
                <div class="breadcrumb">
                    <a href="<?php echo e($frontend_base); ?>dashboard/">Dashboard</a> / <span>Evaluation</span>
                </div>
            </div>
            <div class="navbar-right">
                <a href="<?php echo e($frontend_base); ?>dashboard/" class="back-link">
                    <span class="material-icons">arrow_back</span>
                    <span class="back-text">Back to Dashboard</span>
                </a>
            </div>
        </nav>

        <div class="content-container">
            <div class="portal-banner">
                <div class="portal-banner-inner">
                    <div class="portal-eyebrow">
                        <span class="material-icons">verified</span>
                        Official Peer Review Form
                    </div>
                    <h2><?php echo e($manuscript['title']); ?></h2>
                    <p>Complete all sections below to submit your confidential evaluation to the Bharat Journal of Integrated Knowledge Systems editorial office.</p>
                    <div class="meta-chips">
                        <span class="meta-chip">
                            <span class="material-icons">tag</span>
                            <?php echo e($manuscript['manuscript_id']); ?>
                        </span>
                        <span class="meta-chip">
                            <span class="material-icons">category</span>
                            <?php echo e($manuscript['article_type'] ?? 'Research Article'); ?>
                        </span>
                        <span class="meta-chip<?php echo $deadline_overdue ? ' overdue' : ''; ?>">
                            <span class="material-icons">event</span>
                            Deadline: <?php echo e($deadline_display); ?>
                        </span>
                        <?php if ($already_completed): ?>
                        <span class="meta-chip completed">
                            <span class="material-icons">check_circle</span>
                            Review Submitted
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <span class="material-icons">error_outline</span>
                <span><?php echo e($error); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($already_completed): ?>
            <div class="alert alert-success">
                <span class="material-icons">check_circle</span>
                <span>You have already submitted your evaluation for this manuscript. No further action is required.</span>
            </div>
            <?php endif; ?>

            <?php if (!$already_completed): ?>
            <div class="progress-card" id="progressCard">
                <div class="progress-header">
                    <h3>Form Completion</h3>
                    <span id="progressLabel">0% complete</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <div class="progress-steps">
                    <div class="progress-step" id="stepEthics">Ethics</div>
                    <div class="progress-step" id="stepSummary">Manuscript</div>
                    <div class="progress-step" id="stepFeedback">Feedback</div>
                    <div class="progress-step" id="stepDecision">Decision</div>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e($backend_base); ?>evaluation/process.php" id="evaluationForm" novalidate>
                <input type="hidden" name="manuscript_id" value="<?php echo (int) $manuscript_id; ?>">
                <!-- Section 1: Ethics -->
                <div class="section-card" id="sectionEthics">
                    <div class="section-header">
                        <div class="section-num">1</div>
                        <div>
                            <h2>Ethics &amp; Conflict of Interest</h2>
                            <p>Required declarations before accessing the manuscript</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <p class="ethics-intro">As a BJIKS peer reviewer, you must affirm the following ethical standards. All items are mandatory.</p>
                        <div class="ethics-list">
                            <div class="ethics-item" data-ethics>
                                <input type="checkbox" name="ethics_conflict" id="ethics_conflict" <?php echo $already_completed ? 'disabled' : 'required'; ?> onchange="updateForm()">
                                <label for="ethics_conflict">
                                    <strong>No Conflict of Interest</strong>
                                    I declare no personal, professional, or financial connection to the author(s), nor any competing interest that would bias my evaluation.
                                </label>
                            </div>
                            <div class="ethics-item" data-ethics>
                                <input type="checkbox" name="ethics_expertise" id="ethics_expertise" <?php echo $already_completed ? 'disabled' : 'required'; ?> onchange="updateForm()">
                                <label for="ethics_expertise">
                                    <strong>Subject Expertise</strong>
                                    I possess the necessary subject-matter expertise to evaluate this manuscript, including relevant theories and methodological approaches.
                                </label>
                            </div>
                            <div class="ethics-item" data-ethics>
                                <input type="checkbox" name="ethics_confidentiality" id="ethics_confidentiality" <?php echo $already_completed ? 'disabled' : 'required'; ?> onchange="updateForm()">
                                <label for="ethics_confidentiality">
                                    <strong>Confidentiality</strong>
                                    I agree to maintain strict confidentiality and will not share, distribute, or use the unpublished data or ideas contained herein.
                                </label>
                            </div>
                            <div class="ethics-item" data-ethics>
                                <input type="checkbox" name="ethics_objectivity" id="ethics_objectivity" <?php echo $already_completed ? 'disabled' : 'required'; ?> onchange="updateForm()">
                                <label for="ethics_objectivity">
                                    <strong>Objectivity</strong>
                                    My evaluation is based solely on scholarly merit and methodological rigor, free from bias regarding identity, affiliation, or perspective.
                                </label>
                            </div>
                            <div class="ethics-item" data-ethics>
                                <input type="checkbox" name="ethics_timeliness" id="ethics_timeliness" <?php echo $already_completed ? 'disabled' : 'required'; ?> onchange="updateForm()">
                                <label for="ethics_timeliness">
                                    <strong>Timeliness</strong>
                                    I acknowledge that I am providing feedback in accordance with BJIKS standards of promptness and professional integrity.
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Manuscript Summary -->
                <div class="section-card" id="sectionSummary">
                    <div class="section-header">
                        <div class="section-num">2</div>
                        <div>
                            <h2>Manuscript Summary</h2>
                            <p>View-only — double-blind review protocol</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="blind-notice">
                            <span class="material-icons">visibility_off</span>
                            Author identity is concealed under BJIKS double-blind peer review policy.
                        </div>
                        <div class="summary-grid">
                            <div class="summary-item">
                                <div class="summary-label">Manuscript ID</div>
                                <div class="summary-value"><?php echo e($manuscript['manuscript_id']); ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Article Type</div>
                                <div class="summary-value"><?php echo e($manuscript['article_type'] ?? 'Research Article'); ?></div>
                            </div>
                            <div class="summary-item full">
                                <div class="summary-label">Title</div>
                                <div class="summary-value"><?php echo e($manuscript['title']); ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Author Names</div>
                                <div class="summary-value blinded">
                                    <span class="material-icons">lock</span>
                                    Hidden — Double-Blind
                                </div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-label">Affiliations</div>
                                <div class="summary-value blinded">
                                    <span class="material-icons">lock</span>
                                    Hidden — Double-Blind
                                </div>
                            </div>
                        </div>
                        <div class="summary-label">Abstract</div>
                        <div class="abstract-box"><?php echo nl2br(e($manuscript['abstract'] ?? 'No abstract provided.')); ?></div>
                        <?php if ($review_file): ?>
                        <a href="<?php echo e($backend_base); ?>download/manuscript.php?manuscript_id=<?php echo (int) $manuscript_id; ?>" class="download-btn" target="_blank" rel="noopener">
                            <span class="material-icons">download</span>
                            <?php echo e($download_label); ?>
                        </a>
                        <?php else: ?>
                        <p class="no-file-msg">No manuscript file has been uploaded yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Section 3: Feedback -->
                <div class="section-card" id="sectionFeedback">
                    <div class="section-header">
                        <div class="section-num">3</div>
                        <div>
                            <h2>Reviewer Feedback</h2>
                            <p>Confidential comments for the editor and constructive notes for the author</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="feedback-group">
                            <label class="feedback-label" for="editor_comments">Editor Board Comments</label>
                            <p class="feedback-hint">
                                <span class="material-icons">lock</span>
                                Private — visible only to the Editorial Board
                            </p>
                            <textarea name="editor_comments" id="editor_comments" class="<?php echo $already_completed ? '' : 'wysiwyg-source'; ?>" placeholder="Provide your confidential assessment, including any concerns about methodology, ethics, or suitability for publication..." <?php echo $already_completed ? 'disabled' : ''; ?> oninput="updateForm()"></textarea>
                            <?php if (!$already_completed): ?>
                            <div id="editor_comments_wysiwyg" class="wysiwyg-editor"></div>
                            <?php endif; ?>
                        </div>
                        <div class="feedback-group">
                            <label class="feedback-label" for="author_comments">Comments for the Author</label>
                            <p class="feedback-hint">
                                <span class="material-icons">person_off</span>
                                Blinded — your identity will not be disclosed to the author
                            </p>
                            <textarea name="author_comments" id="author_comments" class="<?php echo $already_completed ? '' : 'wysiwyg-source'; ?>" placeholder="Provide constructive, specific feedback to help the author improve the manuscript..." <?php echo $already_completed ? 'disabled' : ''; ?> oninput="updateForm()"></textarea>
                            <?php if (!$already_completed): ?>
                            <div id="author_comments_wysiwyg" class="wysiwyg-editor"></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Recommendation -->
                <div class="section-card" id="sectionDecision">
                    <div class="section-header">
                        <div class="section-num">4</div>
                        <div>
                            <h2>Editorial Recommendation</h2>
                            <p>Select your final decision for this manuscript</p>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="rec-grid">
                            <label class="rec-option" data-rec>
                                <input type="radio" name="recommendation" id="rec_accept" value="accept" <?php echo $already_completed ? 'disabled' : 'required'; ?> onchange="updateForm()">
                                <div class="rec-icon accept"><span class="material-icons">check_circle</span></div>
                                <div class="rec-text">
                                    <strong>Accept</strong>
                                    <span>The manuscript is ready for publication without further revision.</span>
                                </div>
                            </label>
                            <label class="rec-option" data-rec>
                                <input type="radio" name="recommendation" id="rec_minor" value="minor" onchange="updateForm()">
                                <div class="rec-icon minor"><span class="material-icons">edit_note</span></div>
                                <div class="rec-text">
                                    <strong>Minor Revision</strong>
                                    <span>Needs small corrections to text, formatting, or references.</span>
                                </div>
                            </label>
                            <label class="rec-option" data-rec>
                                <input type="radio" name="recommendation" id="rec_major" value="major" onchange="updateForm()">
                                <div class="rec-icon major"><span class="material-icons">construction</span></div>
                                <div class="rec-text">
                                    <strong>Major Revision</strong>
                                    <span>Requires significant rework and a second round of review.</span>
                                </div>
                            </label>
                            <label class="rec-option" data-rec>
                                <input type="radio" name="recommendation" id="rec_reject" value="reject" onchange="updateForm()">
                                <div class="rec-icon reject"><span class="material-icons">cancel</span></div>
                                <div class="rec-text">
                                    <strong>Reject</strong>
                                    <span>Not suitable for BJIKS or fundamentally flawed in scope or methodology.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!$already_completed): ?>
        <div class="submit-bar">
            <p class="submit-bar-text" id="submitHint">
                Complete <strong>ethics disclosures</strong> and select a <strong>recommendation</strong> to enable submission.
            </p>
            <button type="submit" form="evaluationForm" class="submit-btn" id="submitBtn" disabled>
                <span class="material-icons">send</span>
                Submit Evaluation
            </button>
        </div>
        <?php endif; ?>
    </main>

    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    
    <script src="../../includes/assets/js/reviewer-layout.js"></script>
    <script src="./assets/js/evaluation.js"></script>
</body>
</html>
