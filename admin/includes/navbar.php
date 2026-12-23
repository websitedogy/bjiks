<?php require_once __DIR__ . '/admin-paths.php'; ?>
<?php if (!defined('BJIKS_ADMIN_NAV_CSS_b9e97a57ca7e9583edfa5aa7b2c89f0a')) { define('BJIKS_ADMIN_NAV_CSS_b9e97a57ca7e9583edfa5aa7b2c89f0a', true); ?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($admin_asset_base ?? '../../includes/', ENT_QUOTES, 'UTF-8'); ?>assets/css/admin-navbar.css?v=3">
<?php } ?>
<?php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . $admin_frontend_base . 'login/');
    exit();
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    require_once __DIR__ . '/db.php';
}
require_once __DIR__ . '/admin-helpers.php';

$admin_name = bjiks_admin_name();
$admin_initials = bjiks_admin_initials();
$admin_notifications = ($conn instanceof mysqli && !$conn->connect_error) ? bjiks_admin_notifications($conn) : [];
$notification_count = count($admin_notifications);
$current_page = basename($_SERVER['PHP_SELF'] ?? '');
$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$admin_favicon_href = ($webBase === '' ? '' : $webBase) . '/public/assets/images/logo.jpeg';
$af = $admin_frontend_base;
?>





<nav class="admin-navbar">
    <div class="navbar-container">
        <div class="navbar-left">
            <button type="button" class="navbar-menu-toggle" id="navbarMenuToggle" aria-label="Toggle sidebar" aria-expanded="false" aria-controls="adminSidebar">
                <span class="material-icons">menu</span>
            </button>
            <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>dashboard/" class="navbar-brand">
                <div class="brand-icon">
                    <span class="material-icons">admin_panel_settings</span>
                </div>
                <div class="brand-text">
                    <h1>BJIKS Admin</h1>
                    <p>Control Panel</p>
                </div>
            </a>
        </div>

        <div class="navbar-actions">
            <a href="<?php echo htmlspecialchars($af, ENT_QUOTES, 'UTF-8'); ?>dashboard/" class="back-btn" id="adminBackBtn" title="Go back">
                <span class="material-icons">arrow_back</span>
                <span class="back-label">Back</span>
            </a>
            <div class="navbar-search">
                <span class="material-icons">search</span>
                <input type="text" id="adminNavbarSearch" placeholder="Search manuscripts, reviewers..." autocomplete="off">
            </div>

            <div class="navbar-notifications">
                <button type="button" class="icon-btn" id="notificationToggle" aria-label="Notifications">
                    <span class="material-icons">notifications</span>
                    <?php if ($notification_count > 0): ?>
                    <span class="notification-badge" id="notificationBadge"><?php echo $notification_count > 9 ? '9+' : $notification_count; ?></span>
                    <?php endif; ?>
                </button>
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-dropdown-header">
                        <h4>Notifications</h4>
                        <span><?php echo $notification_count; ?> new</span>
                    </div>
                    <?php if (empty($admin_notifications)): ?>
                    <div class="notification-empty">
                        <span class="material-icons" style="font-size:32px;color:#ccc;display:block;margin-bottom:8px;">notifications_none</span>
                        No new notifications
                    </div>
                    <?php else: ?>
                    <?php foreach ($admin_notifications as $note): ?>
                    <a href="<?php echo htmlspecialchars($af . ltrim((string) $note['url'], '/'), ENT_QUOTES, 'UTF-8'); ?>" class="notification-item">
                        <div class="notification-item-icon">
                            <span class="material-icons"><?php echo bjiks_notification_icon($note['type']); ?></span>
                        </div>
                        <div class="notification-item-body">
                            <strong><?php echo htmlspecialchars($note['title']); ?></strong>
                            <p><?php echo htmlspecialchars($note['message']); ?></p>
                            <time><?php echo htmlspecialchars($note['time']); ?></time>
                        </div>
                    </a>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="navbar-user">
                <div class="user-avatar"><?php echo htmlspecialchars($admin_initials); ?></div>
                <div class="user-info">
                    <p class="user-name"><?php echo htmlspecialchars($admin_name); ?></p>
                    <p class="user-role"><?php echo htmlspecialchars(ucfirst($_SESSION['admin_role'] ?? 'admin')); ?></p>
                </div>
                <a href="?logout=true" class="icon-btn" id="adminLogoutBtn" title="Logout">
                    <span class="material-icons">logout</span>
                </a>
            </div>
        </div>
    </div>
</nav>




<?php if (!defined('BJIKS_ADMIN_NAV_JS_c90ab5b43131526b1195c93d0ec98039')) { define('BJIKS_ADMIN_NAV_JS_c90ab5b43131526b1195c93d0ec98039', true); ?>
<script>
(function () {
  var href = <?php echo json_encode($admin_favicon_href, JSON_UNESCAPED_SLASHES); ?>;
  [['icon', 'image/jpeg'], ['shortcut icon', 'image/jpeg'], ['apple-touch-icon', null]].forEach(function (item) {
    var rel = item[0], type = item[1];
    if (document.querySelector('link[rel="' + rel + '"]')) return;
    var link = document.createElement('link');
    link.rel = rel;
    link.href = href;
    if (type) link.type = type;
    document.head.appendChild(link);
  });
})();
</script>
<script src="<?php echo htmlspecialchars($admin_asset_base ?? '../../includes/', ENT_QUOTES, 'UTF-8'); ?>assets/js/admin-navbar.js?v=2"></script>
<?php } ?>

