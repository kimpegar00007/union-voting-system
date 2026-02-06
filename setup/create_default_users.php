<?php
require_once '../config/database.php';

// Create admin user
$admin_password = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password, full_name, voter_id, is_admin) VALUES (?, ?, ?, ?, ?)");
$admin_username = "admin";
$admin_fullname = "System Administrator";
$admin_voter_id = "ADMIN001";
$is_admin = true;

try {
    $stmt->bind_param("ssssi", $admin_username, $admin_password, $admin_fullname, $admin_voter_id, $is_admin);
    $stmt->execute();
    echo "Admin user created successfully!\n";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { // Duplicate entry error
        echo "Admin user already exists.\n";
    } else {
        throw $e;
    }
}

// Create a sample voter
$voter_password = password_hash("voter123", PASSWORD_DEFAULT);
$voter_username = "voter";
$voter_fullname = "John Doe";
$voter_id = "VOTER001";
$is_admin = false;

try {
    $stmt->bind_param("ssssi", $voter_username, $voter_password, $voter_fullname, $voter_id, $is_admin);
    $stmt->execute();
    echo "Sample voter created successfully!\n";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { // Duplicate entry error
        echo "Sample voter already exists.\n";
    } else {
        throw $e;
    }
}

// Create second admin user
$admin2_password = password_hash("admin456", PASSWORD_DEFAULT);
$admin2_username = "admin2";
$admin2_fullname = "Second Administrator";
$admin2_voter_id = "ADMIN002";
$is_admin = true;

try {
    $stmt->bind_param("ssssi", $admin2_username, $admin2_password, $admin2_fullname, $admin2_voter_id, $is_admin);
    $stmt->execute();
    echo "Second admin user created successfully!\n";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { // Duplicate entry error
        echo "Second admin user already exists.\n";
    } else {
        throw $e;
    }
}

// Create second voter
$voter2_password = password_hash("voter456", PASSWORD_DEFAULT);
$voter2_username = "voter2";
$voter2_fullname = "Jane Smith";
$voter2_id = "VOTER002";
$is_admin = false;

try {
    $stmt->bind_param("ssssi", $voter2_username, $voter2_password, $voter2_fullname, $voter2_id, $is_admin);
    $stmt->execute();
    echo "Second voter created successfully!\n";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { // Duplicate entry error
        echo "Second voter already exists.\n";
    } else {
        throw $e;
    }
}

echo "\nDefault Credentials:\n";
echo "Admin Login:\n";
echo "Voter ID: ADMIN001\n";
echo "Password: admin123\n\n";
echo "Sample Voter Login:\n";
echo "Voter ID: VOTER001\n";
echo "Password: voter123\n\n";
echo "Second Admin Login:\n";
echo "Voter ID: ADMIN002\n";
echo "Password: admin456\n\n";
echo "Second Voter Login:\n";
echo "Voter ID: VOTER002\n";
echo "Password: voter456\n";
?>
