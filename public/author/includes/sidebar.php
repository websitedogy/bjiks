<?php
if (!isset($author_name)) {
    $author_name = $_SESSION['full_name'] ?? 'Author';
}

$current = basename(dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$fb = '../';
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h1>BJIKS</h1>
        <span>Author Dashboard</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <a href="<?php echo $fb; ?>dashboard/" class="nav-item <?php echo $current === 'dashboard' ? 'active' : ''; ?>">
                <span class="material-icons">dashboard</span>
                Dashboard
            </a>
            <a href="<?php echo $fb; ?>submission/" class="nav-item <?php echo $current === 'submission' ? 'active' : ''; ?>">
                <span class="material-icons">edit_note</span>
                Submit Manuscript
            </a>
            <a href="<?php echo $fb; ?>submissions/" class="nav-item <?php echo $current === 'submissions' ? 'active' : ''; ?>">
                <span class="material-icons">folder</span>
                My Submissions
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Account</div>
            <a href="<?php echo $fb; ?>help-support/" class="nav-item <?php echo $current === 'help-support' ? 'active' : ''; ?>">
                <span class="material-icons">help</span>
                Help &amp; Support
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($author_name, 0, 1)); ?>
            </div>
            <div class="user-details">
                <h4><?php echo function_exists('e') ? e($author_name) : htmlspecialchars($author_name); ?></h4>
                <p>Author</p>
            </div>
        </div>
        <a href="../../../../auth/backend/logout.php" class="logout-btn">
            <span class="material-icons" style="vertical-align: middle; margin-right: 8px; font-size: 16px;">logout</span>
            Logout
        </a>
    </div>
</aside>
