<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

$active_nav = 'dashboard';
$breadcrumb_items = [['label' => 'Dashboard', 'url' => '']];

$manuscripts = ($conn instanceof mysqli && !$conn->connect_error)
    ? bjiks_fetch_reviewer_assignments($conn, $reviewer_id)
    : [];

$total_assignments = count($manuscripts);
$pending_review = count(array_filter($manuscripts, fn($m) => $m['assignment_status'] === 'pending' || $m['assignment_status'] === 'accepted'));
$completed_review = count(array_filter($manuscripts, fn($m) => $m['assignment_status'] === 'completed'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviewer Dashboard – BJIKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../../includes/assets/css/reviewer-layout.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <div class="welcome-section">
                <h2>Welcome, <?php echo e($reviewer_name); ?></h2>
                <p>Track assigned manuscripts, pending reviews, and completed evaluations from one place.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <span class="material-icons">description</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_assignments; ?></h3>
                        <p>Total Assignments</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <span class="material-icons">rate_review</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $pending_review; ?></h3>
                        <p>Pending Review</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <span class="material-icons">check_circle</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $completed_review; ?></h3>
                        <p>Completed Reviews</p>
                    </div>
                </div>
            </div>

            <div class="section-header">
                <h3>Assigned Manuscripts</h3>
            </div>

            <div class="table-container">
                <?php if (empty($manuscripts)): ?>
                <div class="empty-state">
                    <h3>No assignments yet</h3>
                    <p>You have not been assigned any manuscripts for review.</p>
                </div>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Manuscript ID</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Assigned</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="manuscriptTableBody">
                        <?php foreach ($manuscripts as $manuscript): ?>
                        <tr>
                            <td><?php echo e($manuscript['manuscript_id']); ?></td>
                            <td><?php echo e(mb_strlen($manuscript['title']) > 60 ? mb_substr($manuscript['title'], 0, 60) . '...' : $manuscript['title']); ?></td>
                            <td><?php echo e(ucfirst($manuscript['article_type'])); ?></td>
                            <td><?php echo e(date('M d, Y', strtotime($manuscript['submission_date']))); ?></td>
                            <td><?php echo $manuscript['deadline'] ? e(date('M d, Y', strtotime($manuscript['deadline']))) : 'Not set'; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo e($manuscript['assignment_status']); ?>">
                                    <?php echo e(ucfirst($manuscript['assignment_status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($manuscript['assignment_status'] === 'pending' || $manuscript['assignment_status'] === 'accepted'): ?>
                                <a href="<?php echo htmlspecialchars($frontend_base . 'evaluation/?manuscript_id=' . (int) $manuscript['id'], ENT_QUOTES, 'UTF-8'); ?>" class="action-btn">Start Review</a>
                                <?php elseif ($manuscript['assignment_status'] === 'completed'): ?>
                                <span style="color: var(--text-light); font-size: 13px;">Completed</span>
                                <?php else: ?>
                                <span style="color: var(--text-light); font-size: 13px;">Declined</span>
                                <?php endif; ?>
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
