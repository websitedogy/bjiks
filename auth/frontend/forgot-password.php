<?php
require_once __DIR__ . '/../includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../includes/password-reset.php';

$message = '';
$error = '';
$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string) ($_POST['login_identifier'] ?? ''));

    if ($identifier === '') {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!($conn instanceof mysqli) || $conn->connect_error) {
        $error = 'Service temporarily unavailable. Please try again later.';
    } else {
        // Always show the same success message to avoid account enumeration.
        $sent = true;
        $message = 'If an account exists for that email, a password reset link has been sent. Please check your inbox and spam folder.';

        $account = bjiks_password_reset_find_account($conn, $identifier);
        if ($account) {
            $token = bjiks_password_reset_create_token($conn, $account);
            if ($token) {
                bjiks_password_reset_send_email($account, $token);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password – BJIKS Portal | RASA</title>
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
    --text-light: #888;
    --white: #fff;
    --serif: 'Playfair Display', Georgia, serif;
    --sans: 'DM Sans', system-ui, sans-serif;
    --error: #b83232;
    --radius: 10px;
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
    color: var(--text-dark);
    background: #fff;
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
      <h1 class="card-title">Forgot Password</h1>
      <p class="card-subtitle">Enter your email and we will send a password reset link.</p>
      <div class="header-divider"></div>
    </div>

    <?php if ($error !== ''): ?>
    <div class="alert error">
      <span class="material-icons" style="font-size:18px;">warning</span>
      <span><?php echo htmlspecialchars($error); ?></span>
    </div>
    <?php endif; ?>

    <?php if ($sent): ?>
    <div class="alert success">
      <span class="material-icons" style="font-size:18px;">mark_email_read</span>
      <span><?php echo htmlspecialchars($message); ?></span>
    </div>
    <a class="back-link" href="login.php">&larr; Back to Sign In</a>
    <?php else: ?>
    <form method="POST" action="forgot-password.php" novalidate>
      <div class="field">
        <label for="login_identifier">Email</label>
        <input type="email" id="login_identifier" name="login_identifier"
               placeholder="Enter your email"
               value="<?php echo htmlspecialchars((string) ($_POST['login_identifier'] ?? '')); ?>"
               autocomplete="email" required>
      </div>
      <button type="submit" class="btn-submit">
        <span class="material-icons">mail</span>
        Send Reset Link
      </button>
    </form>
    <a class="back-link" href="login.php">&larr; Back to Sign In</a>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../../footer.php'; ?>
</body>
</html>
