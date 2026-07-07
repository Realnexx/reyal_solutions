<?php
require_once __DIR__ . '/../core/config/database.php';

function getAllCreators($includeDeleted = false)
{
    $conn = getDBConnection();

    $sql = "SELECT c.* 
            FROM creators c 
            WHERE 1=1";

    if (!$includeDeleted) {
        $sql .= " AND c.is_deleted = 0";
    }

    $sql .= " ORDER BY c.name ASC";

    $result = $conn->query($sql);
    $creators = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $creators[] = $row;
        }
    }

    $conn->close();
    return $creators;
}

function getCreatorById($id, $includeDeleted = false)
{
    $conn = getDBConnection();

    $sql = "SELECT c.* 
            FROM creators c 
            WHERE c.id = ?";


    if (!$includeDeleted) {
        $sql .= " AND c.is_deleted = 0";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $creator = $result->fetch_assoc();

    $conn->close();
    return $creator;
}

function createCreator($name, $username, $platform, $payout_share, $status)
{

    $conn = getDBConnection();

    $sql = "INSERT INTO creators 
          (name, username, platform_id, payout_share, status)
          VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // s = string, i = int, d = double
    $stmt->bind_param(
        "ssids",
        $name,
        $username,
        $platform,
        $payout_share,
        $status
    );

    if (!$stmt->execute()) {
        return [
            'success' => false,
            'message' => $stmt->error
        ];
    }

    return [
        'success' => true,
        'id' => $conn->insert_id,
        'message' => 'Creator added successfully'
    ];
}

function updateCreator($id, $name, $username, $platform, $payout_share, $status)
{
    $conn = getDBConnection();

    // Get platform ID from platform name
    $platformId = getPlatformIdByName($platform);
    if (!$platformId) {
        $conn->close();
        return ['success' => false, 'message' => 'Invalid platform name'];
    }

    $stmt = $conn->prepare("UPDATE creators SET name = ?, username = ?, platform_id = ?, payout_share = ?, status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("ssissi", $name, $username, $platformId, $payout_share, $status, $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true, 'message' => 'Creator updated successfully'];
    } else {
        $stmt->close();
        $conn->close();
        return ['success' => false, 'message' => 'Error updating creator: ' . $conn->error];
    }
}

function deleteCreator($id)
{
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE creators SET is_deleted = 1, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true, 'message' => 'Creator deleted successfully'];
    } else {
        $stmt->close();
        $conn->close();
        return ['success' => false, 'message' => 'Error deleting creator: ' . $conn->error];
    }
}

function getDeletedCreators()
{
    $conn = getDBConnection();
    $sql = "SELECT c.id, c.name, c.username, c.platform_id, c.payout_share, c.performance, c.status, c.created_at, c.updated_at,
                   COALESCE(ac.assigned_links, 0) as assigned_links,
                   COALESCE(te.total_earnings, 0) as total_earnings
            FROM creators c
            LEFT JOIN (
                SELECT creator_id, COUNT(*) as assigned_links
                FROM affiliate_links
                WHERE is_deleted = 0
                GROUP BY creator_id
            ) ac ON c.id = ac.creator_id
            LEFT JOIN (
                SELECT al.creator_id, SUM(o.commission_amount) as total_earnings
                FROM orders o
                JOIN affiliate_links al ON o.link_id = al.id
                WHERE o.is_deleted = 0 AND al.is_deleted = 0
                GROUP BY al.creator_id
            ) te ON c.id = te.creator_id
            WHERE c.is_deleted = 1
            ORDER BY c.name ASC";

    $result = $conn->query($sql);
    $creators = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            // Get platform name from platform_id
            $platformName = 'N/A';
            $platformId = $row['platform_id'];
            if ($platformId) {
                $platformQuery = $conn->prepare("SELECT name FROM platforms WHERE id = ? AND is_deleted = 0");
                $platformQuery->bind_param("i", $platformId);
                $platformQuery->execute();
                $platformResult = $platformQuery->get_result();
                if ($platformResult && $platformRow = $platformResult->fetch_assoc()) {
                    $platformName = $platformRow['name'];
                }
                $platformQuery->close();
            }

            // Map platform_name to platform for compatibility
            $row['platform'] = $platformName;
            $creators[] = $row;
        }
    }

    $conn->close();
    return $creators;
}

function restoreCreator($id)
{
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE creators SET is_deleted = 0, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true, 'message' => 'Creator restored successfully'];
    } else {
        $stmt->close();
        $conn->close();
        return ['success' => false, 'message' => 'Error restoring creator: ' . $conn->error];
    }
}

function hardDeleteCreator($id)
{
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM creators WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true, 'message' => 'Creator permanently deleted'];
    } else {
        $stmt->close();
        $conn->close();
        return ['success' => false, 'message' => 'Error deleting creator: ' . $conn->error];
    }
}

// Helper function to get platform ID by name
function getPlatformIdByName($platformName)
{
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id FROM platforms WHERE name = ? AND is_deleted = 0");
    $stmt->bind_param("s", $platformName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        $platformId = $row['id'];
        $stmt->close();
        $conn->close();
        return $platformId;
    }

    $stmt->close();
    $conn->close();
    return null;
}

// Helper function to get platform name by ID
function getPlatformNameById($platformId)
{
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT name FROM platforms WHERE id = ? AND is_deleted = 0");
    $stmt->bind_param("i", $platformId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        $platformName = $row['name'];
        $stmt->close();
        $conn->close();
        return $platformName;
    }

    $stmt->close();
    $conn->close();
    return null;
}

// Function to get all platforms for creator dropdown
function getAllPlatformsForCreator()
{
    $conn = getDBConnection();
    $sql = "SELECT id, name FROM platforms WHERE is_deleted = 0 ORDER BY name ASC";
    $result = $conn->query($sql);
    $platforms = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $platforms[] = $row;
        }
    }

    $conn->close();
    return $platforms;
}
