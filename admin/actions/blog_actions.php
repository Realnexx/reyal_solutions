<?php
require_once '../components/auth_check_api.php';
require_once '../../models/blog_model.php';
require_once '../../core/helpers/functions.php';

// All requests must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

try {
    switch ($action) {
        case 'create_blog':
            createBlogAction();
            break;
        case 'get_blog':
            getBlogAction();
            break;
        case 'update_blog':
            updateBlogAction();
            break;
        case 'delete_blog':
            deleteBlogAction();
            break;
        case 'restore_blog':
            restoreBlogAction();
            break;
        case 'hard_delete_blog':
            hardDeleteBlogAction();
            break;
        case 'duplicate_blog':
            duplicateBlogAction();
            break;
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            exit;
    }
} catch (Exception $e) {
    error_log('Blog Actions Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing your request']);
}

function createBlogAction() {
    if (!hasPermission('blog.create')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }

    // Handle featured image upload (optional)
    $featuredImage = handleFeaturedImageUpload();

    $data = [
        'title'            => $_POST['title'] ?? '',
        'excerpt'          => $_POST['excerpt'] ?? '',
        'content'          => $_POST['content'] ?? '',
        'category'         => $_POST['category'] ?? 'General',
        'user_id'          => isset($_POST['user_id']) && $_POST['user_id'] !== '' ? $_POST['user_id'] : null,
        'status'           => $_POST['status'] ?? 'draft',
        'tags'             => $_POST['tags'] ?? '',
        'featured_image'   => $featuredImage,
        'meta_title'       => $_POST['meta_title'] ?? '',
        'meta_description' => $_POST['meta_description'] ?? '',
        'published_at'     => $_POST['published_at'] ?? '',
    ];

    if (empty(trim($data['title']))) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Post title is required']);
        return;
    }

    $result = createBlogPost($data);

    if ($result) {
        // Audit log
        addAuditLog($_SESSION['user_id'] ?? null, 'create', 'blog_posts', $result, 'Created blog post: ' . ($_POST['title'] ?? ''));
        echo json_encode(['success' => true, 'message' => 'Blog post created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to create blog post']);
    }
}

function getBlogAction() {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Blog post ID is required']);
        return;
    }

    $post = getBlogPostById($id);

    if ($post) {
        echo json_encode(['success' => true, 'blog' => $post]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Blog post not found']);
    }
}

function updateBlogAction() {
    if (!hasPermission('blog.edit')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Blog post ID is required']);
        return;
    }

    $existing = getBlogPostById($id);
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Blog post not found']);
        return;
    }

    // Featured image: keep existing unless a new one was uploaded
    $featuredImage = handleFeaturedImageUpload();
    if ($featuredImage === null) {
        $featuredImage = $existing['featured_image'];
    }

    $data = [
        'title'            => $_POST['title'] ?? '',
        'excerpt'          => $_POST['excerpt'] ?? '',
        'content'          => $_POST['content'] ?? '',
        'category'         => $_POST['category'] ?? 'General',
        'user_id'          => isset($_POST['user_id']) && $_POST['user_id'] !== '' ? $_POST['user_id'] : null,
        'status'           => $_POST['status'] ?? 'draft',
        'tags'             => $_POST['tags'] ?? '',
        'featured_image'   => $featuredImage,
        'meta_title'       => $_POST['meta_title'] ?? '',
        'meta_description' => $_POST['meta_description'] ?? '',
        'published_at'     => $_POST['published_at'] ?? '',
    ];

    if (empty(trim($data['title']))) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Post title is required']);
        return;
    }

    $result = updateBlogPost($id, $data);

    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? null, 'update', 'blog_posts', $id, 'Updated blog post: ' . ($_POST['title'] ?? ''));
        echo json_encode(['success' => true, 'message' => 'Blog post updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update blog post']);
    }
}

function deleteBlogAction() {
    if (!hasPermission('blog.delete')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Blog post ID is required']);
        return;
    }

    $result = deleteBlogPost($id);

    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? null, 'delete', 'blog_posts', $id, 'Soft-deleted blog post');
        echo json_encode(['success' => true, 'message' => 'Blog post deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete blog post']);
    }
}

function restoreBlogAction() {
    if (!hasPermission('blog.edit')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Blog post ID is required']);
        return;
    }

    $result = restoreBlogPost($id);

    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? null, 'restore', 'blog_posts', $id, 'Restored blog post');
        echo json_encode(['success' => true, 'message' => 'Blog post restored successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to restore blog post']);
    }
}

function hardDeleteBlogAction() {
    if (!hasPermission('blog.delete')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Blog post ID is required']);
        return;
    }

    $result = hardDeleteBlogPost($id);

    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? null, 'force_delete', 'blog_posts', $id, 'Permanently deleted blog post');
        echo json_encode(['success' => true, 'message' => 'Blog post permanently deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete blog post']);
    }
}

function duplicateBlogAction() {
    if (!hasPermission('blog.duplicate')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Permission denied']);
        return;
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Blog post ID is required']);
        return;
    }

    $result = duplicateBlogPost($id);

    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? null, 'duplicate', 'blog_posts', $id, 'Duplicated blog post');
        echo json_encode(['success' => true, 'message' => 'Blog post duplicated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to duplicate blog post']);
    }
}

/**
 * Process an optional featured image upload from $_FILES['featured_image'].
 * Returns the stored relative path, or null when no file was uploaded.
 */
function handleFeaturedImageUpload() {
    if (!isset($_FILES['featured_image']) || $_FILES['featured_image']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES['featured_image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // Basic validation
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedTypes, true)) {
        return null;
    }

    if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        return null;
    }

    $uploadDir = __DIR__ . '/../uploads/blog/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        $ext = 'jpg';
    }

    $filename = 'blog_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'uploads/blog/' . $filename;
    }

    return null;
}
