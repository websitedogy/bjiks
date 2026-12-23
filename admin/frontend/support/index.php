<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login/');
    exit;
}

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/support-data.php';

$type_filter = $_GET['type'] ?? 'all';
if (!in_array($type_filter, ['all', 'author', 'reviewer', 'contact'], true)) {
    $type_filter = 'all';
}

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$per_page = 15;

$detail = null;
$detail_type = $_GET['view'] ?? '';
$detail_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (in_array($detail_type, ['author', 'reviewer', 'contact'], true) && $detail_id > 0) {
    $detail = bjiks_fetch_support_request($conn, $detail_type, $detail_id);
}

$result = bjiks_fetch_support_requests($conn, $type_filter, $search, $page, $per_page);
$rows = $result['rows'];
$total = $result['total'];
$total_pages = max(1, (int) ceil($total / $per_page));
$author_total = 0;
$reviewer_total = 0;
$contact_total = 0;

if (bjiks_support_table_exists($conn, 'author_support_requests')) {
    $r = $conn->query('SELECT COUNT(*) AS c FROM author_support_requests');
    if ($r) {
        $author_total = (int) $r->fetch_assoc()['c'];
    }
}
if (bjiks_support_table_exists($conn, 'reviewer_support_requests')) {
    $r = $conn->query('SELECT COUNT(*) AS c FROM reviewer_support_requests');
    if ($r) {
        $reviewer_total = (int) $r->fetch_assoc()['c'];
    }
}
if (bjiks_support_table_exists($conn, 'contact_messages')) {
    $r = $conn->query('SELECT COUNT(*) AS c FROM contact_messages');
    if ($r) {
        $contact_total = (int) $r->fetch_assoc()['c'];
    }
}

