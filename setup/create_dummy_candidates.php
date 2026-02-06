<?php
require_once '../config/database.php';

// Sample platforms
$platforms = [
    "Committed to improving working conditions and ensuring fair compensation for all members.",
    "Focused on modernizing union operations and enhancing communication between management and workers.",
    "Dedicated to promoting workplace safety and professional development opportunities.",
    "Advocating for better healthcare benefits and retirement plans for all union members.",
    "Striving to create a more inclusive and diverse workplace environment.",
    "Working to strengthen our union's position in industry negotiations.",
];

// Sample candidate names
$firstNames = ['John', 'Sarah', 'Michael', 'Emma', 'David', 'Lisa', 'James', 'Maria', 'Robert', 'Jennifer'];
$lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'];

// Get all positions
$positions = $conn->query("SELECT * FROM positions");

// Clear existing candidates
$conn->query("DELETE FROM candidates");

// Reset auto-increment
$conn->query("ALTER TABLE candidates AUTO_INCREMENT = 1");

while ($position = $positions->fetch_assoc()) {
    // Add three candidates for each position
    for ($i = 0; $i < 3; $i++) {
        $firstName = $firstNames[array_rand($firstNames)];
        $lastName = $lastNames[array_rand($lastNames)];
        $fullName = $firstName . ' ' . $lastName;
        $platform = $platforms[array_rand($platforms)];
        
        $stmt = $conn->prepare("INSERT INTO candidates (full_name, position_id, platform) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $fullName, $position['id'], $platform);
        $stmt->execute();
        $stmt->close();
    }
}

echo "Dummy candidates have been added successfully!";
?>
