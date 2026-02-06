<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $voter_id = $_POST['voter_id'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, password, full_name, is_admin FROM users WHERE voter_id = ?");
    $stmt->bind_param("s", $voter_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            header("Location: " . ($user['is_admin'] ? "../admin/dashboard.php" : "../dashboard.php"));
            exit();
        }
    }
    
    header("Location: ../index.php?error=Invalid credentials");
    exit();
}

header("Location: ../index.php");
exit();
?>