function bjiks_support_list_url(array $params = []): string
{
    $base = array_merge([
        'type' => $_GET['type'] ?? 'all',
        'search' => $_GET['search'] ?? '',
        'page' => $_GET['page'] ?? 1,
    ], $params);

    foreach ($base as $key => $value) {
        if ($value === '' || $value === null || ($key === 'page' && (int) $value <= 1)) {
            unset($base[$key]);
        }
    }

    return '../support/' . ($base ? '?' . http_build_query($base) : '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Requests – BJIKS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/support.css">
</head>
<body>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="main-content">
        <div class="page-header">
            <div>
                <h1 class="page-title">
                    <span class="material-icons">support_agent</span>
                    Support Requests
                </h1>
                <p class="page-sub">Help &amp; Support messages from authors, reviewers, and the public Contact Us form.</p>
            </div>
        </div>

        <div class="stats-row">
            <a href="<?php echo e(bjiks_support_list_url(['type' => 'all', 'page' => 1])); ?>" class="stat-card<?php echo $type_filter === 'all' ? ' active' : ''; ?>">
                <div class="num"><?php echo (int) ($author_total + $reviewer_total + $contact_total); ?></div>
                <div class="label">All Requests</div>
            </a>
            <a href="<?php echo e(bjiks_support_list_url(['type' => 'author', 'page' => 1])); ?>" class="stat-card<?php echo $type_filter === 'author' ? ' active' : ''; ?>">
                <div class="num"><?php echo $author_total; ?></div>
                <div class="label">From Authors</div>
            </a>
            <a href="<?php echo e(bjiks_support_list_url(['type' => 'reviewer', 'page' => 1])); ?>" class="stat-card<?php echo $type_filter === 'reviewer' ? ' active' : ''; ?>">
                <div class="num"><?php echo $reviewer_total; ?></div>
                <div class="label">From Reviewers</div>
            </a>
            <a href="<?php echo e(bjiks_support_list_url(['type' => 'contact', 'page' => 1])); ?>" class="stat-card<?php echo $type_filter === 'contact' ? ' active' : ''; ?>">
                <div class="num"><?php echo $contact_total; ?></div>
                <div class="label">Contact Form</div>
            </a>
        </div>

        <?php if ($detail): ?>
        <div class="detail-card">
            <div class="detail-head">
                <h2><?php echo e($detail['subject']); ?></h2>
                <a href="<?php echo e(bjiks_support_list_url(['view' => null, 'id' => null])); ?>" class="btn-link">
                    <span class="material-icons" style="font-size:18px;">arrow_back</span>
                    Back to list
                </a>
            </div>
            <div class="detail-meta">
                <div class="meta-item">
                    <strong>From</strong>
                    <?php echo e($detail['person_name']); ?>
                    <div class="person-email"><?php echo e($detail['person_email']); ?></div>
                </div>
                <div class="meta-item">
                    <strong>Type</strong>
                    <?php echo e(bjiks_support_source_label($detail['source_type'])); ?>
                </div>
                <div class="meta-item">
                    <strong>Category</strong>
                    <?php echo e(bjiks_support_category_label($detail['source_type'], $detail['category'])); ?>
                </div>
                <div class="meta-item">
                    <strong>Submitted</strong>
                    <?php echo e(date('d M Y, h:i A', strtotime($detail['created_at']))); ?>
                </div>
            </div>
            <div class="detail-message"><?php echo e($detail['message']); ?></div>
            <div style="margin-top: 18px;">
                <a class="btn-mail" href="mailto:<?php echo e($detail['person_email']); ?>?subject=<?php echo rawurlencode('Re: ' . $detail['subject']); ?>">
                    <span class="material-icons" style="font-size:18px;">reply</span>
                    Reply by Email
                </a>
            </div>
        </div>
        <?php endif; ?>

        <form class="toolbar" method="GET" action="../support/">
            <input type="hidden" name="type" value="<?php echo e($type_filter); ?>">
            <div class="filter-tabs">
                <a href="<?php echo e(bjiks_support_list_url(['type' => 'all', 'page' => 1, 'search' => ''])); ?>" class="filter-tab<?php echo $type_filter === 'all' ? ' active' : ''; ?>">All</a>
                <a href="<?php echo e(bjiks_support_list_url(['type' => 'author', 'page' => 1, 'search' => ''])); ?>" class="filter-tab<?php echo $type_filter === 'author' ? ' active' : ''; ?>">Authors</a>
                <a href="<?php echo e(bjiks_support_list_url(['type' => 'reviewer', 'page' => 1, 'search' => ''])); ?>" class="filter-tab<?php echo $type_filter === 'reviewer' ? ' active' : ''; ?>">Reviewers</a>
                <a href="<?php echo e(bjiks_support_list_url(['type' => 'contact', 'page' => 1, 'search' => ''])); ?>" class="filter-tab<?php echo $type_filter === 'contact' ? ' active' : ''; ?>">Contact</a>
            </div>
            <div class="search-box">
                <span class="material-icons">search</span>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Search name, email, subject…">
            </div>
        </form>

        <div class="table-container">
            <div class="table-header">
                Showing <?php echo count($rows); ?> of <?php echo (int) $total; ?> request<?php echo $total === 1 ? '' : 's'; ?>
            </div>

            <?php if ($rows === []): ?>
            <div class="empty-state">
                <div><span class="material-icons">inbox</span></div>
                <p>No support requests yet. They will appear here when authors, reviewers, or website visitors submit a form.</p>
            </div>
            <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Subject</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo e(date('d M Y', strtotime($row['created_at']))); ?><br><span style="font-size:12px;color:#888;"><?php echo e(date('h:i A', strtotime($row['created_at']))); ?></span></td>
                        <td>
                            <div class="person-name"><?php echo e($row['person_name']); ?></div>
                            <div class="person-email"><?php echo e($row['person_email']); ?></div>
                        </td>
                        <td>
                            <span class="badge <?php
                                echo $row['source_type'] === 'reviewer' ? 'badge-reviewer'
                                    : ($row['source_type'] === 'contact' ? 'badge-contact' : 'badge-author');
                            ?>">
                                <?php echo e(bjiks_support_source_label($row['source_type'])); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-cat"><?php echo e(bjiks_support_category_label($row['source_type'], $row['category'])); ?></span>
                        </td>
                        <td class="subject-cell"><?php echo e($row['subject']); ?></td>
                        <td>
                            <a class="view-link" href="<?php echo e(bjiks_support_list_url(['view' => $row['source_type'], 'id' => (int) $row['id'], 'page' => $page])); ?>">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="<?php echo e(bjiks_support_list_url(['page' => $page - 1])); ?>">&laquo;</a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <?php if ($i === $page): ?>
                    <span class="current"><?php echo $i; ?></span>
                    <?php else: ?>
                    <a href="<?php echo e(bjiks_support_list_url(['page' => $i])); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <a href="<?php echo e(bjiks_support_list_url(['page' => $page + 1])); ?>">&raquo;</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>



<script src="./assets/js/support.js"></script>
</body>
</html>
