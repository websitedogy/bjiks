<?php
// Start session and check authentication
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_destroy();
    header('Location: login.php');
    exit();
}

require_once '../pages/db.php';

// Get dashboard statistics
$stats = [];

// Total authors
$result = $conn->query("SELECT COUNT(*) as count FROM authors");
$stats['total_authors'] = $result->fetch_assoc()['count'];

// Total reviewers
$result = $conn->query("SELECT COUNT(*) as count FROM reviewers");
$stats['total_reviewers'] = $result->fetch_assoc()['count'];

// Current issues (placeholder - update when articles table is created)
$stats['current_issues'] = 0; // Default value until articles table is implemented

// Recent registrations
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        /* BJIKS Color Scheme */
        :root {
            --navy: #002147;
            --navy-dark: #001630;
            --navy-mid: #003070;
            --gold: #D4AF37;
            --gold-light: #F0D078;
            --gold-pale: #FAF3D3;
            --gold-dark: #A8880F;
            --off-white: #F8F6F0;
            --light-grey: #F2F0EA;
            --border: #E4DFC8;
            --text-dark: #1A1A1A;
            --text-mid: #555;
            --text-light: #888;
            --white: #fff;
            --serif: 'Playfair Display', Georgia, serif;
            --sans: 'DM Sans', system-ui, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--sans);
            background: var(--off-white);
            min-height: 100vh;
        }

        /* Main Content Area */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-wrapper {
                margin-left: 0;
            }
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.08);
            border: 1px solid var(--border);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 33, 71, 0.12);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.authors {
            background: rgba(212, 175, 55, 0.1);
            color: var(--gold);
        }

        .stat-icon.reviewers {
            background: rgba(0, 33, 71, 0.1);
            color: var(--navy);
        }

        .stat-icon.pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .stat-icon .material-icons {
            font-size: 24px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 500;
        }

        /* Tables */
        .dashboard-section {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.08);
            border: 1px solid var(--border);
            margin-bottom: 24px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-family: var(--serif);
            font-size: 20px;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title .material-icons {
            color: var(--gold);
        }

        .view-all-btn {
            color: var(--gold);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s ease;
        }

        .view-all-btn:hover {
            color: var(--gold-dark);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: var(--light-grey);
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-dark);
            border-bottom: 1px solid var(--border);
        }

        .data-table td {
            padding: 16px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .data-table tr:hover {
            background: var(--off-white);
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .name-cell {
            font-weight: 500;
            color: var(--navy);
        }

        .date-cell {
            color: var(--text-mid);
            font-size: 13px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-badge.pending {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
        }

        .status-badge.active {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 16px;
            }

            .data-table {
                font-size: 12px;
            }

            .data-table th,
            .data-table td {
                padding: 8px;
            }
        }

        /* Loading animation */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .loading .material-icons {
            animation: spin 1s linear infinite;
            font-size: 32px;
            color: var(--gold);
        }
    </style>
</head>
<body>
    <!-- Include Admin Navbar -->
    <?php include 'admin-navbar.php'; ?>
    
    <!-- Include Admin Sidebar -->
    <?php include 'admin-sidebar.php'; ?>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <main class="main-content">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card" onclick="window.location.href='authors.php'" style="cursor: pointer;">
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

                <div class="stat-card" onclick="window.location.href='reviewers.php'" style="cursor: pointer;">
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

                <div class="stat-card" onclick="window.location.href='current_issues.php'" style="cursor: pointer;">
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

    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>
