<?php
// Add volume and issue columns to issues table
require_once '../pages/db.php';

echo "<h2>Adding Volume and Issue Columns to Issues Table</h2>";

// Add volume column
$addVolumeColumn = "ALTER TABLE issues ADD COLUMN volume INT(11) DEFAULT 1 AFTER category";
if ($conn->query($addVolumeColumn) === TRUE) {
    echo "<p style='color: green;'>Volume column added successfully.</p>";
} else {
    echo "<p style='color: red;'>Error adding volume column: " . $conn->error . "</p>";
}

// Add issue column
$addIssueColumn = "ALTER TABLE issues ADD COLUMN issue INT(11) DEFAULT 1 AFTER volume";
if ($conn->query($addIssueColumn) === TRUE) {
    echo "<p style='color: green;'>Issue column added successfully.</p>";
} else {
    echo "<p style='color: red;'>Error adding issue column: " . $conn->error . "</p>";
}

// Show updated table structure
echo "<h3>Updated Issues Table Structure:</h3>";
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

$conn->close();

echo "<hr>";
echo "<p><a href='current_issues.php'>Go to Issues Management</a></p>";
echo "<p><a href='dashboard.php'>Go to Admin Dashboard</a></p>";
?>
