<?php
// Reset admin password to admin123
include_once 'config/database.php';

$newHash = password_hash('admin123', PASSWORD_DEFAULT);
echo "New password hash: " . $newHash . "\n";

$stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
$stmt->bind_param('s', $newHash);

if ($stmt->execute()) {
    echo "Admin password successfully reset to: admin123\n";
    echo "Rows affected: " . $stmt->affected_rows . "\n";
} else {
    echo "Error updating password: " . $conn->error . "\n";
}

// Verify the update
$result = $conn->query("SELECT username, password FROM admins WHERE username = 'admin'");
if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "\nUpdated admin in database:\n";
    echo "Username: " . $admin['username'] . "\n";
    echo "Password hash: " . $admin['password'] . "\n";
    
    // Test verification
    if (password_verify('admin123', $admin['password'])) {
        echo "\n✓ Password verification successful!\n";
    } else {
        echo "\n✗ Password verification failed!\n";
    }
} else {
    echo "\nNo admin user found in database!\n";
}
?>
