<?php
require_once dirname(__DIR__, 2) . '/includes/author-auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/help-support/');
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['help_error'] = 'Database connection failed. Please email editor.bjiks@rasaedu.org directly.';
    header('Location: ../../frontend/help-support/');
    exit;
}

$conn->query("
    CREATE TABLE IF NOT EXISTS author_support_requests (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        author_id INT UNSIGNED NOT NULL,
        author_name VARCHAR(255) NOT NULL,
        author_email VARCHAR(255) NOT NULL,
        category VARCHAR(80) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_author_id (author_id),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$category = sanitize_input($_POST['category'] ?? '');
$subject = sanitize_input($_POST['subject'] ?? '');
$message = trim((string) ($_POST['message'] ?? ''));

$allowed_categories = [
    'submission' => 'Manuscript Submission',
    'revision' => 'Revision / Resubmission',
    'status' => 'Submission Status',
    'technical' => 'Technical Issue',
    'publication' => 'Publication & APC',
    'general' => 'General Inquiry',
];

if ($category === '' || $subject === '' || $message === '' || !isset($allowed_categories[$category])) {
    $_SESSION['help_error'] = 'Please complete all required fields.';
    header('Location: ../../frontend/help-support/');
    exit;
}

if (mb_strlen($subject) > 255 || mb_strlen($message) > 5000) {
    $_SESSION['help_error'] = 'Subject or message is too long.';
    header('Location: ../../frontend/help-support/');
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO author_support_requests (author_id, author_name, author_email, category, subject, message)
    VALUES (?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    $_SESSION['help_error'] = 'Unable to save your request. Please try again.';
    header('Location: ../../frontend/help-support/');
    exit;
}

$stmt->bind_param('isssss', $author_id, $author_name, $author_email, $category, $subject, $message);
$saved = $stmt->execute();
$stmt->close();

if (!$saved) {
    $_SESSION['help_error'] = 'Unable to save your request. Please try again.';
    header('Location: ../../frontend/help-support/');
    exit;
}

$category_label = $allowed_categories[$category];
$mail_body = "BJIKS Author Support Request\r\n\r\n"
    . "Name: {$author_name}\r\n"
    . "Email: {$author_email}\r\n"
    . "Author ID: {$author_id}\r\n"
    . "Category: {$category_label}\r\n"
    . "Subject: {$subject}\r\n\r\n"
    . "Message:\r\n{$message}\r\n";

$headers = "MIME-Version: 1.0\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n"
    . "From: BJIKS Author Portal <noreply@bjiks.org>\r\n"
    . "Reply-To: {$author_name} <{$author_email}>\r\n";

@mail('editor.bjiks@rasaedu.org', '[BJIKS Author] ' . $subject, $mail_body, $headers);

$_SESSION['help_success'] = 'Your support request was submitted successfully. The editorial team will respond within 2–3 business days.';
header('Location: ../../frontend/help-support/');
exit;
