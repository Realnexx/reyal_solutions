<?php
require_once dirname(__DIR__) . '/core/config/database.php';

/**
 * Blog posts model.
 *
 * Follows the same conventions used across the codebase (see pages_model.php):
 *  - Prepared statements with bound parameters
 *  - sanitizeInput() helper for all user-provided values
 *  - Soft delete pattern (is_deleted / deleted_at)
 *  - Author resolved via LEFT JOIN on the users table
 */

/**
 * Generate a URL-friendly slug from a title, ensuring uniqueness in the table.
 */
function generateBlogSlug($title, $excludeId = 0) {
    $conn = getDBConnection();

    $baseSlug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $title), '-'));
    if ($baseSlug === '') {
        $baseSlug = 'blog-post';
    }

    $slug = $baseSlug;
    $counter = 1;

    while (true) {
        if ($excludeId > 0) {
            $stmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ? AND id <> ? LIMIT 1");
            $stmt->bind_param("si", $slug, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ? LIMIT 1");
            $stmt->bind_param("s", $slug);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = ($result && $result->num_rows > 0);
        $stmt->close();

        if (!$exists) {
            break;
        }
        $counter++;
        $slug = $baseSlug . '-' . $counter;
    }

    $conn->close();
    return $slug;
}

/**
 * Get all (non-deleted) blog posts with their author details.
 */
function getAllBlogPosts() {
    $conn = getDBConnection();

    $sql = "SELECT b.*, u.first_name, u.last_name, u.username
            FROM blog_posts b
            LEFT JOIN users u ON b.user_id = u.id
            WHERE b.is_deleted = 0
            ORDER BY b.published_at DESC, b.created_at DESC";
    $result = $conn->query($sql);

    $posts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
    }

    $conn->close();
    return $posts;
}

/**
 * Get a single blog post by ID (including author details).
 */
