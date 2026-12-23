<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../includes/portal-auth.php';

header('Content-Type: application/json');

if (!function_exists('sanitize_input')) {
    function sanitize_input($data) {
        return trim(strip_tags((string) $data));
    }
}
if (!function_exists('hash_password')) {
    function hash_password($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}

$response = [
    'success'  => false,
    'message'  => '',
    'redirect' => ''
];

function send_json(array $response): void {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    echo json_encode($response);
    exit;
}

function ensure_unique_email(mysqli $conn, string $table, string $email): void {
    if (!in_array($table, ['authors', 'reviewers'], true)) {
        throw new Exception('Invalid account table.');
    }
    $stmt = $conn->prepare("
        SELECT id FROM {$table}
        WHERE LOWER(TRIM(email)) = LOWER(?)
        LIMIT 1
    ");
    if (!$stmt) {
        throw new Exception('Database error (duplicate check): ' . $conn->error);
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $stmt->close();
        throw new Exception('This email is already registered.');
    }
    $stmt->close();
}

/**
 * Internal username derived from email (not shown on register/login forms).
 */
function bjiks_generate_user_id_from_email(mysqli $conn, string $table, string $email): string
{
    $local = strtolower((string) strstr($email, '@', true));
    $local = preg_replace('/[^a-z0-9._-]/', '', $local) ?? '';
    if ($local === '') {
        $local = 'user';
    }
    $base = substr($local, 0, 40);
    $candidate = $base;
    $n = 0;
    while (true) {
        $stmt = $conn->prepare("SELECT id FROM {$table} WHERE LOWER(user_id) = LOWER(?) LIMIT 1");
        if (!$stmt) {
            return $base . bin2hex(random_bytes(2));
        }
        $stmt->bind_param('s', $candidate);
        $stmt->execute();
        $exists = (bool) $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$exists) {
            return $candidate;
        }
        $n++;
        $candidate = substr($base, 0, 36) . $n;
        if ($n > 50) {
            return $base . '_' . bin2hex(random_bytes(2));
        }
    }
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
        throw new Exception('Database connection failed. Please contact the administrator.');
    }

    $role = sanitize_input($_POST['role'] ?? '');
    if (!in_array($role, ['author', 'reviewer'], true)) {
        throw new Exception('Please select Author or Peer Reviewer before submitting.');
    }

    if ($role === 'author') {
        $prefix      = sanitize_input($_POST['author_prefix'] ?? '');
        $given_name  = sanitize_input($_POST['given_name'] ?? '');
        $family_name = sanitize_input($_POST['family_name'] ?? '');
        $designation = sanitize_input($_POST['author_designation'] ?? '');
        $affiliation = sanitize_input($_POST['author_affiliation'] ?? '');
        $email       = sanitize_input($_POST['author_email'] ?? '');
        $mobile      = sanitize_input($_POST['author_mobile'] ?? '');
        $country     = sanitize_input($_POST['author_country'] ?? '');
        $orcid_id    = sanitize_input($_POST['orcid_id'] ?? '');
        $password    = $_POST['author_password'] ?? '';
        $confirm     = $_POST['author_confirm_password'] ?? '';

        if ($prefix === '' || $given_name === '' || $family_name === '' || $designation === '' ||
            $affiliation === '' || $email === '' || $mobile === '' || $country === '' ||
            $password === '') {
            throw new Exception('All required author fields must be filled.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format.');
        }

        if (strlen($password) < 8) {
            throw new Exception('Password must be at least 8 characters long.');
        }

        if ($password !== $confirm) {
            throw new Exception('Passwords do not match.');
        }

        ensure_unique_email($conn, 'authors', $email);
        $user_id = bjiks_generate_user_id_from_email($conn, 'authors', $email);

        $hashed_password = hash_password($password);
        $status = 'active';

        $stmt = $conn->prepare("
            INSERT INTO authors (
                prefix, given_name, family_name, designation, affiliation,
                email, mobile, country, orcid_id, user_id, password, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$stmt) {
            throw new Exception('Database error (author insert): ' . $conn->error);
        }

        $stmt->bind_param(
            'ssssssssssss',
            $prefix,
            $given_name,
            $family_name,
            $designation,
            $affiliation,
            $email,
            $mobile,
            $country,
            $orcid_id,
            $user_id,
            $hashed_password,
            $status
        );

        if (!$stmt->execute()) {
            throw new Exception('Registration failed: ' . $stmt->error);
        }

        $author_id = (int)$conn->insert_id;
        $stmt->close();

        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION['user_id'] = $author_id;
        $_SESSION['role'] = 'author';
        $_SESSION['full_name'] = trim($given_name . ' ' . $family_name);
        $_SESSION['email'] = $email;
        $_SESSION['author_user_id'] = $user_id;
        $_SESSION['logged_in'] = true;

        $response['success'] = true;
        $response['message'] = 'Registration successful! You are now logged in.';
        $response['redirect'] = bjiks_portal_post_login_url('author');
    }

    if ($role === 'reviewer') {
        $prefix                 = sanitize_input($_POST['reviewer_prefix'] ?? '');
        $full_name              = sanitize_input($_POST['reviewer_fullname'] ?? '');
        $designation            = sanitize_input($_POST['reviewer_designation'] ?? '');
        $qualification          = sanitize_input($_POST['reviewer_qualification'] ?? '');
        $affiliation            = sanitize_input($_POST['reviewer_affiliation'] ?? '');
        $specialization         = sanitize_input($_POST['specialization'] ?? '');
        $research_interests     = sanitize_input($_POST['research_interests'] ?? '');
        $research_experience    = (int)($_POST['research_experience'] ?? 0);
        $scholar_profile        = sanitize_input($_POST['scholar_profile'] ?? '');
        $email                  = sanitize_input($_POST['reviewer_email'] ?? '');
        $mobile                 = sanitize_input($_POST['reviewer_mobile'] ?? '');
        $country                = sanitize_input($_POST['reviewer_country'] ?? '');
        $password               = $_POST['reviewer_password'] ?? '';
        $confirm                = $_POST['reviewer_confirm_password'] ?? '';

        if ($prefix === '' || $full_name === '' || $designation === '' || $qualification === '' ||
            $affiliation === '' || $specialization === '' || $research_interests === '' ||
            $scholar_profile === '' || $email === '' || $mobile === '' || $country === '' ||
            $password === '') {
            throw new Exception('All required reviewer fields must be filled.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format.');
        }

        if (strlen($password) < 8) {
            throw new Exception('Password must be at least 8 characters long.');
        }

        if ($password !== $confirm) {
            throw new Exception('Passwords do not match.');
        }

        ensure_unique_email($conn, 'reviewers', $email);
        $user_id = bjiks_generate_user_id_from_email($conn, 'reviewers', $email);

        $hashed_password = hash_password($password);
        $status = 'active';

        $stmt = $conn->prepare("
            INSERT INTO reviewers (
                prefix, full_name, designation, academic_qualifications, affiliation,
                area_of_specialization, research_interests, research_experience, scholar_profile,
                email, mobile, country, user_id, password, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$stmt) {
            throw new Exception('Database error (reviewer insert): ' . $conn->error);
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

        if (!$stmt->execute()) {
            throw new Exception('Registration failed: ' . $stmt->error);
        }

        $reviewer_id = (int)$conn->insert_id;
        $stmt->close();

        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION['user_id'] = $reviewer_id;
        $_SESSION['role'] = 'reviewer';
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['reviewer_user_id'] = $user_id;
        $_SESSION['logged_in'] = true;

        $response['success'] = true;
        $response['message'] = 'Registration successful! You are now logged in.';
        $response['redirect'] = bjiks_portal_post_login_url('reviewer');
    }
} catch (Throwable $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    error_log('register_process.php error: ' . $e->getMessage());
}

send_json($response);
