<?php
/**
 * Author login card for Submit Manuscript page.
 * Expects portal session already started (BJIKS_PORTAL).
 */

$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$authLoginProcess = $webBase . '/auth/backend/login_process.php';
$forgotHref = $webBase . '/auth/frontend/forgot-password.php';
$registerHref = $webBase . '/auth/frontend/register.php';
$submissionHref = $webBase . '/public/author/frontend/submission/';
$dashboardHref = $webBase . '/public/author/frontend/dashboard/';
$returnTo = $webBase . '/public/pages/submit-manuscript/';
$guidelinesHref = $webBase . '/public/pages/submission-guidelines/';
$wordFormatHref = $webBase . '/public/pages/submission-guidelines/word-article-format/';

$author_login_error = '';
if (!empty($_SESSION['author_login_error'])) {
    $author_login_error = (string) $_SESSION['author_login_error'];
    unset($_SESSION['author_login_error']);
} elseif (!empty($_SESSION['portal_login_error'])) {
    $author_login_error = (string) $_SESSION['portal_login_error'];
    unset($_SESSION['portal_login_error']);
}

$is_author_logged_in = isset($_SESSION['user_id'])
    && ($_SESSION['role'] ?? '') === 'author'
    && (int) $_SESSION['user_id'] > 0;

$author_display = trim((string) ($_SESSION['full_name'] ?? 'Author'));
?>
<link rel="stylesheet" href="./author-login/assets/css/author-login.css">

<div class="author-login-card" id="authorLoginCard">
  <?php if ($is_author_logged_in): ?>
    <div class="login-card-title">Welcome back</div>
    <div class="login-card-sub">
      Signed in as <strong><?php echo htmlspecialchars($author_display, ENT_QUOTES, 'UTF-8'); ?></strong>.
      Continue to the author portal to submit or track manuscripts.
    </div>
    <a class="btn-login-portal" href="<?php echo htmlspecialchars($submissionHref, ENT_QUOTES, 'UTF-8'); ?>">
      Submit Manuscript
    </a>
    <a class="forgot-link" href="<?php echo htmlspecialchars($dashboardHref, ENT_QUOTES, 'UTF-8'); ?>">
      Go to Author Dashboard
    </a>
  <?php else: ?>
    <div class="login-card-title">Author Login</div>
    <div class="login-card-sub">Sign in to submit a new manuscript or track the status of your current research.</div>

    <?php if ($author_login_error !== ''): ?>
    <div class="login-error" role="alert"><?php echo htmlspecialchars($author_login_error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($authLoginProcess, ENT_QUOTES, 'UTF-8'); ?>" id="submitManuscriptAuthorLogin" novalidate>
      <input type="hidden" name="role" value="author">
      <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="redirect" value="public/author/frontend/submission/">

      <label class="lc-label" for="lc-email">Email</label>
      <input class="lc-input" type="email" id="lc-email" name="login_identifier"
             placeholder="Enter your email" autocomplete="email" required>

      <label class="lc-label" for="lc-pass">Password</label>
      <div class="lc-pw-wrap">
        <input class="lc-input lc-input-pw" type="password" id="lc-pass" name="password"
               placeholder="••••••••" autocomplete="current-password" required>
        <button type="button" class="lc-pw-toggle" id="lcPwToggle" aria-label="Show password">
          <span class="material-icons" id="lcPwIcon">visibility</span>
        </button>
      </div>

      <button type="submit" class="btn-login-portal">Login to Portal</button>
    </form>

    <a href="<?php echo htmlspecialchars($forgotHref, ENT_QUOTES, 'UTF-8'); ?>" class="forgot-link">Forgot password?</a>
    <div class="new-author-label">New Author?</div>
    <a class="btn-create-account" href="<?php echo htmlspecialchars($registerHref, ENT_QUOTES, 'UTF-8'); ?>">Create New Account</a>
  <?php endif; ?>
</div>

<div class="author-resource-links" aria-label="Author resources">
  <a class="btn-resource" href="<?php echo htmlspecialchars($guidelinesHref, ENT_QUOTES, 'UTF-8'); ?>">
    Submission Guidelines
  </a>
  <a class="btn-resource btn-resource-sub" href="<?php echo htmlspecialchars($wordFormatHref, ENT_QUOTES, 'UTF-8'); ?>">
    Word Article Format
  </a>
</div>

<script src="./author-login/assets/js/author-login.js" defer></script>
