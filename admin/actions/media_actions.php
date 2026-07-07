<?php
require_once '../components/auth_check_api.php';
require_once '../../models/media_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'upload_media') {
    if (!hasPermission('media.create')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    
    if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
        echo json_encode(['success' => false, 'message' => 'No files selected']);
        exit;
    }
    
    $category = sanitizeInput($_POST['category'] ?? 'other', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $isPublic = isset($_POST['is_public']) ? 1 : 0;
    $userId = $_SESSION['user_id'];
    
    $successCount = 0;
    $errors = [];
    
    foreach ($_FILES['files']['name'] as $key => $name) {
        $file = [
            'name' => $_FILES['files']['name'][$key],
            'type' => $_FILES['files']['type'][$key],
            'tmp_name' => $_FILES['files']['tmp_name'][$key],
            'error' => $_FILES['files']['error'][$key],
            'size' => $_FILES['files']['size'][$key]
        ];
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            if (uploadMedia($file, $category, $description, $isPublic, $userId)) {
                $successCount++;
            } else {
                $errors[] = "Failed to upload " . $name;
            }
        } else {
            $errors[] = "Error uploading " . $name . ": Code " . $file['error'];
        }
    }
    
    if ($successCount > 0) {
        addAuditLog($userId, 'upload', 'media', 0, "Uploaded $successCount media files");
        echo json_encode(['success' => true, 'message' => "Successfully uploaded $successCount files.", 'errors' => $errors]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload any files.', 'errors' => $errors]);
    }

} elseif ($action === 'get_media') {
    $filters = [
        'category' => $_POST['category'] ?? '',
        'search' => $_POST['search'] ?? ''
    ];
    $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
    $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 12;
    
    $response = getMediaFiles($filters, $page, $limit);
    
    // Map files for frontend
    $data = array_map(function($file) {
        // Format size
        $size = $file['file_size'];
        if ($size >= 1048576) $size = round($size / 1048576, 2) . ' MB';
        elseif ($size >= 1024) $size = round($size / 1024, 2) . ' KB';
        else $size = $size . ' bytes';
        
        return [
            'id' => $file['id'],
            'filename' => $file['filename'],
            'original_name' => $file['original_name'],
            'file_path' => '../' . $file['file_path'], // Relative to admin root
            'file_type' => $file['file_type'],
            'file_size' => $size,
            'category' => $file['category'],
            'date' => date('M d, Y', strtotime($file['created_at'])),
            'uploader' => $file['uploader_name'] ?? 'System'
        ];
    }, $response['files']);
    
    echo json_encode([
        'success' => true, 
        'media' => $data,
        'pagination' => [
            'total' => $response['total'],
            'page' => $response['page'],
            'limit' => $response['limit'],
            'total_pages' => $response['total_pages']
        ]
    ]);

} elseif ($action === 'delete_media') {
    if (!hasPermission('media.delete')) { echo json_encode(['success' => false, 'message' => 'Permission denied']); exit; }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $media = getMediaById($id);
    
    if ($media && deleteMedia($id)) {
        addAuditLog($_SESSION['user_id'], 'delete', 'media', $id, "Deleted media: " . $media['original_name']);
        echo json_encode(['success' => true, 'message' => 'Media deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete media']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
