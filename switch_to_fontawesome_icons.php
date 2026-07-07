<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

$services = [
    'Math Tutoring' => 'fas fa-calculator',
    'Cyber Security' => 'fas fa-shield-halved'
];

foreach ($services as $name => $icon) {
    $stmt = $conn->prepare("UPDATE services SET icon = ? WHERE name LIKE ?");
    $searchTerm = "%$name%";
    $stmt->bind_param("ss", $icon, $searchTerm);
    $stmt->execute();
    echo "Updated $name with icon $icon. Rows affected: " . $stmt->affected_rows . "\n";
    $stmt->close();
}

$conn->close();
?>
