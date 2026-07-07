<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once '../components/auth_check_api.php';
require_once __DIR__ . '/../../models/user_model.php';
require_once __DIR__ . '/../../models/role_model.php';
require_once __DIR__ . '/../../models/department_model.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'get_user':
        $id = $_POST['id'] ?? 0;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Invalid or missing user ID']);
            break;
        }
        $user = getUserById($id);
        if ($user) {
            unset($user['password_hash']);
            echo json_encode(['success' => true, 'user' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found in database']);
        }
        break;
        
    case 'create_user':
        $email = $_POST['email'] ?? '';
        $username = $_POST['username'] ?? '';
        
        if (checkEmailExists($email)) {
            echo json_encode(['success' => false, 'message' => 'Email address already exists.']);
            break;
        }
        
        if (checkUsernameExists($username)) {
            echo json_encode(['success' => false, 'message' => 'Username already exists.']);
            break;
        }

        $id = createUser($_POST);
        if (is_array($id) && isset($id['error'])) {
            echo json_encode(['success' => false, 'message' => 'Failed to create user. Error: ' . $id['error']]);
        } elseif ($id) {
            addAuditLog($_SESSION['user_id'], 'create', 'users', $id, 'Created user: ' . $username);
            echo json_encode(['success' => true, 'message' => 'User created successfully', 'id' => $id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create user. Check server logs for details.']);
        }
        break;
        
    case 'update_user':
        $id = $_POST['id'] ?? 0;
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'User ID is required']);
            break;
        }
        
        $email = $_POST['email'] ?? '';
        $username = $_POST['username'] ?? '';
        
        if (checkEmailExists($email, $id)) {
            echo json_encode(['success' => false, 'message' => 'Email address already exists.']);
            break;
        }
        
        if (checkUsernameExists($username, $id)) {
            echo json_encode(['success' => false, 'message' => 'Username already exists.']);
            break;
        }

        $existingUser = getUserById($id);
        
        $result = updateUser($id, $_POST);
        if ($result) {
            $changedFields = [];
            if ($existingUser) {
                if (isset($_POST['first_name']) && $_POST['first_name'] !== $existingUser['first_name']) $changedFields[] = 'first name to "' . $_POST['first_name'] . '"';
                if (isset($_POST['middle_name']) && $_POST['middle_name'] !== ($existingUser['middle_name'] ?? '')) $changedFields[] = 'middle name to "' . $_POST['middle_name'] . '"';
                if (isset($_POST['last_name']) && $_POST['last_name'] !== $existingUser['last_name']) $changedFields[] = 'last name to "' . $_POST['last_name'] . '"';
                if (isset($_POST['email']) && $_POST['email'] !== $existingUser['email']) $changedFields[] = 'email to "' . $_POST['email'] . '"';
                if (isset($_POST['username']) && $_POST['username'] !== $existingUser['username']) $changedFields[] = 'username to "' . $_POST['username'] . '"';
                if (isset($_POST['status']) && $_POST['status'] !== $existingUser['status']) $changedFields[] = 'status from "' . $existingUser['status'] . '" to "' . $_POST['status'] . '"';
                
                if (isset($_POST['role_id']) && $_POST['role_id'] != $existingUser['role_id']) {
                    $oldRole = $existingUser['role_name'] ?? ('ID: ' . $existingUser['role_id']);
                    $newRoleData = getRoleById($_POST['role_id']);
                    $newRole = $newRoleData ? $newRoleData['name'] : ('ID: ' . $_POST['role_id']);
                    $changedFields[] = 'role from "' . $oldRole . '" to "' . $newRole . '"';
                }
                
                if (isset($_POST['department_id']) && $_POST['department_id'] != $existingUser['department_id']) {
                    $oldDept = $existingUser['department_name'] ?? 'none';
                    $newDeptData = getDepartmentById($_POST['department_id']);
                    $newDept = $newDeptData ? $newDeptData['name'] : 'none';
                    $changedFields[] = 'department from "' . $oldDept . '" to "' . $newDept . '"';
                }
                
                if (isset($_POST['phone']) && $_POST['phone'] !== ($existingUser['phone'] ?? '')) $changedFields[] = 'phone to "' . $_POST['phone'] . '"';
                if (!empty($_POST['password'])) $changedFields[] = 'password';
            }
            
            $details = 'Updated user: ' . $username;
            if (!empty($changedFields)) {
                $details .= ' (Changed: ' . implode(', ', $changedFields) . ')';
            } else if ($existingUser) {
                $details .= ' (No changes)';
            }
            
            addAuditLog($_SESSION['user_id'], 'update', 'users', $id, $details);
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update user. Check server logs for details.']);
        }
        break;

    case 'delete_user':
        $id = $_POST['id'] ?? 0;
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'User ID is required']);
            break;
        }
        $userToDelete = getUserById($id);
        $result = deleteUser($id);
        if ($result) {
            $deletedName = $userToDelete ? trim(($userToDelete['first_name'] ?? '') . ' ' . ($userToDelete['last_name'] ?? '')) : 'Unknown';
            $deletedUsername = $userToDelete ? ($userToDelete['username'] ?? 'Unknown') : 'Unknown';
            addAuditLog($_SESSION['user_id'], 'delete', 'users', $id, "Deleted user: $deletedName (@$deletedUsername)");
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete user']);
        }
        break;

    case 'change_password':
        $id = $_POST['id'] ?? 0;
        $password = $_POST['password'] ?? '';
        if (empty($id) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            break;
        }
        $userToUpdate = getUserById($id);
        $result = updatePassword($id, $password);
        if ($result !== false) {
            $updatedName = $userToUpdate ? trim(($userToUpdate['first_name'] ?? '') . ' ' . ($userToUpdate['last_name'] ?? '')) : 'Unknown';
            $updatedUsername = $userToUpdate ? ($userToUpdate['username'] ?? 'Unknown') : 'Unknown';
            addAuditLog($_SESSION['user_id'], 'update_password', 'users', $id, "Changed password for user: $updatedName (@$updatedUsername)");
            echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update password']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
exit;
