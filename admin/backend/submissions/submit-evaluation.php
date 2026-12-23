<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/editorial-review.php';
require_once __DIR__ . '/../../includes/submissions-data.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../frontend/login/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/submissions/list/?stage=all');
    exit;
}

$manuscript_db_id = (int) ($_POST['manuscript_id'] ?? 0);
$manuscript_code = trim((string) ($_POST['manuscript_code'] ?? ''));
$detail_url = $manuscript_code !== ''
    ? '../../frontend/submissions/detail/?id=' . rawurlencode($manuscript_code)
    : '../../frontend/submissions/list/?stage=all';
$eval_url = '../../frontend/submissions/evaluate/?id=' . rawurlencode($manuscript_code !== '' ? $manuscript_code : (string) $manuscript_db_id);

function bjiks_admin_eval_redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['admin_error'] = 'Database connection failed.';
    bjiks_admin_eval_redirect($detail_url);
}

if ($manuscript_db_id <= 0 && $manuscript_code !== '') {
    $lookup = $conn->prepare('SELECT id, manuscript_id FROM manuscripts WHERE manuscript_id = ? LIMIT 1');
    if ($lookup) {
        $lookup->bind_param('s', $manuscript_code);
        $lookup->execute();
        $row = $lookup->get_result()->fetch_assoc();
        $lookup->close();
        if ($row) {
            $manuscript_db_id = (int) $row['id'];
            $manuscript_code = (string) $row['manuscript_id'];
            $detail_url = '../../frontend/submissions/detail/?id=' . rawurlencode($manuscript_code);
            $eval_url = '../../frontend/submissions/evaluate/?id=' . rawurlencode($manuscript_code);
        }
    }
}

if ($manuscript_db_id <= 0) {
    $_SESSION['admin_error'] = 'Invalid manuscript.';
    bjiks_admin_eval_redirect('../../frontend/submissions/list/?stage=all');
}

$ethics_conflict = isset($_POST['ethics_conflict']) ? 1 : 0;
$ethics_expertise = isset($_POST['ethics_expertise']) ? 1 : 0;
$ethics_confidentiality = isset($_POST['ethics_confidentiality']) ? 1 : 0;
$ethics_objectivity = isset($_POST['ethics_objectivity']) ? 1 : 0;
$ethics_timeliness = isset($_POST['ethics_timeliness']) ? 1 : 0;

if (!$ethics_conflict || !$ethics_expertise || !$ethics_confidentiality || !$ethics_objectivity || !$ethics_timeliness) {
    $_SESSION['admin_error'] = 'Please confirm all ethics disclosures before submitting.';
    bjiks_admin_eval_redirect($eval_url);
}

$editor_comments = trim((string) ($_POST['editor_comments'] ?? ''));
$author_comments = trim((string) ($_POST['author_comments'] ?? ''));
$recommendation = trim((string) ($_POST['recommendation'] ?? ''));
$evaluation_id = (int) ($_POST['evaluation_id'] ?? 0);

if ($recommendation === '' || !in_array($recommendation, ['accept', 'minor', 'major', 'reject'], true)) {
    $_SESSION['admin_error'] = 'Please select an editorial recommendation.';
    bjiks_admin_eval_redirect($eval_url);
}

if ($author_comments === '') {
    $_SESSION['admin_error'] = 'Please provide comments for the author.';
    bjiks_admin_eval_redirect($eval_url);
}

$editorial_reviewer_id = bjiks_ensure_editorial_board_reviewer($conn);
if ($editorial_reviewer_id <= 0) {
    $_SESSION['admin_error'] = 'Could not prepare editorial reviewer account.';
    bjiks_admin_eval_redirect($eval_url);
}

if ($evaluation_id > 0) {
    $existing = $conn->prepare("
        SELECT r.id
        FROM reviews r
        INNER JOIN reviewers rev ON rev.id = r.reviewer_id
        WHERE r.id = ? AND r.manuscript_id = ?
          AND (
              LOWER(TRIM(rev.email)) = 'editorial.board@bjiks.system'
              OR UPPER(TRIM(rev.user_id)) = 'BJIKS-EDITORIAL'
              OR LOWER(TRIM(rev.full_name)) = 'editorial board'
          )
        LIMIT 1
    ");
    if (!$existing) {
        $_SESSION['admin_error'] = 'Unable to verify the editorial evaluation.';
        bjiks_admin_eval_redirect($eval_url);
    }
    $existing->bind_param('ii', $evaluation_id, $manuscript_db_id);
    $existing->execute();
    $valid_evaluation = $existing->get_result()->fetch_assoc();
    $existing->close();

    if (!$valid_evaluation) {
        $_SESSION['admin_error'] = 'The editorial evaluation could not be found for this manuscript.';
        bjiks_admin_eval_redirect($eval_url);
    }

    $stmt = $conn->prepare('UPDATE reviews SET
        ethics_conflict = ?, ethics_expertise = ?, ethics_confidentiality = ?,
        ethics_objectivity = ?, ethics_timeliness = ?, editor_comments = ?,
        author_comments = ?, recommendation = ?
        WHERE id = ?');
} else {
    $review_id = 'EDREV-' . strtoupper(uniqid());
    $stmt = $conn->prepare('INSERT INTO reviews (
        review_id, manuscript_id, reviewer_id,
        ethics_conflict, ethics_expertise, ethics_confidentiality, ethics_objectivity, ethics_timeliness,
        editor_comments, author_comments, recommendation
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
}

if (!$stmt) {
    $_SESSION['admin_error'] = 'Unable to save evaluation.';
    bjiks_admin_eval_redirect($eval_url);
}

if ($evaluation_id > 0) {
    $stmt->bind_param(
        'iiiiisssi',
        $ethics_conflict,
        $ethics_expertise,
        $ethics_confidentiality,
        $ethics_objectivity,
        $ethics_timeliness,
        $editor_comments,
        $author_comments,
        $recommendation,
        $evaluation_id
    );
} else {
    $stmt->bind_param(
        'siiiiiiisss',
        $review_id,
        $manuscript_db_id,
        $editorial_reviewer_id,
        $ethics_conflict,
        $ethics_expertise,
        $ethics_confidentiality,
        $ethics_objectivity,
        $ethics_timeliness,
        $editor_comments,
        $author_comments,
        $recommendation
    );
}

if (!$stmt->execute()) {
    $err = $stmt->error;
    $stmt->close();
    $_SESSION['admin_error'] = 'Error submitting evaluation: ' . $err;
    bjiks_admin_eval_redirect($eval_url);
}
$stmt->close();

bjiks_apply_editorial_decision($conn, $manuscript_db_id, $recommendation);

$label = bjiks_review_label_short($recommendation);
$_SESSION['admin_success'] = 'Editorial evaluation submitted' . ($label !== '' ? ' (' . $label . ')' : '') . '. Manuscript status updated. Author can see the author comments.';
if ($evaluation_id > 0) {
    $_SESSION['admin_success'] = 'Editorial evaluation updated' . ($label !== '' ? ' (' . $label . ')' : '') . '. Manuscript status updated. Author can see the updated comments.';
}
bjiks_admin_eval_redirect($detail_url . '#reviews');
