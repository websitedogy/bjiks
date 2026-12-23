<?php
require_once __DIR__ . '/../includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once __DIR__ . '/../includes/portal-auth.php';
require_once __DIR__ . '/../includes/url-helpers.php';

$initial_role = 'author';
$initial_error = '';
$author_redirect = bjiks_sanitize_author_redirect($_GET['redirect'] ?? null);
$reviewer_next = bjiks_sanitize_reviewer_redirect($_GET['next'] ?? null);

if (!empty($_SESSION['author_login_error'])) {
  $initial_role = 'author';
  $initial_error = (string) $_SESSION['author_login_error'];
  unset($_SESSION['author_login_error']);
} elseif (!empty($_SESSION['reviewer_login_error'])) {
  $initial_role = 'reviewer';
  $initial_error = (string) $_SESSION['reviewer_login_error'];
  unset($_SESSION['reviewer_login_error']);
} elseif (!empty($_SESSION['portal_login_error'])) {
  $initial_error = (string) $_SESSION['portal_login_error'];
  unset($_SESSION['portal_login_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In – BJIKS Portal | RASA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="./assets/css/login.css">
</head>
<body>

<?php
define('BJIKS_SKIP_PAGE_LOADER', true);
$nav_base = '../../';
$footer_base = '../../';
include __DIR__ . '/../../navbar.php';
?>

<!-- ── Main Content ── -->
<div class="main-content">
  <div class="login-card">

    <!-- Card Header -->
    <div class="card-header">
      <h1 class="card-title">Welcome Back</h1>
      <p class="card-subtitle">Sign in to access your BJIKS dashboard</p>
      <div class="header-divider"></div>
    </div>

    <!-- Role Tabs -->
    <div class="role-tabs">
      <button type="button" class="role-tab <?php echo $initial_role === 'author' ? 'active' : ''; ?>" id="tabAuthor" onclick="switchTab('author')">
        <span class="material-icons tab-icon">edit</span>
        <span class="tab-label">Author</span>
        <span class="tab-desc">Access submissions</span>
      </button>
      <button type="button" class="role-tab <?php echo $initial_role === 'reviewer' ? 'active' : ''; ?>" id="tabReviewer" onclick="switchTab('reviewer')">
        <span class="material-icons tab-icon">science</span>
        <span class="tab-label">Peer Reviewer</span>
        <span class="tab-desc">Review manuscripts</span>
      </button>
    </div>

    <!-- Error Alert -->
    <div class="alert-error" id="alertError">
      <span class="material-icons" style="font-size:18px;">warning</span>
      <span id="errorMsg"><?php echo htmlspecialchars($initial_error !== '' ? $initial_error : 'Invalid email or password. Please try again.', ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <!-- Login Form -->
    <form id="loginForm" method="POST" action="../backend/login_process.php" novalidate>
      <input type="hidden" name="role" id="loginRole" value="<?php echo htmlspecialchars($initial_role, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="return_to" value="../frontend/login.php">
      <input type="hidden" name="redirect" id="authorRedirect" value="<?php echo htmlspecialchars($author_redirect, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="next" id="reviewerNext" value="<?php echo htmlspecialchars($reviewer_next, ENT_QUOTES, 'UTF-8'); ?>">

      <div class="section-label">Login Credentials</div>

      <div class="field">
        <label>Email</label>
        <input type="email" name="login_identifier" id="loginIdentifier"
               placeholder="Enter your email"
               autocomplete="email">
      </div>

      <div class="field">
        <label>Password</label>
        <div class="pw-wrap">
          <input type="password" name="password" id="password"
                 placeholder="Enter your password"
                 autocomplete="current-password">
          <button type="button" class="pw-toggle" onclick="togglePw()">
            <span class="material-icons" id="pwIcon">visibility</span>
          </button>
        </div>
      </div>

      <div class="forgot-row">
        <a href="forgot-password.php">Forgot password?</a>
      </div>

      <button type="submit" class="btn-submit" id="loginBtn">
        <span class="material-icons">login</span>
        <span id="loginBtnText">Sign In as Author</span>
      </button>
    </form>

    <div class="divider"><span>New to BJIKS?</span></div>

    <p class="register-link">
      Don't have an account? &nbsp;<a href="register.php">Register here &rarr;</a>
    </p>

  </div>
</div>

<?php include __DIR__ . '/../../footer.php'; ?>

<script>
window.BJIKS_LOGIN = {
  initialRole: <?php echo json_encode($initial_role === 'reviewer' ? 'reviewer' : 'author'); ?>,
  showError: <?php echo $initial_error !== '' ? 'true' : 'false'; ?>,
  authorRedirect: <?php echo json_encode($author_redirect); ?>,
  reviewerNext: <?php echo json_encode($reviewer_next); ?>
};
</script>
<script src="./assets/js/login.js"></script>
</body>
</html>