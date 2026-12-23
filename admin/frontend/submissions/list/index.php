<?php
if (!isset($stage_filter)) {
    $stage_filter = trim((string) ($_GET['stage'] ?? 'all'));
}
if (!isset($page_title)) {
    $mapTitle = [
        'all' => 'All Submissions',
        'new' => 'New Submissions',
        'awaiting' => 'Awaiting Review',
        'reviews_received' => 'Reviews Received',
        'decided' => 'Decided',
    ];
    $mapHeading = [
        'all' => 'All Manuscript Submissions',
        'new' => 'New Manuscript Submissions',
        'awaiting' => 'Manuscripts Awaiting Review',
        'reviews_received' => 'Manuscripts With Reviews Received',
        'decided' => 'Decided Manuscripts',
    ];
    $page_title = $mapTitle[$stage_filter] ?? 'Submissions';
    $page_heading = $mapHeading[$stage_filter] ?? 'Manuscript Submissions';
}
session_start();
require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/manuscript-status.php';
require_once dirname(__DIR__, 4) . '/public/includes/url-helpers.php';
require_once __DIR__ . '/../../../includes/submissions-data.php';
require_once __DIR__ . '/../../../includes/manuscript-delete.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

if (!isset($stage_filter, $page_title, $page_heading)) {
    http_response_code(500);
    echo 'Stage view configuration missing.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_manuscript') {
    $return_page = trim((string) ($_POST['return_page'] ?? './?stage=all'));
    if ($return_page === '' || str_contains($return_page, '://') || str_contains($return_page, '..')) {
        $return_page = './?stage=all';
    }

    if (!$conn instanceof mysqli) {
        $_SESSION['admin_error'] = 'Database connection not available.';
    } else {
        $result = bjiks_admin_delete_manuscript($conn, (int) ($_POST['manuscript_id'] ?? 0));
        if ($result['ok']) {
            $_SESSION['admin_success'] = $result['message'];
        } else {
            $_SESSION['admin_error'] = $result['message'];
        }
    }

    header('Location: ' . $return_page);
    exit;
}

bjiks_sync_completed_manuscript_statuses($conn);

$rows = bjiks_fetch_submission_rows($conn);
$dashboard_stats = bjiks_admin_dashboard_stats($rows);
$all_entries = bjiks_filter_submission_rows($rows, $stage_filter);

$page = max(1, (int) ($_GET['page'] ?? 1));
$per_page = 5;
$total_entries = count($all_entries);
$total_pages = max(1, (int) ceil($total_entries / $per_page));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;
$entries = array_slice($all_entries, $offset, $per_page);

$reviewers = bjiks_fetch_active_reviewers($conn);
$assignment_links = bjiks_fetch_assignment_share_links(
    $conn,
    array_map(static fn(array $entry): int => (int) ($entry['manuscript']['id'] ?? 0), $entries)
);

$assign_success_message = null;
if (isset($_GET['success']) && $_GET['success'] === 'assigned' && !empty($_SESSION['reviewer_assign_success'])) {
    $assign_info = $_SESSION['reviewer_assign_success'];
    unset($_SESSION['reviewer_assign_success']);
    if (is_array($assign_info)) {
        require_once dirname(__DIR__, 4) . '/public/includes/url-helpers.php';
        $reviewer_name = trim((string) ($assign_info['reviewer_name'] ?? 'Reviewer'));
        $manuscript_code = trim((string) ($assign_info['manuscript_code'] ?? 'manuscript'));
        $deadline = trim((string) ($assign_info['deadline'] ?? ''));
        $ms_internal_id = (int) ($assign_info['manuscript_internal_id'] ?? 0);
        $assign_success_message = $reviewer_name . ' assigned to ' . $manuscript_code;
        if ($deadline !== '') {
            $assign_success_message .= ' (deadline: ' . $deadline . ')';
        }
        $assign_success_message .= '.';
        if ($ms_internal_id > 0) {
            $assign_success_message .= ' Reviewer link: ' . bjiks_reviewer_assignment_share_url($ms_internal_id);
        }
    } elseif (is_string($assign_info) && $assign_info !== '') {
        $assign_success_message = $assign_info;
    }
}

$flash_success = $_SESSION['admin_success'] ?? $assign_success_message;
$flash_error = $_SESSION['admin_error'] ?? ($_SESSION['reviewer_assign_error'] ?? null);
unset($_SESSION['admin_success'], $_SESSION['admin_error'], $_SESSION['reviewer_assign_error']);
if (!is_string($flash_success)) {
    $flash_success = null;
}
if (!is_string($flash_error)) {
    $flash_error = null;
}

