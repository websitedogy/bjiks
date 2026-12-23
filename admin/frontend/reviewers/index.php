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
require_once __DIR__ . '/../../includes/reviewer-delete.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_reviewer') {
    if (!$conn instanceof mysqli) {
        $_SESSION['admin_error'] = 'Database connection not available.';
    } else {
        $result = bjiks_admin_delete_reviewer($conn, (int) ($_POST['reviewer_id'] ?? 0));
        if ($result['ok']) {
            $_SESSION['admin_success'] = $result['message'];
        } else {
            $_SESSION['admin_error'] = $result['message'];
        }
    }

    $redirect = '../reviewers/?page=' . max(1, (int) ($_POST['return_page'] ?? 1));
    $return_search = trim((string) ($_POST['return_search'] ?? ''));
    if ($return_search !== '') {
        $redirect .= '&search=' . urlencode($return_search);
    }
    header('Location: ' . $redirect);
    exit;
}

// Get reviewers data with pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$per_page = 5;

// Search functionality
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$where_clause = '';
if (!empty($search)) {
    $where_clause = "WHERE (full_name LIKE '%$search%' OR email LIKE '%$search%' OR affiliation LIKE '%$search%' OR area_of_specialization LIKE '%$search%')";
}

// Get total reviewers count
$count_query = "SELECT COUNT(*) as total FROM reviewers $where_clause";
$total_result = $conn->query($count_query);
$total_reviewers = (int) $total_result->fetch_assoc()['total'];
$total_pages = max(1, (int) ceil($total_reviewers / $per_page));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = ($page - 1) * $per_page;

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
    

<link rel="stylesheet" href="./assets/css/reviewers.css">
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
                    <span class="material-icons">science</span>
                    Reviewers Management
                </h1>
                <div class="page-actions">
                    <div class="search-box">
                        <span class="material-icons">search</span>
                        <input type="text" id="reviewerSearchInput" placeholder="Search reviewers..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <button type="button" class="btn-primary" onclick="openAddReviewerModal()">
                        <span class="material-icons">person_add</span>
                        Add Reviewer
                    </button>
                    <a href="../dashboard/" class="btn-primary" style="background: var(--gold); color: var(--navy);">
                        <span class="material-icons">arrow_back</span>
                        Dashboard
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
                                            <form method="POST" action="../../backend/impersonation/login-as-user.php" class="login-as-form" target="_blank"
                                                  onsubmit="return confirm('Login as <?php echo htmlspecialchars($reviewer['full_name'], ENT_QUOTES, 'UTF-8'); ?>? The reviewer dashboard will open in a new tab.');">
                                                <input type="hidden" name="role" value="reviewer">
                                                <input type="hidden" name="user_id" value="<?php echo (int) $reviewer['id']; ?>">
                                                <input type="hidden" name="return_to" value="../../frontend/reviewers/?page=<?php echo (int) $page; ?>&search=<?php echo urlencode($search); ?>">
                                                <button type="submit" class="btn-action login-as">
                                                    <span class="material-icons" style="font-size: 14px;">login</span>
                                                    Login as User
                                                </button>
                                            </form>
                                            <form method="POST" action="../reviewers/" class="delete-reviewer-form"
                                                  onsubmit="return confirm('Delete <?php echo htmlspecialchars($reviewer['full_name'], ENT_QUOTES, 'UTF-8'); ?>? This removes their assignments and reviews. This cannot be undone.');">
                                                <input type="hidden" name="action" value="delete_reviewer">
                                                <input type="hidden" name="reviewer_id" value="<?php echo (int) $reviewer['id']; ?>">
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
                            <a href="../reviewers/" class="btn-primary">
                                <span class="material-icons">clear</span>
                                Clear Search
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Add Reviewer Modal -->
    <div class="modal-overlay" id="addReviewerModal">
        <div class="modal-box">
            <h3>Add New Reviewer</h3>
            <p class="sub">Create a reviewer account with name, email, and password. The reviewer can log in immediately.</p>
            <form method="POST" action="../../backend/reviewers/add.php" id="addReviewerForm">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required placeholder="e.g. Dr. Srinivas Katherasala">
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required placeholder="reviewer@university.edu">
                </div>
                <div class="form-group">
                    <label for="password">Password *</label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password" required minlength="8" placeholder="Minimum 8 characters" autocomplete="new-password">
                        <button type="button" class="pw-toggle" onclick="togglePw('password', this)" aria-label="Show password">
                            <span class="material-icons">visibility</span>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <div class="pw-wrap">
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8" placeholder="Re-enter password" autocomplete="new-password">
                        <button type="button" class="pw-toggle" onclick="togglePw('confirm_password', this)" aria-label="Show password">
                            <span class="material-icons">visibility</span>
                        </button>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeAddReviewerModal()">Cancel</button>
                    <button type="submit" class="btn-submit-reviewer">Create Reviewer</button>
                </div>
            </form>
        </div>
    </div>

    

<script>
/* Inline fallback — works even if external reviewers.js is cached/old */
function openAddReviewerModal() {
    var modal = document.getElementById('addReviewerModal');
    if (modal) modal.classList.add('show');
}
function closeAddReviewerModal() {
    var modal = document.getElementById('addReviewerModal');
    if (modal) modal.classList.remove('show');
}
function togglePw(id, btn) {
    var input = document.getElementById(id);
    if (!input || !btn) return;
    var icon = btn.querySelector('.material-icons');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) icon.textContent = 'visibility_off';
        btn.setAttribute('aria-label', 'Hide password');
    } else {
        input.type = 'password';
        if (icon) icon.textContent = 'visibility';
        btn.setAttribute('aria-label', 'Show password');
    }
}
(function () {
    function boot() {
        var modal = document.getElementById('addReviewerModal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeAddReviewerModal();
            });
        }
        try {
            if (new URLSearchParams(window.location.search).get('add') === '1') {
                openAddReviewerModal();
            }
        } catch (err) {}
        var form = document.getElementById('addReviewerForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                var pw = document.getElementById('password');
                var cpw = document.getElementById('confirm_password');
                if (pw && cpw && pw.value !== cpw.value) {
                    e.preventDefault();
                    alert('Passwords do not match.');
                }
            });
        }
        var searchInput = document.getElementById('reviewerSearchInput');
        if (searchInput) {
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    window.location.href = '?search=' + encodeURIComponent(searchInput.value);
                }
            });
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
</script>
<script src="../../includes/assets/js/table-pan.js"></script>
<script src="./assets/js/reviewers.js?v=20260731"></script>
</body>
</html>
