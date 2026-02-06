<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['vote'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$votes = $_POST['vote'];

// Start transaction
$conn->begin_transaction();

try {
    // Check if user has already voted
    $stmt = $conn->prepare("SELECT position_id FROM votes WHERE voter_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $voted_positions = [];
    while ($row = $result->fetch_assoc()) {
        $voted_positions[] = $row['position_id'];
    }
    
    // Check for positions user has already voted for
    foreach ($votes as $position_id => $candidate_id) {
        if (in_array($position_id, $voted_positions)) {
            throw new Exception("You have already voted for one or more positions.");
        }
    }
    
    // Insert votes
    $stmt = $conn->prepare("INSERT INTO votes (voter_id, candidate_id, position_id) VALUES (?, ?, ?)");
    
    foreach ($votes as $position_id => $candidate_id) {
        $stmt->bind_param("iii", $user_id, $candidate_id, $position_id);
        $stmt->execute();
    }
    
    $conn->commit();
    $_SESSION['has_voted'] = true;
    header("Location: thank_you.php");
    exit();
    
} catch (Exception $e) {
    $conn->rollback();
    header("Location: dashboard.php?error=" . urlencode($e->getMessage()) . "#voting-form");
    exit();
}
?>