$current_list_page = './?stage=' . rawurlencode($stage_filter) . '&page=' . $page;
$submissions_page_url = static function (int $p) use ($stage_filter): string {
    return './?' . http_build_query(['stage' => $stage_filter, 'page' => $p]);
};

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> – BJIKS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/submissions-list.css">
</head>
<body>
<?php include __DIR__ . '/../../../includes/navbar.php'; ?>
<?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="container">
        <div class="toolbar">
            <h1><?php echo e($page_heading); ?></h1>
            <div class="toolbar-actions">
                <a class="btn" href="../dashboard/"><span class="material-icons" style="font-size:16px;">grid_view</span>Stats Dashboard</a>
                <a class="btn primary" href="./?stage=all"><span class="material-icons" style="font-size:16px;">list</span>All Submissions</a>
            </div>
        </div>

        <div class="cards">
            <div class="card"><strong><?php echo $dashboard_stats['total']; ?></strong>Total</div>
            <div class="card"><strong><?php echo $dashboard_stats['new_submission']; ?></strong>New</div>
            <div class="card"><strong><?php echo $dashboard_stats['awaiting_review']; ?></strong>Awaiting</div>
            <div class="card"><strong><?php echo $dashboard_stats['reviews_received']; ?></strong>Reviews</div>
            <div class="card"><strong><?php echo $dashboard_stats['decided']; ?></strong>Decided</div>
        </div>

        <?php if (!empty($flash_success)): ?>
        <div class="flash success"><?php echo e($flash_success); ?></div>
        <?php endif; ?>
        <?php if (!empty($flash_error)): ?>
        <div class="flash error"><?php echo e($flash_error); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Manuscript ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Submitted</th>
                        <th>Files</th>
                        <th>Stage</th>
                        <th>Reviewer Link</th>
                        <th>Actions</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $entry):
                        $m = $entry['manuscript'];
                        $stage = $entry['stage'];
                        $files = bjiks_manuscript_submission_files($m);
                        $reviewer_links = $assignment_links[(int) $m['id']] ?? [];
                    ?>
                    <tr>
                        <td><?php echo e($m['manuscript_id']); ?></td>
                        <td><?php echo e(mb_strlen($m['title']) > 70 ? mb_substr($m['title'], 0, 70) . '...' : $m['title']); ?></td>
                        <td><?php echo e($m['author_name']); ?></td>
                        <td><?php echo e(date('M d, Y', strtotime($m['submission_date']))); ?></td>
                        <td>
                            <?php if (empty($files)): ?>
                                <span class="file-empty">No files</span>
                            <?php else: ?>
                                <div class="file-links">
                                    <?php foreach ($files as $file): ?>
                                    <a class="file-link" href="<?php echo e($file['url']); ?>" target="_blank" rel="noopener" title="<?php echo e($file['label']); ?>">
                                        <span class="material-icons">description</span>
                                        <?php echo e($file['label']); ?>
                                        <?php if ($file['ext'] !== ''): ?>
                                        <span class="file-ext">(<?php echo e($file['ext']); ?>)</span>
                                        <?php endif; ?>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo e($stage['class']); ?>"><?php echo e($stage['label']); ?></span>
                            <?php if (!empty($stage['recommendation'])): ?>
                                <div style="margin-top:4px;">
                                    <span class="status-badge status-<?php echo e($stage['recommendation']); ?>"><?php echo e(bjiks_review_label_short($stage['recommendation'])); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="hint"><?php echo e($stage['hint']); ?></div>
                        </td>
                        <td>
                            <?php if (empty($reviewer_links)): ?>
                                <span class="link-empty">No reviewer assigned</span>
                            <?php else: ?>
                                <div class="reviewer-links">
                                    <?php foreach ($reviewer_links as $link): ?>
                                    <div class="reviewer-link-row">
                                        <div class="reviewer-link-meta">
                                            <span class="reviewer-link-name" title="<?php echo e($link['name']); ?>">
                                                <?php echo e($link['name']); ?>
                                            </span>
                                            <span class="reviewer-link-status"><?php echo e(ucfirst($link['status'] ?: 'pending')); ?></span>
                                        </div>
                                        <div class="reviewer-link-actions">
                                            <button type="button"
                                                    class="btn-copy-link"
                                                    title="Copy reviewer assignment link"
                                                    aria-label="Copy reviewer assignment link for <?php echo e($link['name']); ?>"
                                                    data-copy-url="<?php echo e($link['url']); ?>">
                                                <span class="material-icons">content_copy</span>
                                            </button>
                                            <form method="POST"
                                                  action="../../../backend/submissions/unassign-reviewer.php"
                                                  class="unassign-form"
                                                  onsubmit="return confirm('Remove reviewer <?php echo htmlspecialchars($link['name'], ENT_QUOTES, 'UTF-8'); ?> from this manuscript? Any review they submitted for it will also be deleted. You can assign another reviewer after.');">
                                                <input type="hidden" name="assignment_id" value="<?php echo (int) $link['assignment_id']; ?>">
                                                <input type="hidden" name="redirect_kind" value="list">
                                                <input type="hidden" name="stage" value="<?php echo e($stage_filter); ?>">
                                                <button type="submit" class="btn-unassign" title="Remove reviewer" aria-label="Remove <?php echo e($link['name']); ?>">
                                                    <span class="material-icons">person_remove</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="actions-col">
                                <a class="btn primary" href="../detail/?id=<?php echo urlencode($m['manuscript_id']); ?>">View</a>
                                <?php if (in_array($stage['class'], ['submitted', 'awaiting_review', 'reviews_partial'], true) || !empty($reviewer_links)): ?>
                                    <button type="button" class="btn gold" onclick="openAssignModal(<?php echo (int) $m['id']; ?>)">Assign</button>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="<?php echo e($current_list_page); ?>"
                                  onsubmit="return confirm('Delete manuscript <?php echo htmlspecialchars($m['manuscript_id'], ENT_QUOTES, 'UTF-8'); ?>? Related reviews, assignments, and uploaded files will also be removed. This cannot be undone.');">
                                <input type="hidden" name="action" value="delete_manuscript">
                                <input type="hidden" name="manuscript_id" value="<?php echo (int) $m['id']; ?>">
                                <input type="hidden" name="return_page" value="<?php echo e($current_list_page); ?>">
                                <button type="submit" class="btn danger">
                                    <span class="material-icons" style="font-size:16px;">delete</span>
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($entries)): ?>
                    <tr><td colspan="9" class="empty">No submissions found in this page.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($total_entries > 0): ?>
        <div class="pagination">
            <div class="pagination-info">
                Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $per_page, $total_entries); ?> of <?php echo $total_entries; ?> submissions
            </div>
            <div class="pagination-links">
                <?php if ($page > 1): ?>
                <a href="<?php echo e($submissions_page_url($page - 1)); ?>">
                    <span class="material-icons" style="font-size:16px;vertical-align:middle;">chevron_left</span>
                </a>
                <?php else: ?>
                <span class="disabled"><span class="material-icons" style="font-size:16px;vertical-align:middle;">chevron_left</span></span>
                <?php endif; ?>

                <?php
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                for ($i = $start_page; $i <= $end_page; $i++):
                ?>
                    <?php if ($i === $page): ?>
                    <span class="current"><?php echo $i; ?></span>
                    <?php else: ?>
                    <a href="<?php echo e($submissions_page_url($i)); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <a href="<?php echo e($submissions_page_url($page + 1)); ?>">
                    <span class="material-icons" style="font-size:16px;vertical-align:middle;">chevron_right</span>
                </a>
                <?php else: ?>
                <span class="disabled"><span class="material-icons" style="font-size:16px;vertical-align:middle;">chevron_right</span></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal" id="assignModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Assign Reviewer</h3>
            <button class="close-btn" onclick="closeAssignModal()">&times;</button>
        </div>
        <form action="../../../backend/submissions/assign-reviewer.php" method="POST">
            <input type="hidden" id="manuscriptId" name="manuscript_id">
            <div class="form-group">
                <label for="reviewer">Select Reviewer</label>
                <select id="reviewer" name="reviewer_id" required>
                    <option value="">-- Choose a reviewer --</option>
                    <?php foreach ($reviewers as $reviewer): ?>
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
            <button type="submit" class="btn gold" style="width:100%;justify-content:center;">Assign Reviewer</button>
        </form>
    </div>
</div>



<script src="../../../includes/assets/js/table-pan.js"></script>
<script src="./assets/js/submissions-list.js"></script>
</body>
</html>
