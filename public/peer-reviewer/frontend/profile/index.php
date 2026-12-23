<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

$active_nav = 'profile';
$breadcrumb_items = [
    ['label' => 'Dashboard', 'url' => $frontend_base . 'dashboard/'],
    ['label' => 'Profile', 'url' => ''],
];

$profile_success = '';
$profile_error = '';
if (isset($_SESSION['profile_success'])) {
    $profile_success = (string) $_SESSION['profile_success'];
    unset($_SESSION['profile_success']);
}
if (isset($_SESSION['profile_error'])) {
    $profile_error = (string) $_SESSION['profile_error'];
    unset($_SESSION['profile_error']);
}

$r = is_array($reviewer_row ?? null) ? $reviewer_row : [];

function bjiks_profile_field(array $row, string $key, string $fallback = ''): string
{
    $val = trim((string) ($row[$key] ?? ''));
    $placeholders = ['not specified', 'n/a', 'na', 'general', 'peer reviewer'];
    if ($val !== '' && in_array(strtolower($val), $placeholders, true)) {
        // Keep "Peer Reviewer" / "General" visible but allow easy overwrite — still show value
        return $val;
    }
    return $val !== '' ? $val : $fallback;
}

$prefix = bjiks_profile_field($r, 'prefix', 'Dr.');
$full_name = bjiks_profile_field($r, 'full_name');
$designation = bjiks_profile_field($r, 'designation');
$qualification = bjiks_profile_field($r, 'academic_qualifications');
$affiliation = bjiks_profile_field($r, 'affiliation');
$specialization = bjiks_profile_field($r, 'area_of_specialization');
$research_interests = bjiks_profile_field($r, 'research_interests');
$research_experience = (int) ($r['research_experience'] ?? 0);
$scholar_profile = bjiks_profile_field($r, 'scholar_profile');
$email = bjiks_profile_field($r, 'email');
$mobile = bjiks_profile_field($r, 'mobile');
$country = bjiks_profile_field($r, 'country', 'India');
$user_id = bjiks_profile_field($r, 'user_id');
$status = bjiks_profile_field($r, 'status');

$is_incomplete = in_array(strtolower($designation), ['peer reviewer', 'not specified'], true)
    || in_array(strtolower($affiliation), ['not specified', ''], true)
    || in_array(strtolower($specialization), ['general', 'not specified', ''], true)
    || in_array(strtolower($mobile), ['n/a', 'na', ''], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile – BJIKS Reviewer</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../../includes/assets/css/reviewer-layout.css">
    <link rel="stylesheet" href="./assets/css/profile.css">
</head>
<body>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <div class="content-container">
            <?php if ($profile_success !== ''): ?>
            <div class="alert alert-success" role="alert">
                <span class="material-icons">check_circle</span>
                <span><?php echo e($profile_success); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($profile_error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <span class="material-icons">error_outline</span>
                <span><?php echo e($profile_error); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($is_incomplete): ?>
            <div class="alert alert-info" role="status">
                <span class="material-icons">info</span>
                <span>Your account was created by the editorial office with basic details. Please complete your profile below.</span>
            </div>
            <?php endif; ?>

            <div class="form-card profile-card">
                <div class="profile-head">
                    <div class="profile-avatar"><?php echo e($reviewer_initials); ?></div>
                    <div>
                        <h3>My Profile</h3>
                        <p>View your account details and update missing professional information.</p>
                        <div class="profile-meta">
                            <span><strong>Login ID:</strong> <?php echo e($user_id !== '' ? $user_id : '—'); ?></span>
                            <span><strong>Status:</strong> <?php echo e(ucfirst($status !== '' ? $status : 'active')); ?></span>
                        </div>
                    </div>
                </div>

                <form method="POST" action="<?php echo e($backend_base); ?>profile/process.php" novalidate>
                    <div class="section-title">Identity</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="prefix">Prefix</label>
                            <select id="prefix" name="prefix">
                                <?php foreach (['Dr.', 'Prof.', 'Mr.', 'Ms.', 'Mrs.'] as $opt): ?>
                                <option value="<?php echo e($opt); ?>"<?php echo $prefix === $opt ? ' selected' : ''; ?>><?php echo e($opt); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required value="<?php echo e($full_name); ?>" placeholder="Your full name">
                        </div>
                        <div class="form-group">
                            <label for="designation">Designation *</label>
                            <input type="text" id="designation" name="designation" required value="<?php echo e($designation === 'Peer Reviewer' ? '' : $designation); ?>" placeholder="e.g. Assistant Professor">
                        </div>
                        <div class="form-group">
                            <label for="academic_qualifications">Academic Qualifications *</label>
                            <input type="text" id="academic_qualifications" name="academic_qualifications" required value="<?php echo e($qualification === 'Not specified' ? '' : $qualification); ?>" placeholder="e.g. Ph.D., M.Phil.">
                        </div>
                    </div>

                    <div class="section-title">Institution &amp; Expertise</div>
                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="affiliation">Affiliation / Institution *</label>
                            <input type="text" id="affiliation" name="affiliation" required value="<?php echo e($affiliation === 'Not specified' ? '' : $affiliation); ?>" placeholder="Department, University">
                        </div>
                        <div class="form-group">
                            <label for="area_of_specialization">Area of Specialization *</label>
                            <input type="text" id="area_of_specialization" name="area_of_specialization" required value="<?php echo e($specialization === 'General' ? '' : $specialization); ?>" placeholder="e.g. Social Work">
                        </div>
                        <div class="form-group">
                            <label for="research_experience">Research Experience (years)</label>
                            <input type="number" id="research_experience" name="research_experience" min="0" max="60" value="<?php echo (int) $research_experience; ?>">
                        </div>
                        <div class="form-group full">
                            <label for="research_interests">Research Interests *</label>
                            <textarea id="research_interests" name="research_interests" rows="3" required placeholder="Comma-separated interests"><?php echo e($research_interests === 'General' ? '' : $research_interests); ?></textarea>
                        </div>
                        <div class="form-group full">
                            <label for="scholar_profile">Scholar / ORCID / Profile URL</label>
                            <input type="url" id="scholar_profile" name="scholar_profile" value="<?php echo e(in_array(strtolower($scholar_profile), ['n/a', 'na'], true) ? '' : $scholar_profile); ?>" placeholder="https://...">
                        </div>
                    </div>

                    <div class="section-title">Contact</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required value="<?php echo e($email); ?>">
                            <p class="form-hint">Used for login and assignment notifications.</p>
                        </div>
                        <div class="form-group">
                            <label for="mobile">Mobile *</label>
                            <input type="text" id="mobile" name="mobile" required value="<?php echo e(in_array(strtolower($mobile), ['n/a', 'na'], true) ? '' : $mobile); ?>" placeholder="10-digit mobile">
                        </div>
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <input type="text" id="country" name="country" required value="<?php echo e($country); ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <span class="material-icons" style="font-size:18px;">save</span>
                            Save Profile
                        </button>
                        <a href="<?php echo e($frontend_base); ?>update-password/" class="btn-secondary">
                            Change Password
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="../../includes/assets/js/reviewer-layout.js"></script>
</body>
</html>
