<?php
require_once 'core/config/database.php';
$conn = getDBConnection();

$updates = [
    'ti-brand-php' => 'fab fa-php',
    'ti-brand-bootstrap' => 'fab fa-bootstrap',
    'ti-brand-nodejs' => 'fab fa-node-js',
    'ti-brand-javascript' => 'fab fa-js',
    'ti-database' => 'fas fa-database',
    'ti-brand-vscode' => 'fas fa-code',
    'ti-brand-react' => 'fab fa-react',
    'ti-brand-python' => 'fab fa-python',
    'ti-brand-aws' => 'fab fa-aws',
    'ti-brand-docker' => 'fab fa-docker'
];

foreach ($updates as $old => $new) {
    $stmt = $conn->prepare("UPDATE tech_stack SET icon = ? WHERE icon = ?");
    $stmt->bind_param("ss", $new, $old);
    $stmt->execute();
    echo "Updated $old to $new: " . $stmt->affected_rows . " rows affected.\n";
}

$conn->close();
?>
