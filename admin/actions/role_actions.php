<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../models/role_model.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create_role':
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Role name is required']);
            break;
        }

        $roleId = createRole($name, $description);

        if ($roleId) {
            addAuditLog($_SESSION['user_id'], 'create', 'roles', $roleId, 'Created role: ' . $name);
            echo json_encode(['success' => true, 'message' => 'Role created successfully', 'id' => $roleId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create role']);
        }
        break;

    case 'get_role':
        $id = $_POST['id'] ?? 0;
        $role = getRoleById($id);

        if ($role) {
            echo json_encode(['success' => true, 'role' => $role]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Role not found']);
        }
        break;

    case 'update_role':
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        if (empty($id) || empty($name)) {
            echo json_encode(['success' => false, 'message' => 'ID and name are required']);
            break;
        }

        $existingRole = getRoleById($id);
        $result = updateRole($id, $name, $description);

        if ($result) {
            $changedFields = [];
            if ($existingRole) {
                if ($name !== $existingRole['name'])
                    $changedFields[] = 'name from "' . $existingRole['name'] . '" to "' . $name . '"';
                if ($description !== $existingRole['description'])
                    $changedFields[] = 'description';
            }

            $details = 'Updated role: ' . $name;
            if (!empty($changedFields)) {
                $details .= ' (Changed: ' . implode(', ', $changedFields) . ')';
            }

            addAuditLog($_SESSION['user_id'], 'update', 'roles', $id, $details);
            echo json_encode(['success' => true, 'message' => 'Role updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update role']);
        }
        break;

    case 'delete_role':
        $id = $_POST['id'] ?? 0;

        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Role ID is required']);
            break;
        }

        $roleToDelete = getRoleById($id);
        $result = deleteRole($id);

        if ($result) {
            $roleName = $roleToDelete ? $roleToDelete['name'] : 'Unknown';
            addAuditLog($_SESSION['user_id'], 'delete', 'roles', $id, 'Deleted role: ' . $roleName);
            echo json_encode(['success' => true, 'message' => 'Role deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete role']);
        }
        break;

    case 'get_role_permissions':
        $id = $_POST['id'] ?? 0;
        $allPages = getAllPermissions();
        $rolePermissions = getRolePermissions($id);

        echo json_encode([
            'success' => true,
            'all_permissions' => $allPages,
            'role_permissions' => $rolePermissions
        ]);
        break;

    case 'update_role_permissions':
        $id = $_POST['id'] ?? 0;
        $permissions = $_POST['permissions'] ?? [];

        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Role ID is required']);
            break;
        }

        $role = getRoleById($id);
        $oldPermissions = getRolePermissions($id);
        $result = updateRolePermissions($id, $permissions);

        if ($result) {
            $roleName = $role ? $role['name'] : 'Unknown';
            
            // Fetch updated slugs if editing current session role
            $activeSlugs = [];
            $isSelf = false;
            
            if (isset($_SESSION['role_id']) && $id == $_SESSION['role_id']) {
                $isSelf = true;
                if (!empty($permissions)) {
                    $conn = getDBConnection();
                    $inStr = implode(',', array_map('intval', $permissions));
                    $res = $conn->query("SELECT slug FROM permissions WHERE id IN ($inStr)");
                    while ($row = $res->fetch_assoc()) {
                        $activeSlugs[] = $row['slug'];
                    }
                    $conn->close();
                }
            }

            addAuditLog($_SESSION['user_id'], 'update_permissions', 'roles', $id, "Updated permissions for role: $roleName");
            echo json_encode(['success' => true, 'message' => 'Permissions updated successfully', 'active_slugs' => $activeSlugs, 'is_self' => $isSelf]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update permissions']);
        }
        break;

    case 'get_all_pages':
        $pages = getAllPages();
        echo json_encode(['success' => true, 'pages' => $pages]);
        break;

    case 'get_page':
        $id = $_POST['id'] ?? 0;
        $page = getPageById($id);
        if ($page) {
            echo json_encode(['success' => true, 'page' => $page]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Permission not found']);
        }
        break;

    case 'create_page':
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $page_id = $_POST['page_id'] ?? 0;

        if (empty($name) || empty($page_id)) {
            echo json_encode(['success' => false, 'message' => 'Permission name and page are required']);
            break;
        }
        $pageId = createPage($name, $description, $slug, $category, $page_id);
        if ($pageId) {
            addAuditLog($_SESSION['user_id'] ?? 0, 'create', 'permissions', $pageId, 'Created permission: ' . $name);
            echo json_encode(['success' => true, 'message' => 'Permission created successfully', 'id' => $pageId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create permission']);
        }
        break;

    case 'update_page':
        $id = $_POST['id'] ?? 0;
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $page_id = $_POST['page_id'] ?? 0;
        $status = $_POST['status'] ?? 'active';

        if (empty($id) || empty($name) || empty($page_id)) {
            echo json_encode(['success' => false, 'message' => 'ID, name, and page are required']);
            break;
        }
        $result = updatePage($id, $name, $description, $status, $slug, $category, $page_id);
        if ($result) {
            addAuditLog($_SESSION['user_id'] ?? 0, 'update', 'permissions', $id, 'Updated permission: ' . $name);
            echo json_encode(['success' => true, 'message' => 'Permission updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update permission']);
        }
        break;

    case 'delete_page':
        $id = $_POST['id'] ?? 0;
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Permission ID is required']);
            break;
        }
        $result = deletePage($id);
        if ($result) {
            addAuditLog($_SESSION['user_id'] ?? 0, 'delete', 'permissions', $id, 'Deleted permission ID: ' . $id);
            echo json_encode(['success' => true, 'message' => 'Permission deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete permission']);
        }
        break;

    case 'get_active_pages':
        $pages = getActivePages();
        echo json_encode(['success' => true, 'pages' => $pages]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
exit;
