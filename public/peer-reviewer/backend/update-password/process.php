<?php
require_once __DIR__ . '/../../includes/reviewer-auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/update-password/');
    exit;
}

$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($current_password === '' || $new_password === '' || $confirm_password === '') {
    $_SESSION['password_error'] = 'All password fields are required.';
    header('Location: ../../frontend/update-password/');
    exit;
}

if (strlen($new_password) < 8) {
    $_SESSION['password_error'] = 'New password must be at least 8 characters long.';
    header('Location: ../../frontend/update-password/');
    exit;
}

if ($new_password !== $confirm_password) {
    $_SESSION['password_error'] = 'New password and confirmation do not match.';
    header('Location: ../../frontend/update-password/');
    exit;
}

if ($current_password === $new_password) {
    $_SESSION['password_error'] = 'New password must be different from your current password.';
    header('Location: ../../frontend/update-password/');
    exit;
}

$stmt = $conn->prepare('SELECT password FROM reviewers WHERE id = ? LIMIT 1');
if (!$stmt) {
    $_SESSION['password_error'] = 'Unable to update password. Please try again later.';
    header('Location: ../../frontend/update-password/');
    exit;
}

$stmt->bind_param('i', $reviewer_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($current_password, $user['password'])) {
    $_SESSION['password_error'] = 'Current password is incorrect.';
    header('Location: ../../frontend/update-password/');
    exit;
}

$hashed = hash_password($new_password);
$update = $conn->prepare('UPDATE reviewers SET password = ? WHERE id = ? LIMIT 1');
if (!$update) {
    $_SESSION['password_error'] = 'Unable to update password. Please try again later.';
    header('Location: ../../frontend/update-password/');
    exit;
}

$update->bind_param('si', $hashed, $reviewer_id);
$update->execute();
$update->close();

unset($_SESSION['password_error']);
$_SESSION['password_success'] = 'Your password has been updated successfully.';

header('Location: ../../frontend/update-password/');
exit;
