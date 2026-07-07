<?php
$conn = new mysqli('localhost', 'root', '', 'reyal');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE tasks ADD COLUMN timeline VARCHAR(255) NULL";
if ($conn->query($sql) === TRUE) {
    echo "Column timeline added successfully";
} else {
    echo "Error adding column: " . $conn->error;
}

$conn->close();
?>
