<?php
require_once __DIR__ . '/../../includes/author-auth.php';

$all_manuscripts = $conn
    ? bjiks_fetch_author_manuscripts($conn, $author_id, $author_email)
    : [];

// Calculate stats from full list
$total_submissions = count($all_manuscripts);
$pending_review = count(array_filter($all_manuscripts, fn($m) => $m['status'] === 'under_review'));
$revision_required = count(array_filter($all_manuscripts, fn($m) => $m['status'] === 'revision_required'));
$accepted = count(array_filter($all_manuscripts, fn($m) => $m['status'] === 'accepted'));
$rejected = count(array_filter($all_manuscripts, fn($m) => $m['status'] === 'rejected'));

$page = max(1, (int) ($_GET['page'] ?? 1));
$pager = bjiks_paginate_items($all_manuscripts, $page, 5);
$manuscripts = $pager['items'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Submissions – BJIKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/submissions.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <?php 
            $page_title = 'My Submissions';
            include __DIR__ . '/../../includes/navbar.php'; 
        ?>
        
        <!-- Content Container -->
        <div class="content-container">
            <!-- Page Header -->
            <div class="page-header">
                <h2>My Submissions</h2>
                <p>View and manage all your manuscript submissions</p>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <span class="material-icons">description</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_submissions; ?></h3>
                        <p>Total</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <span class="material-icons">rate_review</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $pending_review; ?></h3>
                        <p>Under Review</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon pink">
                        <span class="material-icons">edit</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $revision_required; ?></h3>
                        <p>Revision</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <span class="material-icons">check_circle</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $accepted; ?></h3>
                        <p>Accepted</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <span class="material-icons">cancel</span>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $rejected; ?></h3>
                        <p>Rejected</p>
                    </div>
                </div>
            </div>

            <!-- Manuscripts Table -->
            <div class="action-bar">
                <h3>All Manuscripts</h3>
                <a href="../submission/" class="btn-submit">
                    <span class="material-icons">add</span>
                    Submit New Manuscript
                </a>
            </div>

            <div class="table-container">
                <?php if ($pager['total'] === 0): ?>
                <div class="empty-state">
                    <h3>No submissions yet</h3>
                    <p>You haven't submitted any manuscripts. Start by submitting your first manuscript.</p>
                    <a href="../submission/" class="btn-submit">Submit Your First Manuscript</a>
                </div>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Manuscript ID</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($manuscripts as $manuscript): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($manuscript['manuscript_id']); ?></td>
                            <td><?php echo e($manuscript['title']); ?></td>
                            <td><?php echo ucfirst($manuscript['article_type']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($manuscript['submission_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $manuscript['status']; ?>">
                                    <?php echo str_replace('_', ' ', ucfirst($manuscript['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="../manuscript-detail/?id=<?php echo htmlspecialchars($manuscript['manuscript_id']); ?>" style="color: var(--navy); text-decoration: none; font-size: 13px; font-weight: 500; margin-right: 12px;">View Details</a>
                                <a href="../edit-manuscript/?id=<?php echo htmlspecialchars($manuscript['manuscript_id']); ?>" style="color: var(--gold); text-decoration: none; font-size: 13px; font-weight: 500;">Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if ($pager['total_pages'] > 1): ?>
                <div class="pagination">
                    <span class="pagination-info">
                        Showing <?php echo (($pager['page'] - 1) * $pager['per_page']) + 1; ?>–<?php echo min($pager['page'] * $pager['per_page'], $pager['total']); ?>
                        of <?php echo (int) $pager['total']; ?>
                    </span>
                    <div class="pagination-controls">
                        <?php if ($pager['page'] > 1): ?>
                        <a class="pagination-btn" href="?page=<?php echo (int) ($pager['page'] - 1); ?>">
                            <span class="material-icons">chevron_left</span> Prev
                        </a>
                        <?php else: ?>
                        <span class="pagination-btn disabled"><span class="material-icons">chevron_left</span> Prev</span>
                        <?php endif; ?>

                        <?php for ($p = 1; $p <= $pager['total_pages']; $p++): ?>
                        <a class="pagination-page<?php echo $p === $pager['page'] ? ' active' : ''; ?>" href="?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                        <?php endfor; ?>

                        <?php if ($pager['page'] < $pager['total_pages']): ?>
                        <a class="pagination-btn" href="?page=<?php echo (int) ($pager['page'] + 1); ?>">
                            Next <span class="material-icons">chevron_right</span>
                        </a>
                        <?php else: ?>
                        <span class="pagination-btn disabled">Next <span class="material-icons">chevron_right</span></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <script src="./assets/js/submissions.js"></script>
</body>
</html>
