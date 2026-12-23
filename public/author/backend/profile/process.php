<?php
require_once __DIR__ . '/../../includes/author-auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/profile/');
    exit;
}

function bjiks_author_profile_redirect(): void
{
    header('Location: ../../frontend/profile/');
    exit;
}

$prefix = sanitize_input($_POST['prefix'] ?? 'Dr.');
$given_name = sanitize_input($_POST['given_name'] ?? '');
$family_name = sanitize_input($_POST['family_name'] ?? '');
$designation = sanitize_input($_POST['designation'] ?? '');
$affiliation = sanitize_input($_POST['affiliation'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$mobile = sanitize_input($_POST['mobile'] ?? '');
$country = sanitize_input($_POST['country'] ?? '');
$orcid_id = sanitize_input($_POST['orcid_id'] ?? '');

$allowed_prefix = ['Mr.', 'Mrs.', 'Ms.', 'Dr.', 'Prof.'];
if (!in_array($prefix, $allowed_prefix, true)) {
    $prefix = 'Dr.';
}

if ($given_name === '' || $family_name === '' || $designation === '' || $affiliation === ''
    || $email === '' || $mobile === '' || $country === '') {
    $_SESSION['profile_error'] = 'Please fill in all required profile fields.';
    bjiks_author_profile_redirect();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['profile_error'] = 'Please enter a valid email address.';
    bjiks_author_profile_redirect();
}

if ($orcid_id !== '' && !preg_match('/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/i', $orcid_id)) {
    $_SESSION['profile_error'] = 'ORCID iD must be in the format 0000-0000-0000-0000 (or leave blank).';
    bjiks_author_profile_redirect();
}

if ($orcid_id === '') {
    $orcid_id = '';
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['profile_error'] = 'Database connection failed. Please try again.';
    bjiks_author_profile_redirect();
}

$dup = $conn->prepare('SELECT id FROM authors WHERE LOWER(TRIM(email)) = LOWER(TRIM(?)) AND id <> ? LIMIT 1');
if ($dup) {
    $dup->bind_param('si', $email, $author_id);
    $dup->execute();
    if ($dup->get_result()->fetch_assoc()) {
        $dup->close();
        $_SESSION['profile_error'] = 'That email is already used by another author account.';
        bjiks_author_profile_redirect();
    }
    $dup->close();
}

$stmt = $conn->prepare("
    UPDATE authors SET
        prefix = ?,
        given_name = ?,
        family_name = ?,
        designation = ?,
        affiliation = ?,
        email = ?,
        mobile = ?,
        country = ?,
        orcid_id = ?
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    $_SESSION['profile_error'] = 'Could not prepare profile update.';
    bjiks_author_profile_redirect();
}

$stmt->bind_param(
    'sssssssssi',
    $prefix,
    $given_name,
    $family_name,
    $designation,
    $affiliation,
    $email,
    $mobile,
    $country,
    $orcid_id,
    $author_id
);

if (!$stmt->execute()) {
    $err = $stmt->error;
    $stmt->close();
    $_SESSION['profile_error'] = 'Failed to update profile: ' . $err;
    bjiks_author_profile_redirect();
}
$stmt->close();

$full_name = trim($given_name . ' ' . $family_name);
$_SESSION['full_name'] = $full_name !== '' ? $full_name : 'Author';
$_SESSION['email'] = $email;

unset($_SESSION['profile_error']);
$_SESSION['profile_success'] = 'Your profile has been updated successfully.';
bjiks_author_profile_redirect();
