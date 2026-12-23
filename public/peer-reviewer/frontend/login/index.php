<?php
require_once dirname(__DIR__, 4) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 4) . '/auth/includes/url-helpers.php';
require_once dirname(__DIR__, 4) . '/auth/database/db.php';


if (isset($_GET['email']) || isset($_GET['password'])) {
    header('Location: ./');
    exit;
}

$next = bjiks_sanitize_reviewer_redirect($_GET['next'] ?? $_GET['redirect'] ?? 'public/peer-reviewer/frontend/dashboard/');
$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$nextUrl = (preg_match('#^https?://#i', $next))
    ? $next
    : (($webBase === '' ? '' : $webBase) . '/' . ltrim($next, '/'));
$has_assignment_redirect = isset($_GET['manuscript_id']) || (isset($_GET['next']) && str_contains((string) $_GET['next'], 'evaluation'));

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'reviewer') {
    header('Location: ' . $nextUrl);
    exit;
}

$login_error = '';
if (isset($_SESSION['reviewer_login_error'])) {
    $login_error = $_SESSION['reviewer_login_error'];
    unset($_SESSION['reviewer_login_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Reviewer Sign In — BJIKS | Bharat Journal of Integrated Knowledge Systems</title>
<meta name="description" content="Secure sign-in for BJIKS peer reviewers. Access assigned manuscripts and submit confidential evaluations."/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>

    <link rel="stylesheet" href="./assets/css/login.css">
</head>
<body>

<div class="page">

  <!-- Left: Official branding -->
  <aside class="brand-panel" aria-label="BJIKS Reviewer Portal">
    <div class="brand-top">
      <a href="../../../../index.php" title="Return to BJIKS homepage">
        <img src="../../../assets/images/logo.jpeg" alt="BJIKS" class="brand-logo"/>
      </a>
      <div class="brand-org">
        <strong>BJIKS</strong>
        Refined-Research &amp; Analytical Support Associates Private Limited (RASA)
      </div>
    </div>

    <div class="brand-main">
      <div class="brand-eyebrow">Peer Review Portal</div>
      <h1>Confidential <em>Reviewer</em> Access</h1>
      <p>Authorized reviewers may sign in to access assigned manuscripts, submit evaluations, and uphold the editorial standards of the Bharat Journal of Integrated Knowledge Systems.</p>
      <ul class="brand-points">
        <li>
          <span class="material-icons" aria-hidden="true">verified_user</span>
          <span>Double-blind peer review with strict confidentiality protocols</span>
        </li>
        <li>
          <span class="material-icons" aria-hidden="true">assignment</span>
          <span>View manuscripts assigned to you by the editorial office</span>
        </li>
        <li>
          <span class="material-icons" aria-hidden="true">gavel</span>
          <span>Submit structured recommendations per BJIKS review policy</span>
        </li>
      </ul>
    </div>

    <div class="brand-foot">
      &copy; <?php echo date('Y'); ?> BJIKS &middot; Published by Refined-Research &amp; Analytical Support Associates Private Limited (RASA), Hyderabad<br/>
      <a href="../../../../index.php">Journal Homepage</a> &middot;
      <a href="../reviewer.php">Reviewer Information</a> &middot;
      <a href="../contact.php">Editorial Contact</a>
    </div>
  </aside>

  <!-- Right: Sign-in form -->
  <main class="login-panel">
    <div class="login-panel-inner">

      <div class="login-mobile-brand">
        <a href="../../../../index.php"><img src="../../../assets/images/logo.jpeg" alt="BJIKS Logo"/></a>
        <h2>BJIKS Reviewer Portal</h2>
        <p>Bharat Journal of Integrated Knowledge Systems</p>
      </div>

      <div class="login-card">
        <div class="login-card-header">
          <h2>Sign In</h2>
          <p>Enter your registered reviewer credentials to access the dashboard.</p>
        </div>

        <?php if ($has_assignment_redirect): ?>
        <div class="assignment-notice" role="status">
          <span class="material-icons" aria-hidden="true">mail_outline</span>
          <span>You have been invited to review a manuscript. After signing in, your assignment will open automatically.</span>
        </div>
        <?php endif; ?>

        <?php if ($login_error !== ''): ?>
        <div class="login-alert" role="alert">
          <span class="material-icons" aria-hidden="true">error_outline</span>
          <span><?php echo htmlspecialchars($login_error); ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="../../backend/login/process.php" autocomplete="on" novalidate>
          <input type="hidden" name="next" value="<?php echo htmlspecialchars($next, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="return_to" value="./">

          <div class="form-group">
            <label for="reviewer-login-id">Email</label>
            <div class="input-wrap">
              <span class="material-icons field-icon" aria-hidden="true">email</span>
              <input type="email" id="reviewer-login-id" name="login_identifier"
                     placeholder="Enter your email" autocomplete="email" required/>
            </div>
          </div>

          <div class="form-group">
            <label for="reviewer-password">Password</label>
            <div class="input-wrap">
              <span class="material-icons field-icon" aria-hidden="true">lock</span>
              <input type="password" id="reviewer-password" name="password" placeholder="Enter your password" autocomplete="current-password" required/>
              <button type="button" class="pw-toggle" onclick="togglePw()" aria-label="Show password">
                <span class="material-icons" id="pwIcon">visibility</span>
              </button>
            </div>
          </div>

          <div class="form-options">
            <a href="../../../../auth/frontend/forgot-password.php" class="forgot-link">Forgot password?</a>
          </div>

          <button type="submit" class="login-btn">
            <span class="material-icons" style="font-size:20px;">login</span>
            Sign In to Dashboard
          </button>
        </form>

        <div class="login-divider">Reviewer Resources</div>

        <div class="login-links">
          <a href="../../../../auth/frontend/register.php">New reviewer? <strong>Apply to join the panel</strong></a>
          <a href="../public/pages/submission-guidelines/">Read <strong>Author &amp; Reviewer Guidelines</strong></a>
          <a href="../contact.php">Need assistance? <strong>Contact Editorial Office</strong></a>
        </div>
      </div>

      <div class="login-panel-foot">
        Secure portal for authorized BJIKS peer reviewers only.<br/>
        <a href="../../../../index.php">&larr; Return to Journal Website</a>
      </div>

    </div>
  </main>

</div>


    <script src="./assets/js/login.js"></script>
</body>
</html>
