<?php
require_once __DIR__ . '/author-notifications.php';

// Author portal notifications (status updates that need author attention)
$notification_count = 0;
$notification_items = [];
$unread_items = [];
$author_email = trim((string) ($author_email ?? ($_SESSION['email'] ?? '')));
$author_id = (int) ($author_id ?? ($_SESSION['user_id'] ?? 0));

if (
    isset($_SESSION['user_id'])
    && ($_SESSION['role'] ?? '') === 'author'
    && $author_id > 0
) {
    if (!isset($conn) || !($conn instanceof mysqli)) {
        require_once dirname(__DIR__, 3) . '/auth/database/db.php';
    }

    if ($conn instanceof mysqli && !$conn->connect_error) {
        if ($author_email === '') {
            $emailStmt = $conn->prepare('SELECT email FROM authors WHERE id = ? LIMIT 1');
            if ($emailStmt) {
                $emailStmt->bind_param('i', $author_id);
                $emailStmt->execute();
                $emailRow = $emailStmt->get_result()->fetch_assoc();
                $emailStmt->close();
                if ($emailRow) {
                    $author_email = trim((string) ($emailRow['email'] ?? ''));
                    $_SESSION['email'] = $author_email;
                }
            }
        }

        if ($author_email !== '') {
            if (function_exists('bjiks_repair_legacy_manuscript_authors')) {
                bjiks_repair_legacy_manuscript_authors($conn);
            }

            $sql = "SELECT m.manuscript_id, m.title, m.status,
                           COALESCE(m.updated_at, m.submission_date, m.created_at) AS event_at
                    FROM manuscripts m
                    INNER JOIN authors a ON m.author_id = a.id
                    WHERE a.id = ?
                      AND LOWER(TRIM(a.email)) = LOWER(TRIM(?))
                      AND m.status IN ('under_review', 'revision_required', 'accepted', 'rejected')
                    ORDER BY event_at DESC
                    LIMIT 20";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('is', $author_id, $author_email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $key = bjiks_notification_event_key(
                            (string) $row['manuscript_id'],
                            (string) $row['status'],
                            isset($row['event_at']) ? (string) $row['event_at'] : null
                        );
                        $row['notif_key'] = $key;
                        $row['is_unread'] = !bjiks_is_notification_seen($key);
                        $notification_items[] = $row;
                        if ($row['is_unread']) {
                            $unread_items[] = $row;
                        }
                    }
                }
                $stmt->close();
            }

            $notification_count = count($unread_items);
            // Dropdown shows unread first (up to 8), else recent empty state
            $notification_items = array_slice(
                $unread_items !== [] ? $unread_items : [],
                0,
                8
            );
        }
    }
}

$status_labels = [
    'under_review' => 'Under Review',
    'revision_required' => 'Revision Required',
    'accepted' => 'Accepted',
    'rejected' => 'Rejected',
];

$unread_keys = array_values(array_map(static function ($row) {
    return (string) ($row['notif_key'] ?? '');
}, $notification_items));

$mark_read_url = '../../backend/notifications/mark-read.php';
$home_href = (function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '') . '/index.php';
?>
<nav class="navbar">
    <div class="navbar-left">
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open menu">
            <span class="material-icons">menu</span>
        </button>
        <div class="breadcrumb">
            <a href="<?php echo htmlspecialchars($home_href, ENT_QUOTES, 'UTF-8'); ?>">Home</a>
            / <span><?php echo htmlspecialchars((string) ($page_title ?? 'Dashboard'), ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    </div>
    <div class="navbar-right">
        <div class="search-box">
            <span class="material-icons">search</span>
            <input type="text" id="searchInput" placeholder="Search manuscripts..." onkeyup="searchManuscripts()" autocomplete="off">
        </div>

        <div class="notification-wrap"
             data-mark-read-url="<?php echo htmlspecialchars($mark_read_url, ENT_QUOTES, 'UTF-8'); ?>"
             data-unread-keys="<?php echo htmlspecialchars(json_encode($unread_keys, JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>">
            <button class="notification-btn" id="notificationBtn" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="notificationDropdown">
                <span class="material-icons">notifications</span>
                <?php if ($notification_count > 0): ?>
                <span class="notification-badge" id="notificationBadge"><?php echo (int) $notification_count; ?></span>
                <?php else: ?>
                <span class="notification-badge" id="notificationBadge" hidden>0</span>
                <?php endif; ?>
            </button>

            <div class="notification-dropdown" id="notificationDropdown" role="menu" hidden>
                <div class="notification-header">
                    <h4>Notifications</h4>
                    <span class="notification-count" id="notificationCountLabel"><?php echo (int) $notification_count; ?> new</span>
                </div>
                <div class="notification-list" id="notificationList">
                    <?php if ($notification_items !== []): ?>
                        <?php foreach ($notification_items as $row): ?>
                            <?php
                            $status = (string) ($row['status'] ?? '');
                            $status_text = $status_labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                            $status_class = 'status-' . preg_replace('/[^a-z_]/', '', $status);
                            $title = trim((string) ($row['title'] ?? 'Untitled'));
                            $title_short = (strlen($title) > 48) ? (substr($title, 0, 48) . '…') : $title;
                            $detail_href = '../manuscript-detail/?id=' . rawurlencode((string) $row['manuscript_id']);
                            $event_at = $row['event_at'] ?? null;
                            $date_label = $event_at ? date('M d, Y', strtotime((string) $event_at)) : '';
                            $notif_key = (string) ($row['notif_key'] ?? '');
                            ?>
                            <a class="notification-item is-unread"
                               href="<?php echo htmlspecialchars($detail_href, ENT_QUOTES, 'UTF-8'); ?>"
                               data-notif-key="<?php echo htmlspecialchars($notif_key, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="notification-icon"><span class="material-icons">description</span></div>
                                <div class="notification-content">
                                    <h5><?php echo htmlspecialchars($title_short, ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <p>Status: <span class="<?php echo htmlspecialchars($status_class, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($status_text, ENT_QUOTES, 'UTF-8'); ?></span></p>
                                    <?php if ($date_label !== ''): ?>
                                    <small><?php echo htmlspecialchars($date_label, ENT_QUOTES, 'UTF-8'); ?></small>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="notification-empty">
                            <span class="material-icons">notifications_none</span>
                            <p>No new notifications</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="notification-footer">
                    <a href="../submissions/">View all submissions</a>
                </div>
            </div>
        </div>

        <div class="profile-menu-wrap">
            <button type="button" class="profile-menu-btn" id="authorProfileMenuBtn" aria-haspopup="true" aria-expanded="false" aria-controls="authorProfileMenu">
                <span class="material-icons">account_circle</span>
                <span class="profile-menu-label">Profile</span>
                <span class="material-icons profile-chevron">expand_more</span>
            </button>
            <div class="profile-menu" id="authorProfileMenu" role="menu" hidden>
                <a href="../profile/" class="profile-menu-item" role="menuitem">
                    <span class="material-icons">person</span>
                    My Profile
                </a>
                <a href="../help-support/" class="profile-menu-item" role="menuitem">
                    <span class="material-icons">help</span>
                    Help &amp; Support
                </a>
                <a href="../../../../auth/backend/logout.php" class="profile-menu-item" role="menuitem">
                    <span class="material-icons">logout</span>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>
<link rel="stylesheet" href="../../includes/assets/css/author-navbar.css">
<script src="../../includes/assets/js/author-navbar.js"></script>
