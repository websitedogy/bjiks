<?php
// Debug version of register_process.php
require_once 'db.php';

echo "<h2>BJIKS Registration Debug</h2>";

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

echo "<h3>POST Data Received:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    try {
        // Get and validate role
        $role = sanitize_input($_POST['role']);
        echo "<p>Role: " . htmlspecialchars($role) . "</p>";
        
        if ($role === 'author') {
            echo "<h3>Processing Author Registration:</h3>";
            
            // Get all author data
            $prefix = sanitize_input($_POST['author_prefix']);
            $given_name = sanitize_input($_POST['given_name']);
            $family_name = sanitize_input($_POST['family_name']);
            $designation = sanitize_input($_POST['author_designation']);
            $affiliation = sanitize_input($_POST['author_affiliation']);
            $email = sanitize_input($_POST['author_email']);
            $mobile = sanitize_input($_POST['author_mobile']);
            $country = sanitize_input($_POST['author_country']);
            $orcid_id = sanitize_input($_POST['orcid_id']);
            $user_id = sanitize_input($_POST['author_userid']);
            $password = sanitize_input($_POST['author_password']);
            
            echo "<p>Data collected: prefix=$prefix, name=$given_name $family_name, email=$email, user_id=$user_id</p>";
            
            // Validate required fields
            if (empty($prefix) || empty($given_name) || empty($family_name) || 
                empty($designation) || empty($affiliation) || empty($email) || 
                empty($mobile) || empty($country) || empty($user_id) || empty($password)) {
                throw new Exception("All required fields must be filled.");
            }
            
            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Invalid email format.");
            }
            
            // Validate password length
            if (strlen($password) < 8) {
                throw new Exception("Password must be at least 8 characters long.");
            }
            
            echo "<p>Validations passed</p>";
            
            // Check if email already exists
            $check_email = "SELECT id FROM authors WHERE email = ?";
            $stmt = $conn->prepare($check_email);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("Email already registered.");
            }
            echo "<p>Email check passed</p>";
            
            // Check if user_id already exists
            $check_userid = "SELECT id FROM authors WHERE user_id = ?";
            $stmt = $conn->prepare($check_userid);
            $stmt->bind_param("s", $user_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("User ID already taken.");
            }
            echo "<p>User ID check passed</p>";
            
            // Hash password
            $hashed_password = hash_password($password);
            echo "<p>Password hashed</p>";
            
            // Insert author data
            $insert_author = "INSERT INTO authors (prefix, given_name, family_name, designation, affiliation, email, mobile, country, orcid_id, user_id, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_author);
            $stmt->bind_param("sssssssssss", $prefix, $given_name, $family_name, $designation, $affiliation, $email, $mobile, $country, $orcid_id, $user_id, $hashed_password);
            
            echo "<p>Executing insert query...</p>";
            if ($stmt->execute()) {
                echo "<p style='color: green;'>Insert successful! ID: " . $conn->insert_id . "</p>";
                $response['success'] = true;
                $response['message'] = "Author registration successful! Please check your email for verification.";
                $response['data'] = [
                    'user_id' => $user_id,
                    'email' => $email,
                    'role' => 'author'
                ];
            } else {
                echo "<p style='color: red;'>Insert failed: " . $stmt->error . "</p>";
                throw new Exception("Registration failed. Please try again.");
            }
            
        } elseif ($role === 'reviewer') {
            echo "<h3>Processing Reviewer Registration:</h3>";
            // Similar debug for reviewer...
            throw new Exception("Reviewer debug not implemented yet.");
            
        } else {
            throw new Exception("Invalid role selected.");
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        $response['success'] = false;
        $response['message'] = $e->getMessage();
    }
    
} else {
    echo "<p style='color: red;'>Invalid request method.</p>";
    $response['success'] = false;
    $response['message'] = "Invalid request method.";
}

echo "<h3>Final Response:</h3>";
echo "<pre>";
print_r($response);
echo "</pre>";

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
