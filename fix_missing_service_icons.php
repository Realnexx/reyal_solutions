<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

$services = [
    'Math Tutoring' => 'ti-calculator',
    'Cyber Security' => 'ti-shield-lock'
];

foreach ($services as $name => $icon) {
    $stmt = $conn->prepare("UPDATE services SET icon = ? WHERE name LIKE ? AND (icon IS NULL OR icon = '')");
    $searchTerm = "%$name%";
    $stmt->bind_param("ss", $icon, $searchTerm);
    $stmt->execute();
    echo "Updated $name with icon $icon. Rows affected: " . $stmt->affected_rows . "\n";
    $stmt->close();
}

$conn->close();
?>
