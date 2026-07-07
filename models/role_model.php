<?php
require_once __DIR__ . '/../core/config/database.php';
require_once __DIR__ . '/../core/helpers/functions.php';

/**
 * Get all roles with user and permission counts
 */
function getAllRolesWithCounts()
{
    $conn = getDBConnection();

    $sql = "SELECT r.*, 
            (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id AND u.deleted_at IS NULL) as user_count,
            (SELECT COUNT(*) FROM role_permissions rp WHERE rp.role_id = r.id) as permission_count
            FROM roles r 
            ORDER BY r.name ASC";

    $result = $conn->query($sql);

    $roles = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $roles[] = $row;
        }
    }

    $conn->close();
    return $roles;
}

/**
 * Get role by ID
 */
function getRoleById($id)
{
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');

    $stmt = $conn->prepare("SELECT * FROM roles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $role = null;
    if ($result && $result->num_rows > 0) {
        $role = $result->fetch_assoc();
    }

    $stmt->close();
    $conn->close();
    return $role;
}

/**
 * Create a new role
 */
function createRole($name, $description, $slug = null)
{
    $conn = getDBConnection();

    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    if ($slug === null) {
        $slug = strtolower(str_replace(' ', '-', $name));
    } else {
        $slug = sanitizeInput($slug, 'string');
    }

    $stmt = $conn->prepare("INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)");
    if (!$stmt) {
        error_log("Role model: Create failed to prepare: " . $conn->error);
        $conn->close();
        return false;
    }

    $stmt->bind_param("sss", $name, $slug, $description);
    $result = $stmt->execute();

    if (!$result) {
        error_log("Role model: Create failed to execute: " . $stmt->error);
        $insertId = false;
    } else {
        $insertId = $conn->insert_id;
    }

    $stmt->close();
    $conn->close();

    return $insertId;
}

/**
 * Update a role
 */
function updateRole($id, $name, $description, $slug = null)
{
    $conn = getDBConnection();

    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    if ($slug === null) {
        $slug = strtolower(str_replace(' ', '-', $name));
    } else {
        $slug = sanitizeInput($slug, 'string');
    }

    $stmt = $conn->prepare("UPDATE roles SET name = ?, slug = ?, description = ?, updated_at = NOW() WHERE id = ?");
    if (!$stmt) {
        error_log("Role model: Update failed to prepare: " . $conn->error);
        $conn->close();
        return false;
    }

    $stmt->bind_param("sssi", $name, $slug, $description, $id);
    $result = $stmt->execute();

    if (!$result) {
        error_log("Role model: Update failed to execute: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    return $result;
}


/**
 * Delete a role
 */
function deleteRole($id)
{
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');

    // Start transaction
    $conn->begin_transaction();

    try {
        // Delete role permissions
        $stmt1 = $conn->prepare("DELETE FROM role_permissions WHERE role_id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();

        // Delete user roles
        $stmt2 = $conn->prepare("DELETE FROM user_roles WHERE role_id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();

        // Delete role
        $stmt3 = $conn->prepare("DELETE FROM roles WHERE id = ?");
        $stmt3->bind_param("i", $id);
        $stmt3->execute();

        $conn->commit();
        $result = true;
    } catch (Exception $e) {
        $conn->rollback();
        $result = false;
    }

    $conn->close();
    return $result;
}

/**
 * Get all permissions grouped by page
 */
function getAllPermissions()
{
    $conn = getDBConnection();

    // Fetch all active permissions with page names
    $sql = "SELECT p.id, p.name, p.slug, p.category, p.page_id, pg.name as page_name, p.description, p.status 
            FROM permissions p 
            JOIN pages pg ON p.page_id = pg.id
            WHERE p.is_deleted = 0 AND pg.is_deleted = 0
            ORDER BY pg.name, p.category, p.name ASC";
    $result = $conn->query($sql);

    $permissions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row;
        }
    }

    $conn->close();
    return $permissions;
}

/**
 * Get permissions for a specific role
 */
function getRolePermissions($roleId)
{
    $conn = getDBConnection();
    $roleId = sanitizeInput($roleId, 'int');

    $stmt = $conn->prepare("SELECT permission_id FROM role_permissions WHERE role_id = ?");
    $stmt->bind_param("i", $roleId);
    $stmt->execute();
    $result = $stmt->get_result();

    $permissions = [];
    while ($row = $result->fetch_assoc()) {
        $permissions[] = $row['permission_id'];
    }

    $stmt->close();
    $conn->close();
    return $permissions;
}

/**
 * Update role permissions
 * $permissions format: [permission_id => ['view' => 1, 'create' => 0, ...], ...]
 */
function updateRolePermissions($roleId, $permissions)
{
    $conn = getDBConnection();
    $roleId = sanitizeInput($roleId, 'int');

    // Start transaction
    $conn->begin_transaction();

    try {
        // First delete all existing permissions for this role
        $stmt1 = $conn->prepare("DELETE FROM role_permissions WHERE role_id = ?");
        $stmt1->bind_param("i", $roleId);
        $stmt1->execute();

        // Insert new structured permissions
        if (!empty($permissions) && is_array($permissions)) {
            $stmt2 = $conn->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
            foreach ($permissions as $permissionId) {
                $permissionId = sanitizeInput($permissionId, 'int');
                $stmt2->bind_param("ii", $roleId, $permissionId);
                $stmt2->execute();
            }
        }

        $conn->commit();
        $result = true;
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Role model: updateRolePermissions failed: " . $e->getMessage());
        $result = false;
    }

    $conn->close();
    return $result;
}

/**
 * Get all permissions with page info (for global permissions management)
 */
function getAllPages()
{
    $conn = getDBConnection();
    $sql = "SELECT p.id, p.name, p.slug, p.category, p.page_id, pg.name as page_name, p.description, p.status 
            FROM permissions p 
            JOIN pages pg ON p.page_id = pg.id
            WHERE p.is_deleted = 0 
            ORDER BY pg.name, p.category, p.name ASC";
    $result = $conn->query($sql);
    $permissions = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row;
        }
    }
    $conn->close();
    return $permissions;
}

/**
 * Get all active pages for dropdown selection
 */
function getActivePages()
{
    $conn = getDBConnection();
    $result = $conn->query("SELECT id, name FROM pages WHERE is_deleted = 0 AND status = 'active' ORDER BY name ASC");
    $pages = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pages[] = $row;
        }
    }
    $conn->close();
    return $pages;
}

