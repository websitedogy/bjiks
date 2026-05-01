<?php
// Admin sidebar component with navigation menu
// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<style>
/* Admin Sidebar Styles */
.admin-sidebar {
    position: fixed;
    top: 64px; /* Height of navbar */
    left: 0;
    width: 260px;
    height: calc(100vh - 64px);
    background: var(--navy-dark);
    color: var(--white);
    overflow-y: auto;
    z-index: 999;
    transition: transform 0.3s ease;
}

.sidebar-section {
    padding: 16px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-section:last-child {
    border-bottom: none;
}

.section-title {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.5);
    padding: 0 20px;
    margin-bottom: 8px;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin: 0;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
    position: relative;
}

.sidebar-menu a:hover {
    background: rgba(255, 255, 255, 0.05);
    color: var(--white);
}

.sidebar-menu a.active {
    background: rgba(212, 175, 55, 0.1);
    color: var(--gold);
}

.sidebar-menu a.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: var(--gold);
}

.sidebar-menu .material-icons {
    font-size: 20px;
    min-width: 20px;
}

.sidebar-menu .menu-text {
    flex: 1;
}

.sidebar-menu .menu-badge {
    background: var(--gold);
    color: var(--navy);
    font-size: 11px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 10px;
    min-width: 20px;
    text-align: center;
}

.sidebar-menu .menu-arrow {
    margin-left: auto;
    opacity: 0.5;
    transition: transform 0.2s ease;
}

.sidebar-menu a:hover .menu-arrow {
    opacity: 0.8;
    transform: translateX(2px);
}

/* Submenu */
.sidebar-submenu {
    list-style: none;
    padding: 0;
    margin: 0;
    background: rgba(0, 0, 0, 0.2);
    display: none;
}

.sidebar-submenu.show {
    display: block;
}

.sidebar-submenu a {
    padding-left: 52px;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.6);
}

.sidebar-submenu a:hover {
    color: var(--white);
}

.sidebar-submenu a.active {
    color: var(--gold-light);
}

/* User Profile Section */
.user-profile {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
}

.user-avatar-large {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy);
    font-weight: 600;
    font-size: 24px;
    margin: 0 auto 12px;
}

.user-name-large {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 4px;
}

.user-email {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.6);
    margin: 0;
}

.user-stats {
    display: flex;
    justify-content: space-around;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-size: 18px;
    font-weight: 700;
    color: var(--gold);
    margin: 0;
}

.stat-label {
    font-size: 10px;
    color: rgba(255, 255, 255, 0.6);
    text-transform: uppercase;
    margin: 0;
}

/* Quick Actions */
.quick-actions {
    padding: 16px 20px;
}

.quick-action-btn {
    width: 100%;
    padding: 10px;
    background: rgba(212, 175, 55, 0.1);
    border: 1px solid rgba(212, 175, 55, 0.3);
    color: var(--gold);
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
}

.quick-action-btn:hover {
    background: rgba(212, 175, 55, 0.2);
    border-color: var(--gold);
    color: var(--white);
}

.quick-action-btn:last-child {
    margin-bottom: 0;
}

/* Responsive Sidebar */
@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
    }
    
    .admin-sidebar.sidebar-open {
        transform: translateX(0);
    }
    
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 64px;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 998;
    }
    
    .sidebar-overlay.show {
        display: block;
    }
}

