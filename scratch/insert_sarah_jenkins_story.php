<?php
require 'core/config/database.php';
require 'models/success_stories_model.php';

$conn = getDBConnection();

// Check if it already exists to avoid duplicate entries on rerun
$res = $conn->query("SELECT id FROM success_stories WHERE author_name = 'Sarah Jenkins' LIMIT 1");
if ($res && $res->num_rows > 0) {
    echo "Sarah Jenkins success story already exists in database.\n";
} else {
    $insertedId = createStory(
        "Deployment Flow Optimization",
        "Reyal Solutions transformed our deployment flow, reducing release cycle duration by 40%.",
        "Reyal Solutions transformed our deployment flow, reducing release cycle duration by 40%.",
        "Cloud & DevOps",
        "", // no image
        "Sarah Jenkins",
        "CTO, Apex Logistics",
        date('Y-m-d')
    );
    if ($insertedId) {
        echo "Successfully inserted Sarah Jenkins success story with ID: $insertedId\n";
    } else {
        echo "Failed to insert Sarah Jenkins success story.\n";
    }
}
$conn->close();
