<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_destroy();
    header('Location: ../../login/');
    exit;
}

require_once __DIR__ . '/../../../includes/db.php';

$stats = [
    'total' => 0,
    'new_submission' => 0,
    'awaiting_review' => 0,
    'reviews_received' => 0,
    'decided' => 0,
];

if ($conn instanceof mysqli && !$conn->connect_error) {
    $statusFile = __DIR__ . '/../../../includes/manuscript-status.php';
    $dataFile = __DIR__ . '/../../../includes/submissions-data.php';

    if (is_file($statusFile)) {
        require_once $statusFile;
    }
    if (is_file($dataFile)) {
        require_once $dataFile;
    }

    try {
        if (function_exists('bjiks_sync_completed_manuscript_statuses')) {
            bjiks_sync_completed_manuscript_statuses($conn);
        }
        if (function_exists('bjiks_fetch_submission_rows') && function_exists('bjiks_admin_dashboard_stats')) {
            $rows = bjiks_fetch_submission_rows($conn);
            $stats = bjiks_admin_dashboard_stats($rows);
        }
    } catch (Throwable $e) {
        error_log('Submissions dashboard error: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submissions Dashboard – BJIKS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/submissions-dashboard.css">
</head>
<body>
<?php include __DIR__ . '/../../../includes/navbar.php'; ?>
<?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

<div class="main-wrapper">
    <div class="container">
        <h1 class="page-title">Submissions Dashboard</h1>
        <p class="page-sub">Stats boxes only. Click any box to open its dedicated page.</p>

        <div class="stats-grid">
            <a class="stat-box" href="../list/?stage=all">
                <div class="stat-number"><?php echo (int) $stats['total']; ?></div>
                <div class="stat-label">Total Submissions</div>
                <div class="stat-hint">Open all manuscripts page</div>
            </a>
            <a class="stat-box" href="../list/?stage=new">
                <div class="stat-number"><?php echo (int) $stats['new_submission']; ?></div>
                <div class="stat-label">New - Assign Reviewer</div>
                <div class="stat-hint">Only unassigned submissions</div>
            </a>
            <a class="stat-box" href="../list/?stage=awaiting">
                <div class="stat-number"><?php echo (int) $stats['awaiting_review']; ?></div>
                <div class="stat-label">Awaiting Reviewer Report</div>
                <div class="stat-hint">Assigned, but review pending</div>
            </a>
            <a class="stat-box" href="../list/?stage=reviews_received">
                <div class="stat-number"><?php echo (int) $stats['reviews_received']; ?></div>
                <div class="stat-label">Reviews Received</div>
                <div class="stat-hint">Review submitted items</div>
            </a>
            <a class="stat-box" href="../list/?stage=decided">
                <div class="stat-number"><?php echo (int) $stats['decided']; ?></div>
                <div class="stat-label">Decision Recorded</div>
                <div class="stat-hint">Accepted / Rejected / Revision</div>
            </a>
        </div>
    </div>
</div>
</body>
</html>
