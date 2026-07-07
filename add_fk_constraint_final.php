<?php
require_once 'core/config/database.php';

$conn = getDBConnection();

echo "Adding foreign key constraint for user_id...\n";

// Add the foreign key constraint
$result = $conn->query('ALTER TABLE subscriptions ADD CONSTRAINT fk_subscriptions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE');
if ($result) {
    echo "Successfully added foreign key constraint for user_id!\n";
} else {
    echo "Error adding constraint: " . $conn->error . "\n";
}

$conn->close();
?>