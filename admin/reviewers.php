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

// Get reviewers data with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$where_clause = '';
if (!empty($search)) {
    $where_clause = "WHERE (full_name LIKE '%$search%' OR email LIKE '%$search%' OR affiliation LIKE '%$search%' OR area_of_specialization LIKE '%$search%')";
}

// Get total reviewers count
$count_query = "SELECT COUNT(*) as total FROM reviewers $where_clause";
$total_result = $conn->query($count_query);
$total_reviewers = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_reviewers / $per_page);

// Get reviewers data
$query = "SELECT id, prefix, full_name, designation, academic_qualifications, affiliation, area_of_specialization, research_interests, research_experience, scholar_profile, email, mobile, country, user_id, registration_date, status FROM reviewers $where_clause ORDER BY registration_date DESC LIMIT $per_page OFFSET $offset";
$reviewers = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviewers Management - BJIKS Admin</title>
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-title {
            font-family: var(--serif);
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title .material-icons {
            color: var(--gold);
            font-size: 32px;
        }

        .page-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 10px 16px 10px 40px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            width: 250px;
            background: var(--white);
            transition: border-color 0.2s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .search-box .material-icons {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-mid);
            font-size: 20px;
        }

        .btn-primary {
            background: var(--navy);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary:hover {
            background: var(--navy-dark);
            transform: translateY(-1px);
        }

        /* Table Container */
        .table-container {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 33, 71, 0.08);
            border: 1px solid var(--border);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .table-info {
            font-size: 14px;
            color: var(--text-mid);
        }

        /* Responsive Table */
        .reviewers-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1600px;
        }

        .reviewers-table th {
            background: var(--light-grey);
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-dark);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .reviewers-table td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }

        .reviewers-table tr:hover {
            background: var(--off-white);
        }

        .reviewers-table tr:last-child td {
            border-bottom: none;
        }

        .reviewer-name {
            font-weight: 500;
            color: var(--text-dark);
        }

        .reviewer-email {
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

        .status-badge.approved {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .status-badge.active {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .status-badge.suspended {
            background: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-mid);
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
        }

        .btn-action:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .btn-action.edit:hover {
            border-color: var(--navy);
            color: var(--navy);
        }

        .btn-action.delete:hover {
            border-color: #dc3545;
            color: #dc3545;
        }

        .btn-action.approve:hover {
            border-color: #28a745;
            color: #28a745;
        }

        /* Specialization Badge */
        .specialization-badge {
            background: rgba(0, 33, 71, 0.1);
            color: var(--navy);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 4px;
        }

        /* Research Interest Tags */
        .interest-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .interest-tag {
            background: rgba(212, 175, 55, 0.1);
            color: var(--gold-dark);
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 500;
        }

        /* Pagination */
        .pagination {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 16px;
        }

        .pagination-info {
            font-size: 14px;
            color: var(--text-mid);
        }

        .pagination-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .pagination-links a,
        .pagination-links span {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            color: var(--text-dark);
            transition: all 0.2s ease;
        }

        .pagination-links a:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .pagination-links .current {
            background: var(--gold);
            color: var(--navy);
            border-color: var(--gold);
        }

        .pagination-links .disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .reviewers-table {
                min-width: 1400px;
            }

            .reviewers-table th,
            .reviewers-table td {
                padding: 10px 12px;
                font-size: 12px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 16px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-title {
                font-size: 24px;
            }

            .search-box input {
                width: 200px;
            }

            .page-actions {
                width: 100%;
                justify-content: space-between;
            }

            .pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .reviewers-table th,
            .reviewers-table td {
                padding: 8px;
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .search-box input {
                width: 100%;
            }

            .page-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn-primary {
                width: 100%;
                justify-content: center;
            }

            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }

            .btn-action {
                font-size: 10px;
                padding: 4px 6px;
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
            padding: 60px;
        }

        .loading .material-icons {
            animation: spin 1s linear infinite;
            font-size: 32px;
            color: var(--gold);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-mid);
        }

        .empty-state .material-icons {
            font-size: 48px;
            color: var(--border);
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .empty-state p {
            font-size: 14px;
            margin-bottom: 20px;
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
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <span class="material-icons">science</span>
                    Reviewers Management
                </h1>
                <div class="page-actions">
                    <div class="search-box">
                        <span class="material-icons">search</span>
                        <input type="text" placeholder="Search reviewers..." value="<?php echo htmlspecialchars($search); ?>" 
                               onchange="window.location.href='?search=' + encodeURIComponent(this.value)">
                    </div>
                    <a href="dashboard.php" class="btn-primary">
                        <span class="material-icons">arrow_back</span>
                        Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Reviewers Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Registered Reviewers</h2>
                    <div class="table-info">
                        Total: <?php echo number_format($total_reviewers); ?> reviewers
                    </div>
                </div>

                <?php if ($reviewers->num_rows > 0): ?>
                    <table class="reviewers-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Prefix</th>
                                <th>Full Name</th>
                                <th>Designation</th>
                                <th>Academic Qualifications</th>
                                <th>Affiliation</th>
                                <th>Area of Specialization</th>
                                <th>Research Interests</th>
                                <th>Research Experience</th>
                                <th>Scholar Profile</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Country</th>
                                <th>User ID</th>
                                <th>Status</th>
                                <th>Registration Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($reviewer = $reviewers->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reviewer['id']); ?></td>
                                    <td><?php echo htmlspecialchars($reviewer['prefix']); ?></td>
                                    <td>
                                        <div class="reviewer-name">
                                            <?php echo htmlspecialchars($reviewer['full_name']); ?>
                                        </div>
                                        <div class="reviewer-email">
                                            <?php echo htmlspecialchars($reviewer['email']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($reviewer['designation']); ?></td>
                                    <td><?php echo htmlspecialchars($reviewer['academic_qualifications']); ?></td>
                                    <td><?php echo htmlspecialchars($reviewer['affiliation']); ?></td>
                                    <td>
                                        <div class="specialization-badge">
                                            <?php echo htmlspecialchars($reviewer['area_of_specialization']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="interest-tags">
                                            <?php 
                                            $interests = explode(',', $reviewer['research_interests']);
                                            foreach (array_slice($interests, 0, 3) as $interest): ?>
                                                <span class="interest-tag"><?php echo trim(htmlspecialchars($interest)); ?></span>
                                            <?php endforeach; ?>
                                            <?php if (count($interests) > 3): ?>
                                                <span class="interest-tag">+<?php echo count($interests) - 3; ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($reviewer['research_experience']); ?> years</td>
                                    <td>
                                        <a href="<?php echo htmlspecialchars($reviewer['scholar_profile']); ?>" target="_blank" 
                                           style="color: var(--gold); text-decoration: none; font-size: 12px;">
                                            <span class="material-icons" style="font-size: 14px; vertical-align: middle;">link</span>
                                            View Profile
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($reviewer['email']); ?></td>
                                    <td><?php echo htmlspecialchars($reviewer['mobile']); ?></td>
                                    <td><?php echo htmlspecialchars($reviewer['country']); ?></td>
                                    <td><?php echo htmlspecialchars($reviewer['user_id']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $reviewer['status']; ?>">
                                            <?php echo ucfirst($reviewer['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y H:i', strtotime($reviewer['registration_date'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if ($reviewer['status'] === 'pending'): ?>
                                                <button class="btn-action approve" onclick="approveReviewer(<?php echo $reviewer['id']; ?>)">
                                                    <span class="material-icons" style="font-size: 14px;">check_circle</span>
                                                    Approve
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn-action edit" onclick="editReviewer(<?php echo $reviewer['id']; ?>)">
                                                <span class="material-icons" style="font-size: 14px;">edit</span>
                                                Edit
                                            </button>
                                            <button class="btn-action delete" onclick="deleteReviewer(<?php echo $reviewer['id']; ?>)">
                                                <span class="material-icons" style="font-size: 14px;">delete</span>
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        <div class="pagination-info">
                            Showing <?php echo ($offset + 1); ?> to <?php echo min($offset + $per_page, $total_reviewers); ?> of <?php echo $total_reviewers; ?> reviewers
                        </div>
                        <div class="pagination-links">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                                    <span class="material-icons" style="font-size: 16px; vertical-align: middle;">chevron_left</span>
                                </a>
                            <?php else: ?>
                                <span class="disabled">
                                    <span class="material-icons" style="font-size: 16px; vertical-align: middle;">chevron_left</span>
                                </span>
                            <?php endif; ?>

                            <?php
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            
                            for ($i = $start_page; $i <= $end_page; $i++):
                            ?>
                                <?php if ($i == $page): ?>
                                    <span class="current"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                                    <span class="material-icons" style="font-size: 16px; vertical-align: middle;">chevron_right</span>
                                </a>
                            <?php else: ?>
                                <span class="disabled">
                                    <span class="material-icons" style="font-size: 16px; vertical-align: middle;">chevron_right</span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="empty-state">
                        <span class="material-icons">person_search</span>
                        <h3>No reviewers found</h3>
                        <p><?php echo !empty($search) ? 'No reviewers match your search criteria.' : 'No reviewers have registered yet.'; ?></p>
                        <?php if (!empty($search)): ?>
                            <a href="reviewers.php" class="btn-primary">
                                <span class="material-icons">clear</span>
                                Clear Search
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        // Approve reviewer function
        function approveReviewer(id) {
            if (confirm('Are you sure you want to approve this reviewer?')) {
                // Implement approve functionality here
                console.log('Approve reviewer:', id);
                alert('Approve functionality coming soon!');
            }
        }

        // Edit reviewer function
        function editReviewer(id) {
            // Implement edit functionality here
            console.log('Edit reviewer:', id);
            alert('Edit functionality coming soon!');
        }

        // Delete reviewer function
        function deleteReviewer(id) {
            if (confirm('Are you sure you want to delete this reviewer? This action cannot be undone.')) {
                // Implement delete functionality here
                console.log('Delete reviewer:', id);
                alert('Delete functionality coming soon!');
            }
        }

        // Search functionality
        document.querySelector('.search-box input')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.location.href = '?search=' + encodeURIComponent(this.value);
            }
        });

        // Auto-refresh every 60 seconds
        setInterval(() => {
            if (!document.querySelector('.search-box input:focus')) {
                location.reload();
            }
        }, 60000);
    </script>
</body>
</html>
