<?php
require_once __DIR__ . '/../core/config/database.php';

function getAllHolidays() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM holidays ORDER BY holiday_date ASC";
    $result = $conn->query($sql);
    $holidays = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $holidays[] = $row;
        }
    }
    $conn->close();
    return $holidays;
}

function getHolidaysBetween($start_date, $end_date) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM holidays WHERE holiday_date >= ? AND holiday_date <= ? ORDER BY holiday_date ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $holidays = [];
    while ($row = $result->fetch_assoc()) {
        $holidays[$row['holiday_date']] = $row;
    }
    $stmt->close();
    $conn->close();
    return $holidays;
}

function addHoliday($date, $name) {
    $conn = getDBConnection();
    $sql = "INSERT INTO holidays (holiday_date, name) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return false;
    $stmt->bind_param("ss", $date, $name);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}

function deleteHoliday($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM holidays WHERE id = ?");
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $res;
}
?>
