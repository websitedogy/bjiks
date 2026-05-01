<?php
// Setup script to add volume and issue columns to issues table
require_once '../pages/db.php';

echo "<h2>Setting up Volume and Issue Columns</h2>";

// Check if columns already exist
$check_volume = $conn->query("SHOW COLUMNS FROM issues LIKE 'volume'");
$check_issue = $conn->query("SHOW COLUMNS FROM issues LIKE 'issue'");

$volume_exists = $check_volume && $check_volume->num_rows > 0;
$issue_exists = $check_issue && $check_issue->num_rows > 0;

if (!$volume_exists) {
    // Add volume column
    $add_volume = "ALTER TABLE issues ADD COLUMN volume INT(11) DEFAULT 1 AFTER category";
    if ($conn->query($add_volume) === TRUE) {
        echo "<p style='color: green;'>Volume column added successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error adding volume column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>Volume column already exists.</p>";
}

if (!$issue_exists) {
    // Add issue column
    $add_issue = "ALTER TABLE issues ADD COLUMN issue INT(11) DEFAULT 1 AFTER volume";
    if ($conn->query($add_issue) === TRUE) {
        echo "<p style='color: green;'>Issue column added successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error adding issue column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>Issue column already exists.</p>";
}

// Show current table structure
echo "<h3>Current Issues Table Structure:</h3>";
$result = $conn->query("DESCRIBE issues");
if ($result) {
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

echo "<hr>";
echo "<p><a href='current_issues.php'>Go to Issues Management</a></p>";
echo "<p><a href='dashboard.php'>Go to Admin Dashboard</a></p>";
?>