@media (max-width: 480px) {
    .admin-sidebar {
        width: 100%;
    }
    
    .user-profile {
        padding: 16px;
    }
    
    .user-avatar-large {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
    
    .section-title {
        padding: 0 16px;
    }
    
    .sidebar-menu a {
        padding: 10px 16px;
    }
    
    .sidebar-submenu a {
        padding-left: 48px;
    }
}
</style>

<!-- Sidebar Overlay for mobile -->
<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<aside class="admin-sidebar">
    <!-- User Profile Section -->
    <div class="user-profile">
        <div class="user-avatar-large">
            <?php echo strtoupper(substr($_SESSION['admin_full_name'], 0, 1)); ?>
        </div>
        <h3 class="user-name-large"><?php echo htmlspecialchars($_SESSION['admin_full_name']); ?></h3>
        <p class="user-email"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
        <div class="user-stats">
            <div class="stat-item">
                <p class="stat-value">24</p>
                <p class="stat-label">Today</p>
            </div>
            <div class="stat-item">
                <p class="stat-value">156</p>
                <p class="stat-label">Total</p>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="sidebar-section">
        <h4 class="section-title">Main Menu</h4>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="active">
                    <span class="material-icons">dashboard</span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="#" onclick="toggleSubmenu('users-submenu')">
                    <span class="material-icons">people</span>
                    <span class="menu-text">Users</span>
                    <span class="material-icons menu-arrow">expand_more</span>
                </a>
                <ul class="sidebar-submenu" id="users-submenu">
                    <li><a href="authors.php">Authors</a></li>
                    <li><a href="reviewers.php">Reviewers</a></li>
                    <li><a href="admin_users.php">Admin Users</a></li>
                </ul>
            </li>
            <li>
                <a href="#" onclick="toggleSubmenu('content-submenu')">
                    <span class="material-icons">article</span>
                    <span class="menu-text">Content</span>
                    <span class="material-icons menu-arrow">expand_more</span>
                </a>
                <ul class="sidebar-submenu" id="content-submenu">
                    <li><a href="articles.php">Articles</a></li>
                    <li><a href="issues.php">Issues</a></li>
                    <li><a href="categories.php">Categories</a></li>
                </ul>
            </li>
            <li>
                <a href="submissions.php">
                    <span class="material-icons">upload_file</span>
                    <span class="menu-text">Submissions</span>
                    <span class="menu-badge">5</span>
                </a>
            </li>
            <li>
                <a href="reviews.php">
                    <span class="material-icons">rate_review</span>
                    <span class="menu-text">Reviews</span>
                    <span class="menu-badge">12</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Management -->
    <div class="sidebar-section">
        <h4 class="section-title">Management</h4>
        <ul class="sidebar-menu">
            <li>
                <a href="editorial_board.php">
                    <span class="material-icons">groups</span>
                    <span class="menu-text">Editorial Board</span>
                </a>
            </li>
            <li>
                <a href="settings.php">
                    <span class="material-icons">settings</span>
                    <span class="menu-text">Settings</span>
                </a>
            </li>
            <li>
                <a href="reports.php">
                    <span class="material-icons">analytics</span>
                    <span class="menu-text">Reports</span>
                </a>
            </li>
            <li>
                <a href="logs.php">
                    <span class="material-icons">history</span>
                    <span class="menu-text">Activity Logs</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="../pages/register.php" class="quick-action-btn" target="_blank">
            <span class="material-icons">person_add</span>
            Add New User
        </a>
        <a href="#" class="quick-action-btn" onclick="backupDatabase()">
            <span class="material-icons">backup</span>
            Backup Database
        </a>
        <a href="#" class="quick-action-btn" onclick="clearCache()">
            <span class="material-icons">clear_cache</span>
            Clear Cache
        </a>
    </div>
</aside>

<script>
// Sidebar functionality
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    if (sidebar && overlay) {
        sidebar.classList.toggle('sidebar-open');
        overlay.classList.toggle('show');
    }
}

function toggleSubmenu(submenuId) {
    const submenu = document.getElementById(submenuId);
    if (submenu) {
        submenu.classList.toggle('show');
        
        // Update arrow
        const arrow = submenu.previousElementSibling?.querySelector('.menu-arrow');
        if (arrow) {
            arrow.style.transform = submenu.classList.contains('show') ? 'rotate(180deg)' : '';
        }
    }
}

// Set active menu item based on current page
function setActiveMenuItem() {
    const currentPath = window.location.pathname;
    const currentFile = currentPath.split('/').pop();
    
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href');
        if (href === currentFile || (currentFile === '' && href === 'dashboard.php')) {
            link.classList.add('active');
        }
    });
}

// Quick action functions
function backupDatabase() {
    if (confirm('Are you sure you want to backup the database?')) {
        // Implement backup functionality
        console.log('Backing up database...');
    }
}

function clearCache() {
    if (confirm('Are you sure you want to clear the cache?')) {
        // Implement cache clearing functionality
        console.log('Clearing cache...');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    setActiveMenuItem();
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.querySelector('.admin-sidebar');
    const toggle = document.querySelector('.navbar-menu-toggle');
    
    if (window.innerWidth <= 768 && 
        sidebar && 
        !sidebar.contains(e.target) && 
        !toggle.contains(e.target) &&
        sidebar.classList.contains('sidebar-open')) {
        toggleSidebar();
    }
});
</script>
