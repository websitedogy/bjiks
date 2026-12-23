<?php
session_start();
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/admin-helpers.php';

$frontend_reviewers = '../../frontend/reviewers/';
$frontend_login = '../../frontend/login/';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . $frontend_login);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $frontend_reviewers);
    exit;
}

function bjiks_admin_add_reviewer_redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

if (!($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['admin_error'] = 'Database connection failed.';
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}

$full_name = sanitize_input($_POST['full_name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$confirm_password = (string) ($_POST['confirm_password'] ?? '');

if ($full_name === '' || $email === '' || $password === '') {
    $_SESSION['admin_error'] = 'Name, email, and password are required.';
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['admin_error'] = 'Please enter a valid email address.';
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}

if (strlen($password) < 8) {
    $_SESSION['admin_error'] = 'Password must be at least 8 characters long.';
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}

if ($password !== $confirm_password) {
    $_SESSION['admin_error'] = 'Passwords do not match.';
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}

$user_id = bjiks_generate_reviewer_user_id($conn, $email);

$check = $conn->prepare('SELECT id FROM reviewers WHERE LOWER(email) = LOWER(?) OR LOWER(user_id) = LOWER(?) LIMIT 1');
if (!$check) {
    $_SESSION['admin_error'] = 'Database error: ' . $conn->error;
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}
$check->bind_param('ss', $email, $user_id);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    $check->close();
    $_SESSION['admin_error'] = 'A reviewer with this email already exists.';
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}
$check->close();

$prefix = 'Dr.';
$designation = 'Peer Reviewer';
$qualification = 'Not specified';
$affiliation = 'Not specified';
$specialization = 'General';
$research_interests = 'General';
$research_experience = 0;
$scholar_profile = 'N/A';
$mobile = 'N/A';
$country = 'India';
$status = 'approved';
$hashed_password = hash_password($password);

$stmt = $conn->prepare("
    INSERT INTO reviewers (
        prefix, full_name, designation, academic_qualifications, affiliation,
        area_of_specialization, research_interests, research_experience, scholar_profile,
        email, mobile, country, user_id, password, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    $_SESSION['admin_error'] = 'Database error: ' . $conn->error;
    bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
}

$stmt->bind_param(
    'sssssssisssssss',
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
    $user_id,
    $hashed_password,
    $status
);

if ($stmt->execute()) {
    $stmt->close();
    $_SESSION['admin_success'] = 'Reviewer "' . $full_name . '" added successfully. Login email: ' . $email;
    bjiks_admin_add_reviewer_redirect($frontend_reviewers);
}

$err = $stmt->error;
$stmt->close();
$_SESSION['admin_error'] = 'Failed to add reviewer: ' . $err;
bjiks_admin_add_reviewer_redirect($frontend_reviewers . '?add=1');
