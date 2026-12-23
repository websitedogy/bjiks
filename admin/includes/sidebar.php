<?php require_once __DIR__ . '/admin-paths.php'; ?>
<?php if (!defined('BJIKS_ADMIN_SIDEBAR_CSS')) { define('BJIKS_ADMIN_SIDEBAR_CSS', true); ?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($admin_asset_base, ENT_QUOTES, 'UTF-8'); ?>assets/css/admin-sidebar.css?v=2">
<?php } ?>
<?php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . $admin_frontend_base . 'login/');
    exit();
}

$support_request_count = 0;
if (!isset($conn) || !($conn instanceof mysqli)) {
    @require_once __DIR__ . '/db.php';
}
if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    require_once __DIR__ . '/support-data.php';
    $support_request_count = bjiks_support_request_count($conn);
}
$af = $admin_frontend_base;
?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-section">
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>dashboard/" data-page="dashboard">
                    <span class="material-icons">dashboard</span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>authors/" data-page="authors">
                    <span class="material-icons">edit</span>
                    <span class="menu-text">Authors</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>reviewers/" data-page="reviewers">
                    <span class="material-icons">science</span>
                    <span class="menu-text">Reviewers</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>submissions/dashboard/" data-page="submissions">
                    <span class="material-icons">upload_file</span>
                    <span class="menu-text">Submissions</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>issues/list/" data-page="issues">
                    <span class="material-icons">library_books</span>
                    <span class="menu-text">Issues</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>indexing/" data-page="indexing">
                    <span class="material-icons">hub</span>
                    <span class="menu-text">Indexing Partners</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>article-reviewers/" data-page="article-reviewers">
                    <span class="material-icons">assignment</span>
                    <span class="menu-text">Assign Reviewers</span>
                </a>
            </li>
            <li>
                <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>support/" data-page="support">
                    <span class="material-icons">support_agent</span>
                    <span class="menu-text">Support Requests</span>
                    <?php if ($support_request_count > 0): ?>
                    <span class="menu-badge"><?php echo (int) $support_request_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
    </div>

    <div class="quick-actions">
        <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>reviewers/?add=1" class="quick-action-btn primary">
            <span class="material-icons">person_add</span>
            Add Reviewer
        </a>
        <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>submissions/dashboard/" class="quick-action-btn">
            <span class="material-icons">rate_review</span>
            View Submissions
        </a>
    </div>
</aside>

<?php if (!defined('BJIKS_ADMIN_SIDEBAR_JS')) { define('BJIKS_ADMIN_SIDEBAR_JS', true); ?>
<script src="<?php echo htmlspecialchars($admin_asset_base, ENT_QUOTES, 'UTF-8'); ?>assets/js/admin-sidebar.js?v=2"></script>
<?php } ?>
