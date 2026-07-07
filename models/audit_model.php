<?php
require_once __DIR__ . '/../core/config/database.php';
require_once __DIR__ . '/../core/helpers/functions.php';

/**
 * Get dynamic filter options for audit logs
 */
function getAuditFilterOptions() {
    $conn = getDBConnection();
    
    $options = [
        'actions' => [],
        'entities' => [],
        'users' => []
    ];
    
    // Get unique actions
    $r1 = $conn->query("SELECT DISTINCT action FROM audit_logs WHERE action IS NOT NULL AND action != '' ORDER BY action ASC");
    if ($r1) {
        while ($row = $r1->fetch_assoc()) {
            $options['actions'][] = $row['action'];
        }
    }
    
    // Get unique entities
    $r2 = $conn->query("SELECT DISTINCT entity_type FROM audit_logs WHERE entity_type IS NOT NULL AND entity_type != '' ORDER BY entity_type ASC");
    if ($r2) {
        while ($row = $r2->fetch_assoc()) {
            $options['entities'][] = $row['entity_type'];
        }
    }
    
    // Get users who have generated logs
    $r3 = $conn->query("
        SELECT DISTINCT u.id, u.first_name, u.last_name, u.username
        FROM audit_logs a
        JOIN users u ON a.actor_user_id = u.id
        ORDER BY u.first_name ASC, u.last_name ASC
    ");
    if ($r3) {
        while ($row = $r3->fetch_assoc()) {
            $options['users'][] = $row;
        }
    }
    
    $conn->close();
    return $options;
}

/**
 * Delete specific audit logs
 * 
 * @param array $ids Array of audit log IDs to delete
 * @return int Number of affected rows
 */
function deleteAuditLogs($ids) {
    if (empty($ids) || !is_array($ids)) return 0;
    
    $conn = getDBConnection();
    
    // Sanitize integers
    $cleanIds = array_map(function($id) {
        return (int) $id;
    }, $ids);
    
    $idList = implode(',', $cleanIds);
    $query = "DELETE FROM audit_logs WHERE id IN ($idList)";
    
    $conn->query($query);
    $affected = $conn->affected_rows;
    
    $conn->close();
    return $affected;
}
