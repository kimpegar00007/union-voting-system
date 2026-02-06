<?php
require_once '../config/database.php';

$positions = [
    [
        'name' => 'President',
        'description' => 'Lead the union and represent members in high-level negotiations and decision-making.'
    ],
    [
        'name' => 'Vice President',
        'description' => 'Support the president and act as leader in their absence.'
    ],
    [
        'name' => 'Secretary',
        'description' => 'Maintain records, handle correspondence, and manage administrative duties.'
    ],
    [
        'name' => 'Treasurer',
        'description' => 'Manage union finances, budgets, and financial reporting.'
    ],
    [
        'name' => 'Business Manager/Organizer',
        'description' => 'Coordinate union activities and manage day-to-day operations.'
    ],
    [
        'name' => 'Union Steward/Representative',
        'description' => 'Represent members in workplace issues and ensure contract compliance.'
    ],
    [
        'name' => 'Union Learning Representative',
        'description' => 'Promote and coordinate learning and development opportunities for members.'
    ],
    [
        'name' => 'Communication Officer',
        'description' => 'Manage internal and external communications, including newsletters and social media.'
    ],
    [
        'name' => 'Equality Representative',
        'description' => 'Promote equality, diversity, and inclusion within the union.'
    ],
    [
        'name' => 'Equipment and Safety Officer',
        'description' => 'Oversee workplace safety and equipment maintenance standards.'
    ],
    [
        'name' => 'Union Affairs Officer',
        'description' => 'Handle internal union matters and member relations.'
    ]
];

// Clear existing positions
$conn->query("TRUNCATE TABLE positions");

// Add new positions
$stmt = $conn->prepare("INSERT INTO positions (position_name, description) VALUES (?, ?)");

foreach ($positions as $position) {
    $stmt->bind_param("ss", $position['name'], $position['description']);
    $stmt->execute();
    echo "Added position: " . $position['name'] . "\n";
}

echo "\nAll positions have been added successfully!";
?>
