<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

$active_nav = 'password';
$breadcrumb_items = [
    ['label' => 'Dashboard', 'url' => $frontend_base . 'dashboard/'],
    ['label' => 'Update Password', 'url' => ''],
];

$password_success = '';
$password_error = '';
if (isset($_SESSION['password_success'])) {
    $password_success = $_SESSION['password_success'];
    unset($_SESSION['password_success']);
}
if (isset($_SESSION['password_error'])) {
    $password_error = $_SESSION['password_error'];
    unset($_SESSION['password_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password – BJIKS Reviewer</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../../includes/assets/css/reviewer-layout.css">
    <link rel="stylesheet" href="./assets/css/update-password.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <?php if ($password_success !== ''): ?>
            <div class="alert alert-success" role="alert">
                <span class="material-icons">check_circle</span>
                <span><?php echo e($password_success); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($password_error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-icons">error_outline</span>
                <span><?php echo e($password_error); ?></span>
            </div>
            <?php endif; ?>

            <div class="form-card">
                <h3>Change Password</h3>
                <p>Enter your current password, then choose a new password with at least 8 characters.</p>

                <form method="POST" action="<?php echo e($backend_base); ?>update-password/process.php" autocomplete="off" novalidate>
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <div class="pw-wrap">
                            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('current_password', this)" aria-label="Show password">
                                <span class="material-icons">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <div class="pw-wrap">
                            <input type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('new_password', this)" aria-label="Show password">
                                <span class="material-icons">visibility</span>
                            </button>
                        </div>
                        <p class="form-hint">Minimum 8 characters</p>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <div class="pw-wrap">
                            <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('confirm_password', this)" aria-label="Show password">
                                <span class="material-icons">visibility</span>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary">
                        <span class="material-icons" style="font-size:18px;">save</span>
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script src="../../includes/assets/js/reviewer-layout.js"></script>
    <script src="./assets/js/update-password.js"></script>
    
</body>
</html>
