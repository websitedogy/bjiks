<?php
require_once dirname(__DIR__, 3) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 3) . '/auth/database/db.php';

function bjiks_contact_redirect(): void
{
    header('Location: ../');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    bjiks_contact_redirect();
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    $_SESSION['contact_error'] = 'Database connection failed. Please email editor.bjiks@rasaedu.org directly.';
    bjiks_contact_redirect();
}

$conn->query("
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        category VARCHAR(80) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_created_at (created_at),
        INDEX idx_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$allowed_categories = [
    'manuscript' => 'Manuscript Submission',
    'editorial' => 'Editorial Inquiry',
    'review' => 'Peer Review',
    'publication' => 'Publication Process',
    'technical' => 'Technical Support',
    'general' => 'General Inquiry',
];

$name = sanitize_input($_POST['name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$subject = sanitize_input($_POST['subject'] ?? '');
$category = sanitize_input($_POST['category'] ?? '');
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $subject === '' || $category === '' || $message === '') {
    $_SESSION['contact_error'] = 'Please complete all required fields.';
    bjiks_contact_redirect();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['contact_error'] = 'Please enter a valid email address.';
    bjiks_contact_redirect();
}

if (!isset($allowed_categories[$category])) {
    $_SESSION['contact_error'] = 'Please select a valid category.';
    bjiks_contact_redirect();
}

if (mb_strlen($subject) > 255 || mb_strlen($message) > 5000 || mb_strlen($name) > 255) {
    $_SESSION['contact_error'] = 'One or more fields are too long.';
    bjiks_contact_redirect();
}

$stmt = $conn->prepare("
    INSERT INTO contact_messages (full_name, email, category, subject, message)
    VALUES (?, ?, ?, ?, ?)
");

if (!$stmt) {
    $_SESSION['contact_error'] = 'Unable to save your message. Please try again.';
    bjiks_contact_redirect();
}

$stmt->bind_param('sssss', $name, $email, $category, $subject, $message);
$saved = $stmt->execute();
$stmt->close();

if (!$saved) {
    $_SESSION['contact_error'] = 'Unable to save your message. Please try again.';
    bjiks_contact_redirect();
}

$category_label = $allowed_categories[$category];
$mail_body = "BJIKS Public Contact Form\r\n\r\n"
    . "Name: {$name}\r\n"
    . "Email: {$email}\r\n"
    . "Category: {$category_label}\r\n"
    . "Subject: {$subject}\r\n\r\n"
    . "Message:\r\n{$message}\r\n";

$headers = "MIME-Version: 1.0\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n"
    . "From: BJIKS Website <noreply@bjiks.org>\r\n"
    . "Reply-To: {$name} <{$email}>\r\n";

@mail('editor.bjiks@rasaedu.org', '[BJIKS Contact] ' . $subject, $mail_body, $headers);

$_SESSION['contact_success'] = 'Thank you. Your message was sent successfully. The editorial team will respond within 2–3 business days.';
bjiks_contact_redirect();
