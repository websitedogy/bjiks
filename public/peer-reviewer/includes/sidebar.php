<?php
$active_nav = $active_nav ?? 'dashboard';
$pending_count = isset($pending_review) ? (int) $pending_review : 0;
$reviews_count = isset($my_reviews_count) ? (int) $my_reviews_count : 0;

if ($reviews_count === 0 && isset($conn, $reviewer_id) && $conn instanceof mysqli && !$conn->connect_error) {
    $reviews_count = count(bjiks_fetch_reviewer_reviews($conn, (int) $reviewer_id));
}
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-mark">
            <div class="sidebar-logo">BJ</div>
            <div class="sidebar-brand-text">
                <h1>BJIKS</h1>
                <span>Reviewer Portal</span>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main Menu</div>
            <a href="<?php echo e($frontend_base); ?>dashboard/" class="nav-item<?php echo $active_nav === 'dashboard' ? ' active' : ''; ?>">
                <span class="material-icons">dashboard</span>
                Dashboard
                <?php if ($pending_count > 0): ?>
                <span class="nav-badge"><?php echo $pending_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e($frontend_base); ?>my-reviews/" class="nav-item<?php echo $active_nav === 'reviews' ? ' active' : ''; ?>">
                <span class="material-icons">history</span>
                My Reviews
                <?php if ($reviews_count > 0): ?>
                <span class="nav-badge"><?php echo $reviews_count; ?></span>
                <?php endif; ?>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Account</div>
            <a href="<?php echo e($frontend_base); ?>profile/" class="nav-item<?php echo $active_nav === 'profile' ? ' active' : ''; ?>">
                <span class="material-icons">person</span>
                Profile
            </a>
            <a href="<?php echo e($frontend_base); ?>update-password/" class="nav-item<?php echo $active_nav === 'password' ? ' active' : ''; ?>">
                <span class="material-icons">lock</span>
                Update Password
            </a>
            <a href="<?php echo e($frontend_base); ?>help-support/" class="nav-item<?php echo $active_nav === 'help' ? ' active' : ''; ?>">
                <span class="material-icons">support_agent</span>
                Help &amp; Support
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <a href="<?php echo e($frontend_base); ?>profile/" class="user-card" title="View and edit profile" style="text-decoration:none;color:inherit;display:flex;align-items:center;gap:12px;">
            <div class="user-avatar"><?php echo e($reviewer_initials); ?></div>
            <div class="user-details">
                <h4><?php echo e($reviewer_name); ?></h4>
                <p><?php echo e($reviewer_email); ?></p>
            </div>
        </a>
        <a href="<?php echo e($reviewer_logout_href); ?>" class="sidebar-logout">
            <span class="material-icons" style="font-size:18px;">logout</span>
            Sign Out
        </a>
    </div>
</aside>