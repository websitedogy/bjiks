<?php
require_once __DIR__ . '/../includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../includes/password-reset.php';

$raw_token = (string) ($_GET['token'] ?? $_POST['token'] ?? '');
$token = bjiks_password_reset_normalize_token($raw_token);
$error = '';
$success = '';
$token_row = null;

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $error = 'Service temporarily unavailable. Please try again later.';
} elseif ($token === '') {
    $error = 'Invalid or missing reset link.';
} else {
    $token_row = bjiks_password_reset_find_token($conn, $token);
    if (!$token_row) {
        $error = 'This reset link is invalid or has expired. Please request a new one.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token_row && $error === '') {
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if ($password === '' || $confirm === '') {
        $error = 'Please enter and confirm your new password.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $result = bjiks_password_reset_update_password($conn, $token_row, $password);
        if ($result['ok']) {
            $success = $result['message'];
            $token_row = null;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password – BJIKS Portal | RASA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link rel="stylesheet" href="./assets/css/login.css">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --navy: #002147;
    --navy-dark: #001630;
    --gold: #D4AF37;
    --gold-dark: #A8880F;
    --off-white: #F8F6F0;
    --border: #E4DFC8;
    --text-dark: #1A1A1A;
    --text-mid: #555;
    --white: #fff;
    --serif: 'Playfair Display', Georgia, serif;
    --sans: 'DM Sans', system-ui, sans-serif;
    --error: #b83232;
    --shadow: 0 4px 24px rgba(0,33,71,.10);
  }
  .container{max-width:1060px;margin:0 auto;padding:0 24px;}
  body {
    font-family: var(--sans);
    background: var(--off-white);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  .main-content {
    flex: 1;
    padding: 48px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .login-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: var(--shadow);
    width: 100%;
    max-width: 460px;
    padding: clamp(28px, 6vw, 48px);
  }
  .card-header { text-align: center; margin-bottom: 28px; }
  .card-title {
    font-family: var(--serif);
    font-size: 28px;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 6px;
  }
  .card-subtitle { font-size: 13px; color: var(--text-mid); line-height: 1.55; }
  .header-divider {
    width: 50px; height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-dark));
    border-radius: 99px;
    margin: 14px auto 0;
  }
  .field { margin-bottom: 18px; }
  .field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--navy);
    margin-bottom: 6px;
  }
  .field input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-family: var(--sans);
    font-size: 14px;
  }
  .field input:focus {
    outline: none;
    border-color: var(--navy);
    box-shadow: 0 0 0 3px rgba(0,33,71,.08);
  }
  .btn-submit {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 16px;
    border: none;
    border-radius: 8px;
    background: var(--navy);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    font-family: var(--sans);
    cursor: pointer;
  }
  .btn-submit:hover { background: var(--navy-dark); }
  .alert {
    display: flex;
    gap: 8px;
    align-items: flex-start;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 18px;
  }
  .alert.error { background: #fdecec; color: var(--error); border: 1px solid #f5c2c2; }
  .alert.success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
  .back-link {
    display: block;
    text-align: center;
    margin-top: 18px;
    font-size: 13px;
    color: var(--navy);
    font-weight: 600;
    text-decoration: none;
  }
  .back-link:hover { text-decoration: underline; }
  .hint { font-size: 12px; color: var(--text-mid); margin-top: -8px; margin-bottom: 16px; }
</style>
</head>
<body>
<?php
define('BJIKS_SKIP_PAGE_LOADER', true);
include __DIR__ . '/../../navbar.php';
?>

<div class="main-content">
  <div class="login-card">
    <div class="card-header">
      <h1 class="card-title">Reset Password</h1>
      <p class="card-subtitle">Choose a new password for your BJIKS account.</p>
      <div class="header-divider"></div>
    </div>

    <?php if ($error !== ''): ?>
    <div class="alert error">
      <span class="material-icons" style="font-size:18px;">warning</span>
      <span><?php echo htmlspecialchars($error); ?></span>
    </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
    <div class="alert success">
      <span class="material-icons" style="font-size:18px;">check_circle</span>
      <span><?php echo htmlspecialchars($success); ?></span>
    </div>
    <a class="back-link" href="login.php">Sign In Now &rarr;</a>
    <?php elseif ($token_row): ?>
    <form method="POST" action="reset-password.php" novalidate>
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
      <div class="field">
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" minlength="8"
               placeholder="Minimum 8 characters" autocomplete="new-password" required>
      </div>
      <p class="hint">Use at least 8 characters.</p>
      <div class="field">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="8"
               placeholder="Re-enter new password" autocomplete="new-password" required>
      </div>
      <button type="submit" class="btn-submit">
        <span class="material-icons">lock_reset</span>
        Update Password
      </button>
    </form>
    <a class="back-link" href="login.php">&larr; Back to Sign In</a>
    <?php else: ?>
    <a class="back-link" href="forgot-password.php">Request a new reset link &rarr;</a>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../../footer.php'; ?>
</body>
</html>
