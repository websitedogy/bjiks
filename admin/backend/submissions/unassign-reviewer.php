<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';

$frontend_base = '../../frontend/';
$login_url = $frontend_base . 'login/';
$default_list = $frontend_base . 'submissions/list/?stage=all';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . $login_url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $default_list);
    exit;
}

$redirect_to = $default_list;
$redirect_kind = trim((string) ($_POST['redirect_kind'] ?? ''));
$manuscript_code = trim((string) ($_POST['manuscript_code'] ?? ''));
$stage = trim((string) ($_POST['stage'] ?? 'all'));
$allowed_stages = ['all', 'new', 'awaiting', 'reviews_received', 'decided'];
if (!in_array($stage, $allowed_stages, true)) {
    $stage = 'all';
}

if ($redirect_kind === 'detail' && $manuscript_code !== '') {
    $redirect_to = $frontend_base . 'submissions/detail/?id=' . rawurlencode($manuscript_code);
} elseif ($redirect_kind === 'list') {
    $redirect_to = $frontend_base . 'submissions/list/?stage=' . rawurlencode($stage);
} elseif (!empty($_SERVER['HTTP_REFERER'])) {
    $ref = parse_url((string) $_SERVER['HTTP_REFERER']);
    $path = str_replace('\\', '/', (string) ($ref['path'] ?? ''));
    $query = [];
    if (!empty($ref['query'])) {
        parse_str((string) $ref['query'], $query);
    }

    if (str_contains($path, '/submissions/detail')) {
        $ms = trim((string) ($query['id'] ?? $manuscript_code));
        $redirect_to = $ms !== ''
            ? $frontend_base . 'submissions/detail/?id=' . rawurlencode($ms)
            : $frontend_base . 'submissions/list/?stage=all';
    } elseif (str_contains($path, '/submissions/list')) {
        $stage = (string) ($query['stage'] ?? $stage);
        if (!in_array($stage, $allowed_stages, true)) {
            $stage = 'all';
        }
        $redirect_to = $frontend_base . 'submissions/list/?stage=' . rawurlencode($stage);
    } elseif (str_contains($path, '/submissions/dashboard')) {
        $redirect_to = $frontend_base . 'submissions/dashboard/';
    }
}

function bjiks_unassign_redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

$assignment_id = (int) ($_POST['assignment_id'] ?? 0);
$manuscript_id = (int) ($_POST['manuscript_id'] ?? 0);
$reviewer_id = (int) ($_POST['reviewer_id'] ?? 0);

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['admin_error'] = 'Database connection failed.';
    bjiks_unassign_redirect($redirect_to);
}

// Resolve assignment row
$assignment = null;
if ($assignment_id > 0) {
    $stmt = $conn->prepare("
        SELECT ra.id, ra.manuscript_id, ra.reviewer_id, ra.status,
               rev.full_name AS reviewer_name, m.manuscript_id AS ms_code
        FROM reviewer_assignments ra
        LEFT JOIN reviewers rev ON rev.id = ra.reviewer_id
        LEFT JOIN manuscripts m ON m.id = ra.manuscript_id
        WHERE ra.id = ?
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('i', $assignment_id);
        $stmt->execute();
        $assignment = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
} elseif ($manuscript_id > 0 && $reviewer_id > 0) {
    $stmt = $conn->prepare("
        SELECT ra.id, ra.manuscript_id, ra.reviewer_id, ra.status,
               rev.full_name AS reviewer_name, m.manuscript_id AS ms_code
        FROM reviewer_assignments ra
        LEFT JOIN reviewers rev ON rev.id = ra.reviewer_id
        LEFT JOIN manuscripts m ON m.id = ra.manuscript_id
        WHERE ra.manuscript_id = ? AND ra.reviewer_id = ?
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('ii', $manuscript_id, $reviewer_id);
        $stmt->execute();
        $assignment = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

if (!$assignment) {
    $_SESSION['admin_error'] = 'Assignment not found.';
    bjiks_unassign_redirect($redirect_to);
}

$assignment_id = (int) $assignment['id'];
$manuscript_id = (int) $assignment['manuscript_id'];
$reviewer_id = (int) $assignment['reviewer_id'];
$reviewer_name = trim((string) ($assignment['reviewer_name'] ?? 'Reviewer'));
$ms_code = trim((string) ($assignment['ms_code'] ?? ''));

$conn->begin_transaction();

try {
    // Remove any review submitted by this reviewer for this manuscript
    $del_reviews = $conn->prepare('DELETE FROM reviews WHERE manuscript_id = ? AND reviewer_id = ?');
    if ($del_reviews) {
        $del_reviews->bind_param('ii', $manuscript_id, $reviewer_id);
        if (!$del_reviews->execute()) {
            throw new RuntimeException('Could not remove related reviews.');
        }
        $del_reviews->close();
    }

    $del_assign = $conn->prepare('DELETE FROM reviewer_assignments WHERE id = ? LIMIT 1');
    if (!$del_assign) {
        throw new RuntimeException('Could not prepare assignment removal.');
    }
    $del_assign->bind_param('i', $assignment_id);
    if (!$del_assign->execute() || $del_assign->affected_rows < 1) {
        $del_assign->close();
        throw new RuntimeException('Could not remove assignment.');
    }
    $del_assign->close();

    // Reset manuscript status if no assignments remain
    $count_stmt = $conn->prepare('SELECT COUNT(*) AS c FROM reviewer_assignments WHERE manuscript_id = ?');
    $remaining = 0;
    if ($count_stmt) {
        $count_stmt->bind_param('i', $manuscript_id);
        $count_stmt->execute();
        $remaining = (int) ($count_stmt->get_result()->fetch_assoc()['c'] ?? 0);
        $count_stmt->close();
    }

    if ($remaining === 0) {
        $status_stmt = $conn->prepare("UPDATE manuscripts SET status = 'submitted' WHERE id = ? AND status IN ('under_review', 'submitted')");
        if ($status_stmt) {
            $status_stmt->bind_param('i', $manuscript_id);
            $status_stmt->execute();
            $status_stmt->close();
        }
    }

    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    $_SESSION['admin_error'] = 'Failed to remove reviewer: ' . $e->getMessage();
    bjiks_unassign_redirect($redirect_to);
}

$label = $reviewer_name !== '' ? $reviewer_name : 'Reviewer';
$where = $ms_code !== '' ? ' from ' . $ms_code : '';
$_SESSION['admin_success'] = $label . ' was removed' . $where . '. You can assign another reviewer now.';
bjiks_unassign_redirect($redirect_to);
