<?php
require_once __DIR__ . '/../core/config/database.php';

function uploadProjectFile($file, $projectId, $ownerId, $type, $description, $userId) {
    $conn = getDBConnection();
    
    $targetDir = "../../assets/uploads/files/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $originalName = basename($file["name"]);
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $newFileName = uniqid('file_') . '.' . $fileExt;
    $targetFile = $targetDir . $newFileName;
    $filePath = 'assets/uploads/files/' . $newFileName;
    $fileSize = $file["size"];
    $mimeType = $file["type"];
    
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO project_files (original_name, saved_name, file_path, file_size, mime_type, file_type, project_id, owner_id, description, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $pId = empty($projectId) ? null : $projectId;
        $oId = empty($ownerId) ? null : $ownerId;

        $stmt->bind_param("sssissiiis", $originalName, $newFileName, $filePath, $fileSize, $mimeType, $type, $pId, $oId, $description, $userId);
        
        if ($stmt->execute()) {
            $id = $stmt->insert_id;
            $stmt->close();
            $conn->close();
            return $id;
        } else {
            error_log("DB Insert Error: " . $stmt->error);
        }
    }
    
    $conn->close();
    return false;
}

function getAllProjectFiles() {
    $conn = getDBConnection();
    $sql = "SELECT f.*, p.name as project_name, u.first_name, u.last_name 
            FROM project_files f 
            LEFT JOIN projects p ON f.project_id = p.id 
            LEFT JOIN users u ON f.owner_id = u.id 
            ORDER BY f.created_at DESC";
    $result = $conn->query($sql);
    $files = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['owner_name'] = !empty($row['first_name']) ? trim($row['first_name'] . ' ' . $row['last_name']) : 'Unassigned';
            $files[] = $row;
        }
    }
    $conn->close();
    return $files;
}

function getProjectFileById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM project_files WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $file = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $file;
}

function updateProjectFileMetadata($id, $fileName, $projectId, $ownerId, $type, $description) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE project_files SET original_name = ?, project_id = ?, owner_id = ?, file_type = ?, description = ? WHERE id = ?");
    
    $pId = empty($projectId) ? null : $projectId;
    $oId = empty($ownerId) ? null : $ownerId;
    
    $stmt->bind_param("siissi", $fileName, $pId, $oId, $type, $description, $id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

function deleteProjectFile($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT file_path FROM project_files WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $path = __DIR__ . '/../' . $row['file_path'];
        if (file_exists($path) && is_file($path)) {
            unlink($path); // Hard delete from filesystem
        }
    }
    $stmt->close();

    $stmt2 = $conn->prepare("DELETE FROM project_files WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $success = $stmt2->execute();
    $stmt2->close();
    $conn->close();
    
    return $success;
}
?>
