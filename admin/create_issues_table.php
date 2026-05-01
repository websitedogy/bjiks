<?php
// Create issues table for BJIKS
require_once '../pages/db.php';

echo "<h2>BJIKS Issues Table Setup</h2>";

// Create issues table
$createIssuesTable = "
CREATE TABLE IF NOT EXISTS issues (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords VARCHAR(255),
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    author_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    view_count INT(11) DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (slug),
    INDEX (status),
    INDEX (author_name),
    INDEX (category),
    INDEX (published_at),
    INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

try {
    // Create issues table
    if ($conn->query($createIssuesTable) === TRUE) {
        echo "<p style='color: green;'>Issues table created successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error creating issues table: " . $conn->error . "</p>";
    }

    // Check if issues table exists and show structure
    $result = $conn->query("DESCRIBE issues");
    if ($result) {
        echo "<h3>Issues Table Structure:</h3>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    // Show current issues count
    $result = $conn->query("SELECT COUNT(*) as count FROM issues");
    if ($result) {
        $count = $result->fetch_assoc()['count'];
        echo "<h3>Current Issues Count: " . $count . "</h3>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

$conn->close();

echo "<hr>";
echo "<p><a href='current_issues.php'>Go to Issues Management</a></p>";
echo "<p><a href='dashboard.php'>Go to Admin Dashboard</a></p>";
?>
