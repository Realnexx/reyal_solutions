<?php
require_once __DIR__ . '/../core/config/database.php';

/**
 * Get all system settings
 */
function getAllSystemSettings() {
    $conn = getDBConnection();
    $sql = "SELECT `key`, `value` FROM system_settings";
    $result = $conn->query($sql);
    
    $settings = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['key']] = $row['value'];
        }
    }
    
    $conn->close();
    return $settings;
}

/**
 * Get a single system setting by key
 */
function getSystemSetting($key, $default = null) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT `value` FROM system_settings WHERE `key` = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $value = $default;
    if ($result && $result->num_rows > 0) {
        $value = $result->fetch_assoc()['value'];
    }
    
    $stmt->close();
    $conn->close();
    return $value;
}

/**
 * Update or create a system setting
 */
function updateSystemSetting($key, $value, $updatedBy = 0) {
    $conn = getDBConnection();
    
    // BIGINT UNSIGNED must be bound as 's' (string) in MySQLi — 'i' is 32-bit signed only
    // Validate user exists in DB to avoid FK constraint violation
    if (is_numeric($updatedBy) && $updatedBy > 0) {
        $chk = $conn->prepare("SELECT id FROM users WHERE id = ? LIMIT 1");
        $chkId = (string)(int)$updatedBy;
        $chk->bind_param("s", $chkId);
        $chk->execute();
        $chkRes = $chk->get_result();
        $updatedBy = ($chkRes && $chkRes->num_rows > 0) ? $chkId : null;
        $chk->close();
    } else {
        $updatedBy = null;
    }
    
    // Check if setting exists
    $stmt = $conn->prepare("SELECT id FROM system_settings WHERE `key` = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        // Update existing
        $id = (string)$result->fetch_assoc()['id'];
        $stmt->close();
        
        $stmt = $conn->prepare("UPDATE system_settings SET `value` = ?, updated_by = ? WHERE id = ?");
        $stmt->bind_param("sss", $value, $updatedBy, $id);
        $res = $stmt->execute();
        if (!$res) {
            error_log("updateSystemSetting UPDATE error: " . $stmt->error);
        }
    } else {
        // Create new
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO system_settings (`key`, `value`, updated_by) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $key, $value, $updatedBy);
        $res = $stmt->execute();
        if (!$res) {
            error_log("updateSystemSetting INSERT error: " . $stmt->error);
        }
    }
    
    if ($stmt) {
        $stmt->close();
    }
    $conn->close();
    return $res;
}
?>
