<?php
// Include database connection
require_once 'db.php';

// Create authors table
$createAuthorsTable = "
CREATE TABLE IF NOT EXISTS authors (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    prefix VARCHAR(10) NOT NULL,
    given_name VARCHAR(100) NOT NULL,
    family_name VARCHAR(100) NOT NULL,
    designation VARCHAR(200) NOT NULL,
    affiliation VARCHAR(300) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mobile VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    orcid_id VARCHAR(50),
    user_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'active', 'suspended') DEFAULT 'pending',
    email_verified BOOLEAN DEFAULT FALSE,
    INDEX (email),
    INDEX (user_id),
    INDEX (registration_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

// Create reviewers table
$createReviewersTable = "
CREATE TABLE IF NOT EXISTS reviewers (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    prefix VARCHAR(10) NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    designation VARCHAR(200) NOT NULL,
    academic_qualifications VARCHAR(300) NOT NULL,
    affiliation VARCHAR(300) NOT NULL,
    area_of_specialization VARCHAR(200) NOT NULL,
    research_interests TEXT NOT NULL,
    research_experience INT(2) NOT NULL,
    scholar_profile VARCHAR(500) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mobile VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    user_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'active', 'suspended') DEFAULT 'pending',
    email_verified BOOLEAN DEFAULT FALSE,
    admin_notes TEXT,
    INDEX (email),
    INDEX (user_id),
    INDEX (registration_date),
    INDEX (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

// Execute table creation
echo "<h2>Creating BJIKS Database Tables</h2>";

try {
    // Create authors table
    if ($conn->query($createAuthorsTable) === TRUE) {
        echo "<p style='color: green;'>Authors table created successfully or already exists.</p>";
    } else {
        echo "<p style='color: red;'>Error creating authors table: " . $conn->error . "</p>";
    }

    // Create reviewers table
    if ($conn->query($createReviewersTable) === TRUE) {
        echo "<p style='color: green;'>Reviewers table created successfully or already exists.</p>";
    } else {
        echo "<p style='color: red;'>Error creating reviewers table: " . $conn->error . "</p>";
    }

    echo "<h3>Table Structures Created:</h3>";
    
    // Show authors table structure
    echo "<h4>Authors Table Structure:</h4>";
    $result = $conn->query("DESCRIBE authors");
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    // Show reviewers table structure
    echo "<h4>Reviewers Table Structure:</h4>";
    $result = $conn->query("DESCRIBE reviewers");
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

$conn->close();
?>

<p><a href="register.php">Go to Registration Page</a></p>
<p><a href="index.php">Go to Home Page</a></p>
