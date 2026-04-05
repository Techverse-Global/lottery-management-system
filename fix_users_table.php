<?php
// Add password column to users table
include_once 'config/database.php';

$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS password VARCHAR(255) NOT NULL AFTER phone";

if ($conn->query($sql)) {
    echo "✓ Password column added successfully to users table\n";
} else {
    echo "Error: " . $conn->error . "\n";
    
    // Try without IF NOT EXISTS for older MySQL versions
    $sql2 = "ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL AFTER phone";
    if ($conn->query($sql2)) {
        echo "✓ Password column added successfully\n";
    } else {
        echo "Error adding column: " . $conn->error . "\n";
    }
}

// Verify the column was added
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'password'");
if ($result->num_rows > 0) {
    echo "✓ Verified: password column exists in users table\n";
} else {
    echo "✗ Password column not found\n";
}
?>
