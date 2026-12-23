<?php
// Start session and check authentication
session_start();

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
require_once __DIR__ . '/../../includes/author-delete.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_author') {
    if (!$conn instanceof mysqli) {
        $_SESSION['admin_error'] = 'Database connection not available.';
    } else {
        $result = bjiks_admin_delete_author($conn, (int) ($_POST['author_id'] ?? 0));
        if ($result['ok']) {
            $_SESSION['admin_success'] = $result['message'];
        } else {
            $_SESSION['admin_error'] = $result['message'];
        }
    }

    $redirect = '../authors/?page=' . max(1, (int) ($_POST['return_page'] ?? 1));
    $return_search = trim((string) ($_POST['return_search'] ?? ''));
    if ($return_search !== '') {
        $redirect .= '&search=' . urlencode($return_search);
    }
    header('Location: ' . $redirect);
    exit;
}

// Get authors data with pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$per_page = 5;

// Search functionality
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$where_clause = '';
if (!empty($search)) {
    $where_clause = "WHERE (given_name LIKE '%$search%' OR family_name LIKE '%$search%' OR email LIKE '%$search%' OR affiliation LIKE '%$search%')";
}

// Get total authors count
$count_query = "SELECT COUNT(*) as total FROM authors $where_clause";
$total_result = $conn->query($count_query);
$total_authors = (int) $total_result->fetch_assoc()['total'];
$total_pages = max(1, (int) ceil($total_authors / $per_page));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

// Get authors data
$query = "SELECT id, prefix, given_name, family_name, designation, affiliation, email, mobile, country, orcid_id, user_id, registration_date, status FROM authors $where_clause ORDER BY registration_date DESC LIMIT $per_page OFFSET $offset";
$authors = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authors Management - BJIKS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/authors.css">
</head>
<body>
    <!-- Include Admin Navbar -->
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>
    
    <!-- Include Admin Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <main class="main-content">
            <?php if (!empty($_SESSION['admin_success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?></div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['admin_error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?></div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <span class="material-icons">edit</span>
                    Authors Management
                </h1>
                <div class="page-actions">
                    <div class="search-box">
                        <span class="material-icons">search</span>
                        <input type="text" placeholder="Search authors..." value="<?php echo htmlspecialchars($search); ?>" 
                               onchange="window.location.href='?search=' + encodeURIComponent(this.value)">
                    </div>
                    <a href="../dashboard/" class="btn-primary">
                        <span class="material-icons">arrow_back</span>
                        Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Authors Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Registered Authors</h2>
                    <div class="table-info">
                        Total: <?php echo number_format($total_authors); ?> authors
                    </div>
                </div>

                <?php if ($authors->num_rows > 0): ?>
                    <table class="authors-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Prefix</th>
                                <th>Given Name</th>
                                <th>Family Name</th>
                                <th>Designation</th>
                                <th>Affiliation</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Country</th>
                                <th>ORCID ID</th>
                                <th>User ID</th>
                                <th>Status</th>
                                <th>Registration Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($author = $authors->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($author['id']); ?></td>
                                    <td><?php echo htmlspecialchars($author['prefix']); ?></td>
                                    <td><?php echo htmlspecialchars($author['given_name']); ?></td>
                                    <td><?php echo htmlspecialchars($author['family_name']); ?></td>
                                    <td><?php echo htmlspecialchars($author['designation']); ?></td>
                                    <td><?php echo htmlspecialchars($author['affiliation']); ?></td>
                                    <td><?php echo htmlspecialchars($author['email']); ?></td>
                                    <td><?php echo htmlspecialchars($author['mobile']); ?></td>
                                    <td><?php echo htmlspecialchars($author['country']); ?></td>
                                    <td><?php echo htmlspecialchars($author['orcid_id'] ?: 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($author['user_id']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $author['status']; ?>">
                                            <?php echo ucfirst($author['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y H:i', strtotime($author['registration_date'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php
                                            $author_display_name = trim(($author['given_name'] ?? '') . ' ' . ($author['family_name'] ?? ''));
                                            if ($author_display_name === '') {
                                                $author_display_name = $author['email'] ?? 'Author';
                                            }
                                            ?>
                                            <form method="POST" action="../../backend/impersonation/login-as-user.php" class="login-as-form" target="_blank"
                                                  onsubmit="return confirm('Login as <?php echo htmlspecialchars($author_display_name, ENT_QUOTES, 'UTF-8'); ?>? The author dashboard will open in a new tab.');">
                                                <input type="hidden" name="role" value="author">
                                                <input type="hidden" name="user_id" value="<?php echo (int) $author['id']; ?>">
                                                <input type="hidden" name="return_to" value="../../frontend/authors/?page=<?php echo (int) $page; ?>&search=<?php echo urlencode($search); ?>">
                                                <button type="submit" class="btn-action login-as">
                                                    <span class="material-icons" style="font-size: 14px;">login</span>
                                                    Login as User
                                                </button>
                                            </form>
                                            <form method="POST" action="../authors/" class="delete-author-form"
                                                  onsubmit="return confirm('Delete <?php echo htmlspecialchars($author_display_name, ENT_QUOTES, 'UTF-8'); ?>? This removes their manuscripts and related records. This cannot be undone.');">
                                                <input type="hidden" name="action" value="delete_author">
                                                <input type="hidden" name="author_id" value="<?php echo (int) $author['id']; ?>">
                                                <input type="hidden" name="return_page" value="<?php echo (int) $page; ?>">
                                                <input type="hidden" name="return_search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                                                <button type="submit" class="btn-action delete">
                                                    <span class="material-icons" style="font-size: 14px;">delete</span>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        <div class="pagination-info">
                            Showing <?php echo ($offset + 1); ?> to <?php echo min($offset + $per_page, $total_authors); ?> of <?php echo $total_authors; ?> authors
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
                        <h3>No authors found</h3>
                        <p><?php echo !empty($search) ? 'No authors match your search criteria.' : 'No authors have registered yet.'; ?></p>
                        <?php if (!empty($search)): ?>
                            <a href="../authors/" class="btn-primary">
                                <span class="material-icons">clear</span>
                                Clear Search
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    

<script src="../../includes/assets/js/table-pan.js"></script>
<script src="./assets/js/authors.js"></script>
</body>
</html>