function getBlogPostById($id) {
    $conn = getDBConnection();

    $stmt = $conn->prepare("SELECT b.*, u.first_name, u.last_name, u.username
                            FROM blog_posts b
                            LEFT JOIN users u ON b.user_id = u.id
                            WHERE b.id = ? AND b.is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $post = null;
    if ($result && $result->num_rows > 0) {
        $post = $result->fetch_assoc();
    }

    $stmt->close();
    $conn->close();
    return $post;
}

/**
 * Create a new blog post. Returns the new insert ID on success or false on failure.
 */
function createBlogPost($data) {
    // Sanitize inputs
    $title       = sanitizeInput($data['title'] ?? '', 'string');
    $excerpt     = sanitizeInput($data['excerpt'] ?? '', 'html');
    $content     = sanitizeInput($data['content'] ?? '', 'html');
    $category    = sanitizeInput($data['category'] ?? 'General', 'string');
    $userId      = sanitizeInput($data['user_id'] ?? null, 'int');
    $status      = sanitizeInput($data['status'] ?? 'draft', 'string');
    $tags        = sanitizeInput($data['tags'] ?? '', 'string');
    $featuredImage = isset($data['featured_image']) ? sanitizeInput($data['featured_image'], 'string') : null;
    $metaTitle   = sanitizeInput($data['meta_title'] ?? '', 'string');
    $metaDesc    = sanitizeInput($data['meta_description'] ?? '', 'html');

    // Build slug from the raw (un-encoded) title
    $rawTitle    = trim($data['title'] ?? '');
    $slug        = generateBlogSlug($rawTitle);

    // Validate required fields
    if (empty($title)) {
        return false;
    }

    // published_at: set when status is published/scheduled
    $publishedAt = null;
    if (in_array($status, ['published', 'scheduled'], true)) {
        $publishedAt = !empty($data['published_at']) ? $data['published_at'] : date('Y-m-d H:i:s');
    }

    $conn = getDBConnection();

    $stmt = $conn->prepare("INSERT INTO blog_posts
        (title, slug, excerpt, content, category, user_id, status, tags, featured_image, meta_title, meta_description, published_at, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    if (!$stmt) {
        error_log("Blog model: Prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }

    // Types: 5 strings (title,slug,excerpt,content,category) + 1 int (user_id) + 6 strings (status,tags,featured_image,meta_title,meta_description,published_at)
    // user_id may legitimately be NULL; mysqli sends NULL for a bound 'i' var that is null at execute time.
    $bindResult = $stmt->bind_param(
        "sssssissssss",
        $title, $slug, $excerpt, $content, $category, $userId, $status, $tags, $featuredImage, $metaTitle, $metaDesc, $publishedAt
    );

    if (!$bindResult) {
        error_log("Blog model: Bind failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }

    $executeResult = $stmt->execute();

    if (!$executeResult) {
        error_log("Blog model: Execute failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }

    $insertId = $conn->insert_id;

    $stmt->close();
    $conn->close();

    return $insertId;
}

/**
 * Update an existing blog post. Regenerates the slug if the title changed.
 */
function updateBlogPost($id, $data) {
    // Sanitize inputs
    $id          = sanitizeInput($id, 'int');
    $title       = sanitizeInput($data['title'] ?? '', 'string');
    $excerpt     = sanitizeInput($data['excerpt'] ?? '', 'html');
    $content     = sanitizeInput($data['content'] ?? '', 'html');
    $category    = sanitizeInput($data['category'] ?? 'General', 'string');
    $userId      = sanitizeInput($data['user_id'] ?? null, 'int');
    $status      = sanitizeInput($data['status'] ?? 'draft', 'string');
    $tags        = sanitizeInput($data['tags'] ?? '', 'string');
    $featuredImage = isset($data['featured_image']) ? sanitizeInput($data['featured_image'], 'string') : null;
    $metaTitle   = sanitizeInput($data['meta_title'] ?? '', 'string');
    $metaDesc    = sanitizeInput($data['meta_description'] ?? '', 'html');

    if (empty($title)) {
        return false;
    }

    // published_at logic
    $publishedAt = null;
    if (in_array($status, ['published', 'scheduled'], true)) {
        $publishedAt = !empty($data['published_at']) ? $data['published_at'] : date('Y-m-d H:i:s');
    }

    $conn = getDBConnection();

    $stmt = $conn->prepare("UPDATE blog_posts SET
        title = ?,
        excerpt = ?,
        content = ?,
        category = ?,
        user_id = ?,
        status = ?,
        tags = ?,
        featured_image = ?,
        meta_title = ?,
        meta_description = ?,
        published_at = ?,
        updated_at = NOW()
        WHERE id = ?");

    if (!$stmt) {
        error_log("Blog model: Prepare failed (update): " . $conn->error);
        $conn->close();
        return false;
    }

    // 12 vars: title(s) excerpt(s) content(s) category(s) user_id(i) status(s) tags(s) featured_image(s) meta_title(s) meta_description(s) published_at(s) id(i)
    $bindResult = $stmt->bind_param(
        "ssssissssssi",
        $title, $excerpt, $content, $category, $userId, $status, $tags, $featuredImage, $metaTitle, $metaDesc, $publishedAt, $id
    );

    if (!$bindResult) {
        error_log("Blog model: Bind failed (update): " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }

    $result = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $result;
}

/**
 * Soft delete a blog post.
 */
function deleteBlogPost($id) {
    $id = sanitizeInput($id, 'int');

    $conn = getDBConnection();

    $stmt = $conn->prepare("UPDATE blog_posts SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);

    $result = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $result;
}

/**
 * Restore a soft-deleted blog post.
 */
function restoreBlogPost($id) {
    $id = sanitizeInput($id, 'int');

    $conn = getDBConnection();

    $stmt = $conn->prepare("UPDATE blog_posts SET is_deleted = 0, deleted_at = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);

    $result = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $result;
}

/**
 * Permanently delete a blog post.
 */
function hardDeleteBlogPost($id) {
    $id = sanitizeInput($id, 'int');

    $conn = getDBConnection();

    $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->bind_param("i", $id);

    $result = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $result;
}

/**
 * Duplicate a blog post (creates a copy with a "(Copy)" suffix in the title).
 */
function duplicateBlogPost($id) {
    $original = getBlogPostById($id);
    if (!$original) {
        return false;
    }

    $copyData = [
        'title'            => $original['title'] . ' (Copy)',
        'excerpt'          => $original['excerpt'] ?? '',
        'content'          => $original['content'] ?? '',
        'category'         => $original['category'] ?? 'General',
        'user_id'          => $original['user_id'] ?? null,
        'status'           => 'draft', // duplicates always start as draft
        'tags'             => $original['tags'] ?? '',
        'featured_image'   => $original['featured_image'] ?? null,
        'meta_title'       => $original['meta_title'] ?? '',
        'meta_description' => $original['meta_description'] ?? '',
    ];

    return createBlogPost($copyData);
}

/**
 * Get all users for the blog author dropdown.
 */
function getAllUsersForBlogAuthor() {
    $conn = getDBConnection();

    $sql = "SELECT id, first_name, last_name, username FROM users WHERE status = 'active' ORDER BY first_name, last_name";
    $result = $conn->query($sql);

    $users = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }

    $conn->close();
    return $users;
}
