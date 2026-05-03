<?php
// Admin navbar component with BJIKS styling
// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<style>
/* Admin Navbar Styles */
.admin-navbar {
    background: var(--navy);
    color: var(--white);
    padding: 0;
    box-shadow: 0 2px 10px rgba(0, 33, 71, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    width: 100%;
}

.navbar-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 24px;
    height: 64px;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: var(--white);
}

.navbar-brand .brand-icon {
    width: 40px;
    height: 40px;
    background: var(--gold);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy);
}

.navbar-brand .brand-icon .material-icons {
    font-size: 24px;
}

.navbar-brand .brand-text h1 {
    font-family: var(--serif);
    font-size: 20px;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}

.navbar-brand .brand-text p {
    font-size: 11px;
    margin: 0;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.navbar-actions {
    display: flex;
    align-items: center;
    gap: 16px;
}

.navbar-search {
    position: relative;
}

.navbar-search input {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 8px 16px 8px 36px;
    color: var(--white);
    font-size: 14px;
    width: 200px;
    transition: all 0.3s ease;
}

.navbar-search input::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.navbar-search input:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.15);
    border-color: var(--gold);
    width: 250px;
}

.navbar-search .material-icons {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: rgba(255, 255, 255, 0.6);
}

.navbar-notifications {
    position: relative;
}

.notification-btn {
    background: none;
    border: none;
    color: var(--white);
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    transition: background 0.2s ease;
    position: relative;
}

.notification-btn:hover {
    background: rgba(255, 255, 255, 0.1);
}

.notification-btn .material-icons {
    font-size: 20px;
}

.notification-badge {
    position: absolute;
    top: 6px;
    right: 6px;
    background: var(--gold);
    color: var(--navy);
    font-size: 10px;
    font-weight: 600;
    padding: 2px 4px;
    border-radius: 10px;
    min-width: 16px;
    text-align: center;
}

.navbar-user {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-left: 16px;
    border-left: 1px solid rgba(255, 255, 255, 0.2);
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy);
    font-weight: 600;
    font-size: 14px;
}

.user-info {
    text-align: right;
}

.user-name {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
    line-height: 1.2;
}

.user-role {
    font-size: 11px;
    margin: 0;
    opacity: 0.8;
    text-transform: capitalize;
}

.navbar-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--white);
    cursor: pointer;
    padding: 8px;
    border-radius: 4px;
}

.navbar-menu-toggle:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* Responsive Navbar */
@media (max-width: 768px) {
    .navbar-container {
        padding: 0 16px;
    }
    
    .navbar-search {
        display: none;
    }
    
    .navbar-brand .brand-text h1 {
        font-size: 18px;
    }
    
    .navbar-brand .brand-text p {
        font-size: 10px;
    }
    
    .navbar-menu-toggle {
        display: block;
    }
    
    .navbar-actions {
        gap: 8px;
    }
    
    .user-info {
        display: none;
    }
}

@media (max-width: 480px) {
    .navbar-container {
        padding: 0 12px;
    }
    
    .navbar-brand .brand-text {
        display: none;
    }
    
    .navbar-user {
        padding-left: 8px;
    }
}
</style>

<nav class="admin-navbar">
    <div class="navbar-container">
        <a href="dashboard.php" class="navbar-brand">
            <div class="brand-icon">
                <span class="material-icons">admin_panel_settings</span>
            </div>
            <div class="brand-text">
                <h1>BJIKS Admin</h1>
                <p>Control Panel</p>
            </div>
        </a>

        <div class="navbar-actions">
            <div class="navbar-search">
                <span class="material-icons">search</span>
                <input type="text" placeholder="Search...">
            </div>

            <div class="navbar-notifications">
                <button class="notification-btn">
                    <span class="material-icons">notifications</span>
                    <span class="notification-badge">3</span>
                </button>
            </div>

            <div class="navbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_full_name'], 0, 1)); ?>
                </div>
                <div class="user-info">
                    <p class="user-name"><?php echo htmlspecialchars($_SESSION['admin_full_name']); ?></p>
                    <p class="user-role"><?php echo htmlspecialchars($_SESSION['admin_role']); ?></p>
                </div>
                <a href="?logout=true" class="notification-btn" title="Logout">
                    <span class="material-icons">logout</span>
                </a>
            </div>

            <button class="navbar-menu-toggle" onclick="toggleSidebar()">
                <span class="material-icons">menu</span>
            </button>
        </div>
    </div>
</nav>

<script>
// Navbar functionality
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    if (sidebar) {
        sidebar.classList.toggle('sidebar-open');
    }
}

// Search functionality
document.querySelector('.navbar-search input')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    // Implement search functionality here
    console.log('Searching for:', searchTerm);
});

// Notification functionality
document.querySelector('.notification-btn')?.addEventListener('click', function() {
    // Implement notification dropdown here
    console.log('Notifications clicked');
});



ramesh ramesh
</script>
