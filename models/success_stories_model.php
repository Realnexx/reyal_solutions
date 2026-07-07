<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Ensure success_stories table exists
 */
function ensureSuccessStoriesTableExists() {
    $conn = getDBConnection();
    $sql = "CREATE TABLE IF NOT EXISTS `success_stories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `excerpt` TEXT,
        `content` LONGTEXT,
        `category` VARCHAR(100),
        `image` VARCHAR(255),
        `story_date` DATE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $conn->query($sql);
    $conn->close();
}

// Auto-ensure table exists
ensureSuccessStoriesTableExists();

/**
 * Get all success stories
 */
function getAllSuccessStories() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM success_stories ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $stories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $stories[] = $row;
        }
    }
    
    $conn->close();
    return $stories;
}

/**
 * Get story by ID
 */
function getStoryById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM success_stories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $story = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $story;
}

/**
 * Create story
 */
function createStory($title, $excerpt, $content, $category, $image, $author_name, $author_position, $story_date = null) {
    $conn = getDBConnection();
    if (!$story_date) $story_date = date('Y-m-d');
    
    $stmt = $conn->prepare("INSERT INTO success_stories (title, excerpt, content, category, image, author_name, author_position, story_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $title, $excerpt, $content, $category, $image, $author_name, $author_position, $story_date);
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Update story
 */
function updateStory($id, $title, $excerpt, $content, $category, $image, $author_name, $author_position, $story_date) {
    $conn = getDBConnection();
    if ($image) {
        $stmt = $conn->prepare("UPDATE success_stories SET title = ?, excerpt = ?, content = ?, category = ?, image = ?, author_name = ?, author_position = ?, story_date = ? WHERE id = ?");
        $stmt->bind_param("ssssssssi", $title, $excerpt, $content, $category, $image, $author_name, $author_position, $story_date, $id);
    } else {
        $stmt = $conn->prepare("UPDATE success_stories SET title = ?, excerpt = ?, content = ?, category = ?, author_name = ?, author_position = ?, story_date = ? WHERE id = ?");
        $stmt->bind_param("sssssssi", $title, $excerpt, $content, $category, $author_name, $author_position, $story_date, $id);
    }
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Delete story
 */
function deleteStory($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM success_stories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
