<?php
// Admin setup script for BJIKS
require_once '../pages/db.php';

// Create admin users table
$createAdminTable = "
CREATE TABLE IF NOT EXISTS admin_users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'admin',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (username),
    INDEX (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

// Create admin sessions table
$createSessionsTable = "
CREATE TABLE IF NOT EXISTS admin_sessions (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(128) NOT NULL UNIQUE,
    admin_id INT(11) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP DEFAULT (CURRENT_TIMESTAMP + INTERVAL 24 HOUR),
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE,
    INDEX (session_id),
    INDEX (admin_id),
    INDEX (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

echo "<h2>BJIKS Admin Setup</h2>";

try {
    // Create admin users table
    if ($conn->query($createAdminTable) === TRUE) {
        echo "<p style='color: green;'>Admin users table created successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error creating admin users table: " . $conn->error . "</p>";
    }

    // Create sessions table
    if ($conn->query($createSessionsTable) === TRUE) {
        echo "<p style='color: green;'>Admin sessions table created successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error creating sessions table: " . $conn->error . "</p>";
    }

    // Check if admin user exists
    $check_admin = "SELECT id FROM admin_users WHERE username = 'thebjiksadmin'";
    $result = $conn->query($check_admin);
    
    if ($result->num_rows == 0) {
        // Create admin user with specified credentials
        $username = 'thebjiksadmin';
        $password = 'bjiks@123';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $full_name = 'BJIKS Administrator';
        $email = 'admin@bjiks.rasa.org.in';
        
        $insert_admin = "INSERT INTO admin_users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, 'super_admin')";
        $stmt = $conn->prepare($insert_admin);
        $stmt->bind_param("ssss", $username, $hashed_password, $full_name, $email);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>Admin user created successfully!</p>";
            echo "<p><strong>Username:</strong> thebjiksadmin</p>";
            echo "<p><strong>Password:</strong> bjiks@123</p>";
        } else {
            echo "<p style='color: red;'>Error creating admin user: " . $stmt->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>Admin user 'thebjiksadmin' already exists.</p>";
    }

    // Show current admin users
    echo "<h3>Current Admin Users:</h3>";
    $result = $conn->query("SELECT id, username, full_name, email, role, status, created_at FROM admin_users ORDER BY created_at DESC");
    
    if ($result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['role']) . "</td>";
            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
            echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No admin users found.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

$conn->close();

echo "<hr>";
echo "<p><a href='login.php'>Go to Admin Login</a></p>";
echo "<p><a href='../pages/register.php'>Go to User Registration</a></p>";
echo "<p><a href='../index.php'>Go to Main Site</a></p>";
?>
