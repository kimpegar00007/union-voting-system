<?php
require_once 'config/database.php';

$hashed_password = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin' AND voter_id = 'ADMIN001'");
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "✓ Admin password has been updated successfully!\n";
    echo "You can now login with:\n";
    echo "Voter ID: ADMIN001\n";
    echo "Password: admin123\n";
} else {
    echo "✗ Error updating password: " . $conn->error . "\n";
}

$stmt->close();
$conn->close();
?>
