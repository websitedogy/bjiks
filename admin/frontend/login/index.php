<?php
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ../dashboard/');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/db.php';

    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT id, username, password, full_name, email, role FROM admin_users WHERE username = ? AND status = 'active' LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_full_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['login_time'] = time();

            $update_login = 'UPDATE admin_users SET last_login = NOW() WHERE id = ?';
            $stmt = $conn->prepare($update_login);
            $stmt->bind_param('i', $admin['id']);
            $stmt->execute();

            header('Location: ../dashboard/');
            exit();
        }

        $error = 'Invalid password. Please try again.';
    } else {
        $error = 'Invalid username or account is not active.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include dirname(__DIR__, 2) . '/includes/favicon.php'; ?>
    <title>Admin Sign In — BJIKS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    

<link rel="stylesheet" href="./assets/css/login.css">
</head>
<body>
    <div class="login-page">
        <aside class="brand-panel" aria-label="BJIKS Administration">
            <div class="brand-top">
                <img src="../images/logo.jpeg" alt="BJIKS" class="brand-logo" width="52" height="52">
                <div>
                    <div class="brand-eyebrow">RASA · Admin Portal</div>
                    <div class="brand-org">Refined-Research &amp; Analytical Support Associates Private Limited</div>
                </div>
            </div>

            <div class="brand-main">
                <h1>Bharat Journal of <em>Integrated Knowledge Systems</em></h1>
                <p>Secure editorial dashboard for managing submissions, reviewers, publications, and journal content.</p>
                <ul class="brand-features">
                    <li>
                        <span class="material-icons" aria-hidden="true">description</span>
                        Manuscript &amp; submission workflow management
                    </li>
                    <li>
                        <span class="material-icons" aria-hidden="true">groups</span>
                        Reviewer assignment &amp; editorial oversight
                    </li>
                    <li>
                        <span class="material-icons" aria-hidden="true">publish</span>
                        Issue publishing, SEO &amp; site content control
                    </li>
                </ul>
            </div>

            <p class="brand-footer">© <?php echo date('Y'); ?> BJIKS · Authorized personnel only</p>
        </aside>

        <main class="form-panel">
            <div class="form-card">
                <div class="form-mobile-brand">
                    <img src="../images/logo.jpeg" alt="BJIKS" width="44" height="44">
                    <div>
                        <strong>BJIKS Admin</strong>
                        <span>Editorial dashboard</span>
                    </div>
                </div>

                <header class="form-head">
                    <h2>Sign in</h2>
                    <p>Enter your administrator credentials to access the dashboard.</p>
                </header>

                <?php if ($error !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <span class="material-icons" aria-hidden="true">error_outline</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" action="./" id="loginForm" novalidate>
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <span class="material-icons field-icon" aria-hidden="true">person_outline</span>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                autocomplete="username"
                                placeholder="Admin username"
                                value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <span class="material-icons field-icon" aria-hidden="true">lock_outline</span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Your password"
                                required
                            >
                            <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password">
                                <span class="material-icons" id="pwIcon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="secure-note">
                        <span class="material-icons" aria-hidden="true">verified_user</span>
                        <span>Restricted access. All sign-in activity is monitored for security compliance.</span>
                    </div>

                    <button type="submit" class="submit-btn" id="loginBtn">
                        <span class="material-icons" aria-hidden="true">login</span>
                        <span id="loginBtnText">Sign in to dashboard</span>
                    </button>
                </form>

                <footer class="form-footer">
                    <a href="../index.php" class="back-site">
                        <span class="material-icons" aria-hidden="true">arrow_back</span>
                        Back to public site
                    </a>
                    <p class="form-copy">BJIKS Administration · Published by RASA</p>
                </footer>
            </div>
        </main>
    </div>

    

<script src="./assets/js/login.js"></script>
</body>
</html>
