<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Ensure team_members table exists
 */
function ensureTeamTableExists() {
    $conn = getDBConnection();
    $sql = "CREATE TABLE IF NOT EXISTS `team_members` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `position` VARCHAR(255) NOT NULL,
        `category` ENUM('founder', 'creative') DEFAULT 'creative',
        `photo` VARCHAR(255),
        `linkedin` VARCHAR(255),
        `social` VARCHAR(255),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $conn->query($sql);
    $conn->close();
}

// Auto-ensure table exists
ensureTeamTableExists();

/**
 * Get all team members
 */
function getAllTeamMembers() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM team_members ORDER BY category ASC, created_at DESC";
    $result = $conn->query($sql);
    
    $members = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
    }
    
    $conn->close();
    return $members;
}

/**
 * Get team member by ID
 */
function getTeamMemberById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM team_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $member = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $member;
}

/**
 * Create team member
 */
function createTeamMember($name, $position, $category, $photo, $linkedin = '', $social = '') {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO team_members (name, position, category, photo, linkedin, social) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $position, $category, $photo, $linkedin, $social);
    $res = $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $res ? $id : false;
}

/**
 * Update team member
 */
function updateTeamMember($id, $name, $position, $category, $photo, $linkedin, $social) {
    $conn = getDBConnection();
    if ($photo) {
        $stmt = $conn->prepare("UPDATE team_members SET name = ?, position = ?, category = ?, photo = ?, linkedin = ?, social = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $name, $position, $category, $photo, $linkedin, $social, $id);
    } else {
        $stmt = $conn->prepare("UPDATE team_members SET name = ?, position = ?, category = ?, linkedin = ?, social = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $name, $position, $category, $linkedin, $social, $id);
    }
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

/**
 * Delete team member
 */
function deleteTeamMember($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
