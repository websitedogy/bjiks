<?php
// Registration processing script for BJIKS
require_once 'db.php';

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    try {
        // Get and validate role
        $role = sanitize_input($_POST['role']);
        
        if ($role === 'author') {
            // Process author registration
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
            
            // Check if email already exists
            $check_email = "SELECT id FROM authors WHERE email = ?";
            $stmt = $conn->prepare($check_email);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("Email already registered.");
            }
            
            // Check if user_id already exists
            $check_userid = "SELECT id FROM authors WHERE user_id = ?";
            $stmt = $conn->prepare($check_userid);
            $stmt->bind_param("s", $user_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("User ID already taken.");
            }
            
            // Hash password
            $hashed_password = hash_password($password);
            
            // Insert author data
            $insert_author = "INSERT INTO authors (prefix, given_name, family_name, designation, affiliation, email, mobile, country, orcid_id, user_id, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_author);
            $stmt->bind_param("sssssssssss", $prefix, $given_name, $family_name, $designation, $affiliation, $email, $mobile, $country, $orcid_id, $user_id, $hashed_password);
            
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = "Author registration successful! Please check your email for verification.";
                $response['data'] = [
                    'user_id' => $user_id,
                    'email' => $email,
                    'role' => 'author'
                ];
            } else {
                throw new Exception("Registration failed. Please try again.");
            }
            
        } elseif ($role === 'reviewer') {
            // Process reviewer registration
            $prefix = sanitize_input($_POST['reviewer_prefix']);
            $full_name = sanitize_input($_POST['reviewer_fullname']);
            $designation = sanitize_input($_POST['reviewer_designation']);
            $academic_qualifications = sanitize_input($_POST['reviewer_qualification']);
            $affiliation = sanitize_input($_POST['reviewer_affiliation']);
            $area_of_specialization = sanitize_input($_POST['specialization']);
            $research_interests = sanitize_input($_POST['research_interests']);
            $research_experience = sanitize_input($_POST['research_experience']);
            $scholar_profile = sanitize_input($_POST['scholar_profile']);
            $email = sanitize_input($_POST['reviewer_email']);
            $mobile = sanitize_input($_POST['reviewer_mobile']);
            $country = sanitize_input($_POST['reviewer_country']);
            $user_id = sanitize_input($_POST['reviewer_userid']);
            $password = sanitize_input($_POST['reviewer_password']);
            
            // Validate required fields
            if (empty($prefix) || empty($full_name) || empty($designation) || 
                empty($academic_qualifications) || empty($affiliation) || 
                empty($area_of_specialization) || empty($research_interests) || 
                empty($research_experience) || empty($scholar_profile) || 
                empty($email) || empty($mobile) || empty($country) || 
                empty($user_id) || empty($password)) {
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
            
            // Validate research experience
            if (!is_numeric($research_experience) || $research_experience < 0 || $research_experience > 60) {
                throw new Exception("Invalid research experience value.");
            }
            
            // Validate scholar profile URL
            if (!filter_var($scholar_profile, FILTER_VALIDATE_URL)) {
                throw new Exception("Invalid scholar profile URL.");
            }
            
            // Check if email already exists
            $check_email = "SELECT id FROM reviewers WHERE email = ?";
            $stmt = $conn->prepare($check_email);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("Email already registered.");
            }
            
            // Check if user_id already exists
            $check_userid = "SELECT id FROM reviewers WHERE user_id = ?";
            $stmt = $conn->prepare($check_userid);
            $stmt->bind_param("s", $user_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception("User ID already taken.");
            }
            
            // Hash password
            $hashed_password = hash_password($password);
            
            // Insert reviewer data
            $insert_reviewer = "INSERT INTO reviewers (prefix, full_name, designation, academic_qualifications, affiliation, area_of_specialization, research_interests, research_experience, scholar_profile, email, mobile, country, user_id, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_reviewer);
            $stmt->bind_param("sssssssissssss", $prefix, $full_name, $designation, $academic_qualifications, $affiliation, $area_of_specialization, $research_interests, $research_experience, $scholar_profile, $email, $mobile, $country, $user_id, $hashed_password);
            
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = "Peer Reviewer registration submitted! Our Editorial Board will review your profile.";
                $response['data'] = [
                    'user_id' => $user_id,
                    'email' => $email,
                    'role' => 'reviewer'
                ];
            } else {
                throw new Exception("Registration failed. Please try again.");
            }
            
        } else {
            throw new Exception("Invalid role selected.");
        }
        
    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = $e->getMessage();
    }
    
} else {
    $response['success'] = false;
    $response['message'] = "Invalid request method.";
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
