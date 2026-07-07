<?php
require_once __DIR__ . '/../core/config/database.php';

function uploadMedia($file, $category = 'other', $description = '', $isPublic = 0, $userId = 0) {
    $conn = getDBConnection();
    
    $targetDir = "../../assets/uploads/media/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $originalName = basename($file["name"]);
    $fileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $newFileName = uniqid('media_') . '.' . $fileType;
    $targetFile = $targetDir . $newFileName;
    $filePath = 'assets/uploads/media/' . $newFileName;
    $fileSize = $file["size"];
    $mimeType = $file["type"];
    
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO media (filename, original_name, file_path, file_type, file_size, category, description, is_public, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssissii", $newFileName, $originalName, $filePath, $mimeType, $fileSize, $category, $description, $isPublic, $userId);
        
        if ($stmt->execute()) {
            $id = $stmt->insert_id;
            $stmt->close();
            $conn->close();
            return $id;
        }
    }
    
    $conn->close();
    return false;
}

function getMediaFiles($filters = [], $page = 1, $limit = 12) {
    $conn = getDBConnection();
    
    $where = "WHERE m.is_deleted = 0";
    
    if (!empty($filters['category']) && !in_array($filters['category'], ['All Types', 'Select a category', ''])) {
        $where .= " AND m.category = '" . $conn->real_escape_string(strtolower($filters['category'])) . "'";
    }
    
    if (!empty($filters['search'])) {
        $where .= " AND (m.original_name LIKE '%" . $conn->real_escape_string($filters['search']) . "%' OR m.description LIKE '%" . $conn->real_escape_string($filters['search']) . "%')";
    }

    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM media m $where";
    $countResult = $conn->query($countSql);
    $totalCount = ($countResult) ? $countResult->fetch_assoc()['total'] : 0;
    
    // Get paginated results
    $offset = ($page - 1) * $limit;
    $sql = "SELECT m.*, u.username as uploader_name 
            FROM media m 
            LEFT JOIN users u ON m.uploaded_by = u.id 
            $where
            ORDER BY m.created_at DESC 
            LIMIT $offset, $limit";
    
    $result = $conn->query($sql);
    $files = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $files[] = $row;
        }
    }
    
    $conn->close();
    return [
        'files' => $files,
        'total' => (int)$totalCount,
        'page' => (int)$page,
        'limit' => (int)$limit,
        'total_pages' => ceil($totalCount / $limit)
    ];
}

function getMediaById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM media WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $media = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $media;
}

function deleteMedia($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE media SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}
