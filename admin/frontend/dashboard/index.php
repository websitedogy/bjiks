<?php
// Start session and check authentication
session_start();

// Add caching headers for faster loading
header('Cache-Control: public, max-age=300');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 300) . ' GMT');

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login/');
    exit();
}

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_destroy();
    header('Location: ../login/');
    exit();
}

require_once __DIR__ . '/../../includes/db.php';

// Get dashboard statistics with optimized single query
$stats = [
    'total_authors' => 0,
    'total_reviewers' => 0,
    'current_issues' => 0,
];
$result = $conn->query("SELECT 
    (SELECT COUNT(*) FROM authors) AS total_authors,
    (SELECT COUNT(*) FROM reviewers) AS total_reviewers");
if ($result) {
    $stats = array_merge($stats, $result->fetch_assoc());
}
try {
    $issues_count = $conn->query("SELECT COUNT(*) AS c FROM issues WHERE status = 'published' AND published_at <= NOW()");
    if ($issues_count) {
        $stats['current_issues'] = (int) $issues_count->fetch_assoc()['c'];
    }
} catch (Throwable $e) {
    $stats['current_issues'] = 0;
}

// Get recent registrations with limit
$recent_authors = $conn->query("SELECT id, given_name, family_name, email, registration_date FROM authors ORDER BY registration_date DESC LIMIT 5");
$recent_reviewers = $conn->query("SELECT id, full_name, email, registration_date FROM reviewers ORDER BY registration_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BJIKS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/dashboard.css">
</head>
<body>
    <!-- Include Admin Navbar -->
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>
    
    <!-- Include Admin Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <main class="main-content">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card" onclick="window.location.href='../authors/'" style="cursor: pointer;">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?php echo number_format($stats['total_authors']); ?></div>
                            <div class="stat-label" style="color: navy;">Total Authors</div>
                        </div>
                        <div class="stat-icon authors">
                            <span class="material-icons">edit</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card" onclick="window.location.href='../reviewers/'" style="cursor: pointer;">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?php echo number_format($stats['total_reviewers']); ?></div>
                            <div class="stat-label" style="color: navy;">Total Reviewers</div>
                        </div>
                        <div class="stat-icon reviewers">
                            <span class="material-icons">science</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card" onclick="window.location.href='../issues/list/'" style="cursor: pointer;">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?php echo number_format($stats['current_issues']); ?></div>
                            <div class="stat-label" style="color: navy;">Current Issues</div>
                        </div>
                        <div class="stat-icon authors">
                            <span class="material-icons">library_books</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    

<script src="./assets/js/dashboard.js"></script>
</body>
</html>
