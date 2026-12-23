<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    $mid = (int) ($_GET['manuscript_id'] ?? 0);
    header('Location: ../../frontend/evaluation/' . ($mid > 0 ? '?manuscript_id=' . $mid : ''));
    exit;
}

$manuscript_id = (int) ($_POST['manuscript_id'] ?? $_GET['manuscript_id'] ?? 0);
$redirect_eval = '../../frontend/evaluation/?manuscript_id=' . $manuscript_id;
$redirect_dash = '../../frontend/dashboard/';

$manuscript = ($conn instanceof mysqli && !$conn->connect_error && $manuscript_id > 0)
    ? bjiks_fetch_reviewer_manuscript($conn, $reviewer_id, $manuscript_id)
    : null;

if (!$manuscript) {
    http_response_code(403);
    exit('You are not authorized to review this manuscript.');
}

if (($manuscript['assignment_status'] ?? '') === 'completed') {
    header('Location: ' . $redirect_dash . '?review_submitted=1');
    exit;
}

$ethics_conflict = isset($_POST['ethics_conflict']) ? 1 : 0;
$ethics_expertise = isset($_POST['ethics_expertise']) ? 1 : 0;
$ethics_confidentiality = isset($_POST['ethics_confidentiality']) ? 1 : 0;
$ethics_objectivity = isset($_POST['ethics_objectivity']) ? 1 : 0;
$ethics_timeliness = isset($_POST['ethics_timeliness']) ? 1 : 0;

if (!$ethics_conflict || !$ethics_expertise || !$ethics_confidentiality || !$ethics_objectivity || !$ethics_timeliness) {
    $_SESSION['evaluation_error'] = 'Please confirm all ethics disclosures before submitting.';
    header('Location: ' . $redirect_eval);
    exit;
}

$editor_comments = (string) ($_POST['editor_comments'] ?? '');
$author_comments = (string) ($_POST['author_comments'] ?? '');
$recommendation = (string) ($_POST['recommendation'] ?? '');

if ($recommendation === '' || !in_array($recommendation, ['accept', 'minor', 'major', 'reject'], true)) {
    $_SESSION['evaluation_error'] = 'Please select a recommendation.';
    header('Location: ' . $redirect_eval);
    exit;
}

$review_id = 'REV-' . strtoupper(uniqid());
$insert_review = 'INSERT INTO reviews (
    review_id, manuscript_id, reviewer_id,
    ethics_conflict, ethics_expertise, ethics_confidentiality, ethics_objectivity, ethics_timeliness,
    editor_comments, author_comments, recommendation
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
$stmt = $conn->prepare($insert_review);
if (!$stmt) {
    $_SESSION['evaluation_error'] = 'Unable to submit review. Please try again.';
    header('Location: ' . $redirect_eval);
    exit;
}

$stmt->bind_param(
    'siiiiiissss',
    $review_id,
    $manuscript_id,
    $reviewer_id,
    $ethics_conflict,
    $ethics_expertise,
    $ethics_confidentiality,
    $ethics_objectivity,
    $ethics_timeliness,
    $editor_comments,
    $author_comments,
    $recommendation
);

if (!$stmt->execute()) {
    $_SESSION['evaluation_error'] = 'Error submitting review: ' . $stmt->error;
    $stmt->close();
    header('Location: ' . $redirect_eval);
    exit;
}
$stmt->close();

$update = $conn->prepare("UPDATE reviewer_assignments SET status = 'completed', response_date = NOW() WHERE manuscript_id = ? AND reviewer_id = ?");
if ($update) {
    $update->bind_param('ii', $manuscript_id, $reviewer_id);
    $update->execute();
    $update->close();
}

require_once dirname(__DIR__, 4) . '/admin/includes/manuscript-status.php';
if (function_exists('bjiks_update_manuscript_after_review')) {
    bjiks_update_manuscript_after_review($conn, $manuscript_id, $recommendation);
}

header('Location: ' . $redirect_dash . '?review_submitted=1');
exit;