/**
 * Get a single permission by ID
 */
function getPageById($id)
{
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    $stmt = $conn->prepare("SELECT id, name, slug, category, page_id, description, status FROM permissions WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $permission = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
    $stmt->close();
    $conn->close();
    return $permission;
}

/**
 * Create a new permission
 */
function createPage($name, $description = '', $slug = '', $category = '', $page_id = 0)
{
    $conn = getDBConnection();
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    $slug = sanitizeInput($slug, 'string');
    $category = sanitizeInput($category, 'string');
    $page_id = sanitizeInput($page_id, 'int');

    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    }

    $stmt = $conn->prepare("INSERT INTO permissions (name, description, slug, category, page_id, status, is_deleted, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'active', 0, NOW(), NOW())");
    if (!$stmt) {
        error_log("createPage prepare failed: " . $conn->error);
        $conn->close();
        return false;
    }
    $stmt->bind_param("ssssi", $name, $description, $slug, $category, $page_id);
    $result = $stmt->execute();
    $insertId = $result ? $conn->insert_id : false;
    if (!$result)
        error_log("createPage error: " . $stmt->error);
    $stmt->close();
    $conn->close();
    return $insertId;
}

/**
 * Update a permission
 */
function updatePage($id, $name, $description = '', $status = 'active', $slug = '', $category = '', $page_id = 0)
{
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    $name = sanitizeInput($name, 'string');
    $description = sanitizeInput($description, 'string');
    $slug = sanitizeInput($slug, 'string');
    $category = sanitizeInput($category, 'string');
    $page_id = sanitizeInput($page_id, 'int');
    $status = in_array($status, ['active', 'inactive']) ? $status : 'active';

    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    }

    $stmt = $conn->prepare("UPDATE permissions SET name = ?, description = ?, slug = ?, category = ?, page_id = ?, status = ?, updated_at = NOW() WHERE id = ? AND is_deleted = 0");
    if (!$stmt) {
        $conn->close();
        return false;
    }
    $stmt->bind_param("ssssisi", $name, $description, $slug, $category, $page_id, $status, $id);
    $result = $stmt->execute();
    if (!$result)
        error_log("updatePage error: " . $stmt->error);
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Soft-delete a permission (and remove its role_permissions)
 */
function deletePage($id)
{
    $conn = getDBConnection();
    $id = sanitizeInput($id, 'int');
    $conn->begin_transaction();
    try {
        $stmt1 = $conn->prepare("DELETE FROM role_permissions WHERE permission_id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();
        $stmt1->close();
        $stmt2 = $conn->prepare("UPDATE permissions SET is_deleted = 1, deleted_at = NOW() WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $stmt2->close();
        $conn->commit();
        $result = true;
    } catch (Exception $e) {
        $conn->rollback();
        error_log("deletePage error: " . $e->getMessage());
        $result = false;
    }
    $conn->close();
    return $result;
}

