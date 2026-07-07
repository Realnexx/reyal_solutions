<?php
require_once '../core/config/database.php';
require_once '../core/auth/auth.php';

// Check if user is logged in
requireLogin();

// Test query to see if users exist
$userSql = "SELECT id, first_name, last_name, username, status FROM users ORDER BY first_name, last_name LIMIT 10";
$userResult = $conn->query($userSql);

echo "<h2>Debug: Users Query Result</h2>";
echo "<p>Query: " . $userSql . "</p>";

if ($userResult) {
    $users = [];
    while ($userRow = $userResult->fetch_assoc()) {
        $users[] = $userRow;
    }
    
    echo "<p>Number of users found: " . count($users) . "</p>";
    
    if (count($users) > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Username</th><th>Status</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['first_name'] . "</td>";
            echo "<td>" . $user['last_name'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found in the database!</p>";
    }
} else {
    echo "<p>Error executing query: " . $conn->error . "</p>";
}

// Also check if the pages table exists and has data
$pagesSql = "SELECT COUNT(*) as count FROM pages";
$pagesResult = $conn->query($pagesSql);

if ($pagesResult) {
    $count = $pagesResult->fetch_assoc()['count'];
    echo "<p>Number of pages in table: " . $count . "</p>";
} else {
    echo "<p>Error checking pages table: " . $conn->error . "</p>";
}

$conn->close();
?>