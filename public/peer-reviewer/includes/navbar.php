<?php
$breadcrumb_items = $breadcrumb_items ?? [['label' => 'Dashboard', 'url' => '']];
?>
<nav class="top-navbar">
    <div class="navbar-left">
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle sidebar">
            <span class="material-icons">menu</span>
        </button>
        <div class="page-heading">
            <?php if (!empty($breadcrumb_items)): ?>
            <div class="breadcrumb">
                <a href="<?php echo e($journal_home_href); ?>">Home</a>
                <?php foreach ($breadcrumb_items as $item): ?>
                <span class="sep">/</span>
                <?php if (!empty($item['url'])): ?>
                <a href="<?php echo e($item['url']); ?>"><?php echo e($item['label']); ?></a>
                <?php else: ?>
                <span><?php echo e($item['label']); ?></span>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="navbar-right">
        <a href="<?php echo e($journal_home_href); ?>" class="nav-link-btn">
            <span class="material-icons">public</span>
            <span class="label">Visit Journal</span>
        </a>

        <div class="user-menu" id="userMenu">
            <button class="user-menu-btn" type="button" id="userMenuBtn" aria-haspopup="true" aria-expanded="false">
                <span class="avatar-sm"><?php echo e($reviewer_initials); ?></span>
                <span class="user-label">
                    <strong><?php echo e($reviewer_name); ?></strong>
                    <span>Reviewer</span>
                </span>
                <span class="material-icons chevron">expand_more</span>
            </button>
            <div class="user-dropdown" role="menu">
                <div class="dropdown-header">
                    <strong><?php echo e($reviewer_name); ?></strong>
                    <span><?php echo e($reviewer_email); ?></span>
                </div>
                <a href="<?php echo e($frontend_base); ?>profile/" class="dropdown-item" role="menuitem">
                    <span class="material-icons">person</span>
                    Profile
                </a>
                <a href="<?php echo e($frontend_base); ?>update-password/" class="dropdown-item" role="menuitem">
                    <span class="material-icons">lock</span>
                    Update Password
                </a>
                <a href="<?php echo e($reviewer_logout_href); ?>" class="dropdown-item danger" role="menuitem">
                    <span class="material-icons">logout</span>
                    Sign Out
                </a>
            </div>
        </div>
    </div>
</nav>