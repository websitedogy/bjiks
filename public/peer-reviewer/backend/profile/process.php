<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/profile/');
    exit;
}

function bjiks_profile_redirect(): void
{
    header('Location: ../../frontend/profile/');
    exit;
}

$prefix = sanitize_input($_POST['prefix'] ?? 'Dr.');
$full_name = sanitize_input($_POST['full_name'] ?? '');
$designation = sanitize_input($_POST['designation'] ?? '');
$qualification = sanitize_input($_POST['academic_qualifications'] ?? '');
$affiliation = sanitize_input($_POST['affiliation'] ?? '');
$specialization = sanitize_input($_POST['area_of_specialization'] ?? '');
$research_interests = sanitize_input($_POST['research_interests'] ?? '');
$research_experience = (int) ($_POST['research_experience'] ?? 0);
$scholar_profile = sanitize_input($_POST['scholar_profile'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$mobile = sanitize_input($_POST['mobile'] ?? '');
$country = sanitize_input($_POST['country'] ?? '');

$allowed_prefix = ['Dr.', 'Prof.', 'Mr.', 'Ms.', 'Mrs.'];
if (!in_array($prefix, $allowed_prefix, true)) {
    $prefix = 'Dr.';
}

if ($full_name === '' || $designation === '' || $qualification === '' || $affiliation === ''
    || $specialization === '' || $research_interests === '' || $email === '' || $mobile === '' || $country === '') {
    $_SESSION['profile_error'] = 'Please fill in all required profile fields.';
    bjiks_profile_redirect();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['profile_error'] = 'Please enter a valid email address.';
    bjiks_profile_redirect();
}

if ($research_experience < 0 || $research_experience > 60) {
    $_SESSION['profile_error'] = 'Research experience must be between 0 and 60 years.';
    bjiks_profile_redirect();
}

if ($scholar_profile !== '' && !filter_var($scholar_profile, FILTER_VALIDATE_URL)) {
    $_SESSION['profile_error'] = 'Scholar profile must be a valid URL (or leave blank).';
    bjiks_profile_redirect();
}

if ($scholar_profile === '') {
    $scholar_profile = 'N/A';
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['profile_error'] = 'Database connection failed. Please try again.';
    bjiks_profile_redirect();
}

// Email uniqueness (other reviewers)
$dup = $conn->prepare('SELECT id FROM reviewers WHERE LOWER(TRIM(email)) = LOWER(TRIM(?)) AND id <> ? LIMIT 1');
if ($dup) {
    $dup->bind_param('si', $email, $reviewer_id);
    $dup->execute();
    if ($dup->get_result()->fetch_assoc()) {
        $dup->close();
        $_SESSION['profile_error'] = 'That email is already used by another reviewer account.';
        bjiks_profile_redirect();
    }
    $dup->close();
}

$stmt = $conn->prepare("
    UPDATE reviewers SET
        prefix = ?,
        full_name = ?,
        designation = ?,
        academic_qualifications = ?,
        affiliation = ?,
        area_of_specialization = ?,
        research_interests = ?,
        research_experience = ?,
        scholar_profile = ?,
        email = ?,
        mobile = ?,
        country = ?
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    $_SESSION['profile_error'] = 'Could not prepare profile update.';
    bjiks_profile_redirect();
}

$stmt->bind_param(
    'sssssssissssi',
    $prefix,
    $full_name,
    $designation,
    $qualification,
    $affiliation,
    $specialization,
    $research_interests,
    $research_experience,
    $scholar_profile,
    $email,
    $mobile,
    $country,
    $reviewer_id
);

if (!$stmt->execute()) {
    $err = $stmt->error;
    $stmt->close();
    $_SESSION['profile_error'] = 'Failed to update profile: ' . $err;
    bjiks_profile_redirect();
}
$stmt->close();

// Keep portal session in sync
$_SESSION['full_name'] = $full_name;
$_SESSION['email'] = $email;

unset($_SESSION['profile_error']);
$_SESSION['profile_success'] = 'Your profile has been updated successfully.';
bjiks_profile_redirect();
