<?php
// login_process.php - Backend authentication for BJIKS login
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$userid = trim($_POST['userid'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

// Basic validation
if (empty($userid) || empty($password) || empty($role)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Determine which table to check based on role
if ($role === 'author') {
    // Check authors table for user_id field
    $stmt = $conn->prepare("SELECT id, given_name, email, password FROM authors WHERE user_id = ?");
    $stmt->bind_param("s", $userid);
} else if ($role === 'reviewer') {
    // Check reviewers table for user_id field  
    $stmt = $conn->prepare("SELECT id, full_name, email, password FROM reviewers WHERE user_id = ?");
    $stmt->bind_param("s", $userid);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid role specified']);
    exit();
}

try {
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $role;
            $_SESSION['user_name'] = $role === 'author' ? $user['given_name'] : $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['logged_in'] = true;
            
            echo json_encode([
                'success' => true, 
                'message' => 'Login successful',
                'redirect' => '../index.php'
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid User ID or Password'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'User not found'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
