<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../register.php");
    exit();
}

$username = trim($_POST['username']);
$full_name = trim($_POST['full_name']);
$voter_id = trim($_POST['voter_id']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validation
$errors = [];

// Validate username
if (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
    $errors[] = "Username can only contain letters, numbers, and underscores";
}

// Validate full name
if (!preg_match('/^[A-Za-z\s]+$/', $full_name)) {
    $errors[] = "Full name can only contain letters and spaces";
}

// Validate voter ID
if (!preg_match('/^[A-Za-z0-9-]+$/', $voter_id)) {
    $errors[] = "Voter ID can only contain letters, numbers, and hyphens";
}

// Validate password
if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters long";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
}

// Check if username or voter_id already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR voter_id = ?");
$stmt->bind_param("ss", $username, $voter_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $errors[] = "Username or Voter ID already exists";
}

if (count($errors) > 0) {
    $error_string = urlencode(implode(", ", $errors));
    header("Location: ../register.php?error=" . $error_string);
    exit();
}

// If validation passes, create the user
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$is_admin = false;

$stmt = $conn->prepare("INSERT INTO users (username, password, full_name, voter_id, is_admin) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssi", $username, $hashed_password, $full_name, $voter_id, $is_admin);

if ($stmt->execute()) {
    header("Location: ../index.php?registered=1");
} else {
    header("Location: ../register.php?error=Registration failed. Please try again.");
}
exit();
?>
