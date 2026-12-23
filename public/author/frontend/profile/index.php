<?php
require_once __DIR__ . '/../../includes/author-auth.php';

$page_title = 'Profile';

$profile_success = '';
$profile_error = '';
if (!empty($_SESSION['profile_success'])) {
    $profile_success = (string) $_SESSION['profile_success'];
    unset($_SESSION['profile_success']);
}
if (!empty($_SESSION['profile_error'])) {
    $profile_error = (string) $_SESSION['profile_error'];
    unset($_SESSION['profile_error']);
}

$author_row = null;
if ($conn instanceof mysqli && !$conn->connect_error) {
    $stmt = $conn->prepare("
        SELECT id, prefix, given_name, family_name, designation, affiliation,
               email, mobile, country, orcid_id, user_id, status, registration_date
        FROM authors
        WHERE id = ?
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('i', $author_id);
        $stmt->execute();
        $author_row = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}

if (!$author_row) {
    $author_row = [
        'prefix' => 'Dr.',
        'given_name' => '',
        'family_name' => '',
        'designation' => '',
        'affiliation' => '',
        'email' => $author_email,
        'mobile' => '',
        'country' => 'India',
        'orcid_id' => '',
        'user_id' => (string) ($_SESSION['author_user_id'] ?? ''),
        'status' => 'active',
        'registration_date' => null,
    ];
}

$prefix = trim((string) ($author_row['prefix'] ?? 'Dr.'));
$given_name = trim((string) ($author_row['given_name'] ?? ''));
$family_name = trim((string) ($author_row['family_name'] ?? ''));
$designation = trim((string) ($author_row['designation'] ?? ''));
$affiliation = trim((string) ($author_row['affiliation'] ?? ''));
$email = trim((string) ($author_row['email'] ?? ''));
$mobile = trim((string) ($author_row['mobile'] ?? ''));
$country = trim((string) ($author_row['country'] ?? 'India'));
$orcid_id = trim((string) ($author_row['orcid_id'] ?? ''));
$user_id = trim((string) ($author_row['user_id'] ?? ''));
$status = trim((string) ($author_row['status'] ?? 'active'));
$display_name = trim($given_name . ' ' . $family_name);
if ($display_name === '') {
    $display_name = $author_name;
}
$initials = strtoupper(substr($display_name !== '' ? $display_name : 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile – BJIKS Author</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/profile.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <div class="page-intro">
                <h2>My Profile</h2>
                <p>View your account details and update your professional information.</p>
            </div>

            <?php if ($profile_success !== ''): ?>
            <div class="alert alert-success" role="status">
                <span class="material-icons" aria-hidden="true">check_circle</span>
                <span><?php echo e($profile_success); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($profile_error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-icons" aria-hidden="true">error_outline</span>
                <span><?php echo e($profile_error); ?></span>
            </div>
            <?php endif; ?>

            <div class="profile-card">
                <div class="profile-head">
                    <div class="profile-avatar"><?php echo e($initials); ?></div>
                    <div>
                        <h3><?php echo e($display_name !== '' ? $display_name : 'Author'); ?></h3>
                        <p><?php echo e($email); ?></p>
                        <div class="profile-meta">
                            <span><strong>Login ID:</strong> <?php echo e($user_id !== '' ? $user_id : '—'); ?></span>
                            <span><strong>Status:</strong> <?php echo e(ucfirst($status !== '' ? $status : 'active')); ?></span>
                        </div>
                    </div>
                </div>

                <form method="POST" action="<?php echo e($backend_base); ?>profile/process.php" id="authorProfileForm" novalidate>
                    <div class="section-title">Identity</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="prefix">Prefix *</label>
                            <select id="prefix" name="prefix" required>
                                <?php foreach (['Mr.', 'Mrs.', 'Ms.', 'Dr.', 'Prof.'] as $opt): ?>
                                <option value="<?php echo e($opt); ?>"<?php echo $prefix === $opt ? ' selected' : ''; ?>><?php echo e($opt); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="given_name">Given Name *</label>
                            <input type="text" id="given_name" name="given_name" required maxlength="100" value="<?php echo e($given_name); ?>">
                        </div>
                        <div class="form-group">
                            <label for="family_name">Family Name *</label>
                            <input type="text" id="family_name" name="family_name" required maxlength="100" value="<?php echo e($family_name); ?>">
                        </div>
                        <div class="form-group">
                            <label for="designation">Designation *</label>
                            <input type="text" id="designation" name="designation" required maxlength="200" value="<?php echo e($designation); ?>" placeholder="e.g. Assistant Professor">
                        </div>
                    </div>

                    <div class="section-title">Institution &amp; Contact</div>
                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="affiliation">Affiliation *</label>
                            <input type="text" id="affiliation" name="affiliation" required maxlength="300" value="<?php echo e($affiliation); ?>" placeholder="University / Institution">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required maxlength="150" value="<?php echo e($email); ?>">
                            <p class="form-hint">Used for login and submission notifications.</p>
                        </div>
                        <div class="form-group">
                            <label for="mobile">Mobile *</label>
                            <input type="text" id="mobile" name="mobile" required maxlength="20" value="<?php echo e($mobile); ?>" placeholder="+91 XXXXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <input type="text" id="country" name="country" required maxlength="100" value="<?php echo e($country); ?>">
                        </div>
                        <div class="form-group">
                            <label for="orcid_id">ORCID iD</label>
                            <input type="text" id="orcid_id" name="orcid_id" maxlength="19" value="<?php echo e($orcid_id); ?>" placeholder="0000-0000-0000-0000">
                            <p class="form-hint">Optional. Format: 0000-0000-0000-0000</p>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <span class="material-icons" style="font-size:18px;">save</span>
                            Save Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="./assets/js/profile.js"></script>
</body>
</html>
