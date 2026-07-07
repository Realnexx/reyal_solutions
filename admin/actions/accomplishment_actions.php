<?php
// Accomplishment-specific actions for AJAX

require_once '../components/auth_check_api.php';
require_once '../../models/accomplishment_model.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'create_accomplishment') {
    if (!hasPermission('accomplishments.create')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $title = sanitizeInput($_POST['title'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $solution = sanitizeInput($_POST['solution'] ?? '', 'string');
    $project_id = sanitizeInput($_POST['project_id'] ?? 0, 'int');
    $report_date = sanitizeInput($_POST['report_date'] ?? date('Y-m-d'), 'string');
    $status = sanitizeInput($_POST['status'] ?? 'active', 'string');
    
    if (empty($title)) {
        echo json_encode(['success' => false, 'message' => 'Report title is required']);
        exit;
    }
    
    $result = addAccomplishment($title, $description, $solution, $report_date, $project_id, $status);
    
    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'create', 'accomplishments', $result, "Created new accomplishment report: $title");
        echo json_encode(['success' => true, 'message' => 'Report created successfully', 'id' => $result]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create report']);
    }
} elseif ($action === 'get_accomplishment') {
    if (!hasPermission('accomplishments.view')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $accomplishment = getAccomplishmentById($id);
    
    if ($accomplishment) {
        echo json_encode(['success' => true, 'accomplishment' => $accomplishment]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Report not found']);
    }
} elseif ($action === 'update_accomplishment') {
    if (!hasPermission('accomplishments.edit')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $title = sanitizeInput($_POST['title'] ?? '', 'string');
    $description = sanitizeInput($_POST['description'] ?? '', 'string');
    $solution = sanitizeInput($_POST['solution'] ?? '', 'string');
    $project_id = sanitizeInput($_POST['project_id'] ?? 0, 'int');
    $report_date = sanitizeInput($_POST['report_date'] ?? '', 'string');
    $status = sanitizeInput($_POST['status'] ?? 'active', 'string');
    
    if (empty($id) || empty($title)) {
        echo json_encode(['success' => false, 'message' => 'ID and title are required']);
        exit;
    }
    
    $result = updateAccomplishment($id, $title, $description, $solution, $report_date, $project_id, $status);
    
    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'update', 'accomplishments', $id, "Updated accomplishment report: $title");
        echo json_encode(['success' => true, 'message' => 'Report updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update report']);
    }
}
 elseif ($action === 'restore_accomplishment') {
    if (!hasPermission('accomplishments.restore')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $result = restoreAccomplishment($id);
    
    if ($result) {
        $accomplishment = getAccomplishmentById($id, true);
        $title = $accomplishment['title'] ?? 'ID: '.$id;
        addAuditLog($_SESSION['user_id'] ?? 0, 'restore', 'accomplishments', $id, "Restored accomplishment report: $title");
        echo json_encode(['success' => true, 'message' => 'Report restored successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to restore report']);
    }
} elseif ($action === 'hard_delete_accomplishment') {
    if (!hasPermission('accomplishments.force_delete')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $result = hardDeleteAccomplishment($id);
    
    if ($result) {
        addAuditLog($_SESSION['user_id'] ?? 0, 'hard_delete', 'accomplishments', $id, "Permanently deleted accomplishment report ID: $id");
        echo json_encode(['success' => true, 'message' => 'Report permanently deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to permanently delete report']);
    }
} elseif ($action === 'delete_accomplishment') {
    if (!hasPermission('accomplishments.delete')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $id = sanitizeInput($_POST['id'] ?? 0, 'int');
    $result = deleteAccomplishment($id);
    
    if ($result) {
        $accomplishment = getAccomplishmentById($id, true);
        $title = $accomplishment['title'] ?? 'ID: '.$id;
        addAuditLog($_SESSION['user_id'] ?? 0, 'delete', 'accomplishments', $id, "Soft deleted accomplishment report: $title");
        echo json_encode(['success' => true, 'message' => 'Report deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete report']);
    }
} elseif ($action === 'preview_report') {
    // Generate the custom HTML format for the modal
    $startDate = sanitizeInput($_POST['start_date'] ?? '', 'string');
    $endDate = sanitizeInput($_POST['end_date'] ?? '', 'string');
    $projectId = sanitizeInput($_POST['project_id'] ?? '', 'string');

    if (empty($startDate) || empty($endDate)) {
        echo json_encode(['success' => false, 'message' => 'Start date and End date are required.']);
        exit;
    }

    $conn = getDBConnection();
    
    // Fetch data matching the filter
    $sql = "SELECT * FROM accomplishments WHERE is_deleted = 0 AND report_date >= ? AND report_date <= ?";
    $params = [$startDate . " 00:00:00", $endDate . " 23:59:59"];
    $types = "ss";

    if (!empty($projectId)) {
        $sql .= " AND project_id = ?";
        $params[] = (int)$projectId;
        $types .= "i";
    }
    
    $sql .= " ORDER BY report_date ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch holidays
    require_once '../../models/holiday_model.php';
    $holidays = getHolidaysBetween($startDate, $endDate);

    // Group accomplishments by date (Y-m-d)
    $groupedData = [];
    while ($row = $result->fetch_assoc()) {
        $dateKey = date('Y-m-d', strtotime($row['report_date']));
        if (!isset($groupedData[$dateKey])) {
            $groupedData[$dateKey] = [];
        }
        $groupedData[$dateKey][] = $row;
    }
    $stmt->close();
    $conn->close();

    // Format dates for the header
    $formattedStart = date('F j, Y', strtotime($startDate));
    $formattedEnd = date('F j, Y', strtotime($endDate));
    $dateDisplay = ($formattedStart === $formattedEnd) ? $formattedStart : $formattedStart . ' - ' . $formattedEnd;

    // Build the Header (Ultra Compact Academic Design) - ONE TIME AT THE TOP
    $html = '<div class="text-center" style="margin-bottom: 20px; line-height: 1;">';
    $html .= '<h3 style="font-family: \'Times New Roman\', Times, serif; font-weight: 900; font-size: 18px; color: #0d47a1; margin: 0 0 2px 0; text-transform: uppercase;">Bohol Northern Star College</h3>';
    $html .= '<h5 style="font-family: Arial, sans-serif; font-weight: 600; font-size: 13px; color: #333; margin: 0 0 2px 0;">Bohol Northeastern Education Foundation</h5>';
    $html .= '<p style="font-family: Arial, sans-serif; font-size: 11px; color: #666; margin: 0 0 5px 0; font-style: italic;">Isaac Graces St, Poblacion, Ubay, Bohol</p>';
    
    // Academic solid line separator
    $html .= '<div style="border-bottom: 2px solid #0d47a1; width: 60%; margin: 0 auto 5px auto;"></div>';
    
    $html .= '<h4 style="font-family: Arial, sans-serif; font-size: 14px; font-weight: bold; color: #111; margin: 0 0 2px 0; text-transform: uppercase; letter-spacing: 1px;">Accomplishment Report</h4>';
    $html .= '<p style="font-family: Arial, sans-serif; font-size: 12px; color: #444; font-weight: 600; margin: 0;">Period Covered: ' . $dateDisplay . '</p>';
    $html .= '</div>';

    try {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        // Add 1 day to end date to make it inclusive in DatePeriod
        $end = $end->modify('+1 day');
        $interval = DateInterval::createFromDateString('1 day');
        $period = new DatePeriod($start, $interval, $end);

        $currentMonth = '';
        $tableOpen = false;

        foreach ($period as $dt) {
            $monthKey = strtoupper($dt->format('F Y'));
            $dateStr = $dt->format('Y-m-d');
            $dayNum = $dt->format('j'); // Day of the month without leading zeros
            $dayOfWeek = $dt->format('N'); // 1 (Mon) to 7 (Sun)

            // Check if month changed
            if ($monthKey !== $currentMonth) {
                if ($tableOpen) {
                    $html .= '</tbody></table><div style="page-break-after: always; margin-bottom: 30px;"></div>';
                }
                
                // Add Monthly Header
                $html .= '<div style="background-color: #f8f9fa; padding: 5px 10px; border: 1px solid #000; border-bottom: none; font-weight: bold; font-family: Arial; font-size: 14px; text-align: center;">';
                $html .= $monthKey;
                $html .= '</div>';
                
                // Start New Table
                $html .= '<table class="dtr-table" style="margin-bottom: 25px;">';
                $html .= '<thead><tr><th style="width: 5%;">Date</th><th style="width: 45%;">Description(s)</th><th style="width: 35%;">Solution</th><th style="width: 15%;">Status</th></tr></thead>';
                $html .= '<tbody>';
                
                $currentMonth = $monthKey;
                $tableOpen = true;
            }

            $html .= '<tr>';
            $html .= '<td class="text-center">' . $dayNum . '</td>';

            if (isset($holidays[$dateStr])) {
                // It's a holiday
                $hName = strtoupper(htmlspecialchars($holidays[$dateStr]['name']));
                $html .= '<td colspan="3" class="bg-holiday text-center">' . $hName . '</td>';
            } elseif ($dayOfWeek == 6 || $dayOfWeek == 7) {
                // It's a weekend
                $html .= '<td colspan="3" class="bg-weekend text-center">WEEKEND</td>';
            } else {
                // It's a weekday
                if (isset($groupedData[$dateStr]) && count($groupedData[$dateStr]) > 0) {
                    $reports = $groupedData[$dateStr];
                    
                    // Descriptions column
                    $html .= '<td><ul class="dtr-list">';
                    $letterCode = 'a';
                    foreach ($reports as $report) {
                        $html .= '<li>' . $letterCode . '. ' . htmlspecialchars($report['description']) . '</li>';
                        $letterCode++;
                    }
                    $html .= '</ul></td>';

                    // Solutions column - use only the first solution if multiple exist
                    $html .= '<td>';
                    if (!empty($reports)) {
                        $html .= htmlspecialchars($reports[0]['solution']);
                    }
                    $html .= '</td>';

                    // Status column
                    $html .= '<td><ul class="dtr-list">';
                    $letterCode = 'a';
                    foreach ($reports as $report) {
                        $html .= '<li>' . $letterCode . '. ' . htmlspecialchars($report['status']) . '</li>';
                        $letterCode++;
                    }
                    $html .= '</ul></td>';

                } else {
                    // Blank day
                    $html .= '<td></td><td></td><td></td>';
                }
            }
            $html .= '</tr>';
        }
        
        if ($tableOpen) {
            $html .= '</tbody></table>';
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Date processing error.']);
        exit;
    }

    echo json_encode(['success' => true, 'html' => $html]);

} elseif ($action === 'preview_summary') {
    $startDate = sanitizeInput($_POST['start_date'] ?? '', 'string');
    $endDate = sanitizeInput($_POST['end_date'] ?? '', 'string');
    $projectId = sanitizeInput($_POST['project_id'] ?? '', 'string');

    if (empty($startDate) || empty($endDate)) {
        echo json_encode(['success' => false, 'message' => 'Start date and End date are required.']);
        exit;
    }

    $conn = getDBConnection();
    
    // Fetch accomplishments
    $sql = "SELECT a.*, p.name as project_name 
            FROM accomplishments a 
            LEFT JOIN projects p ON a.project_id = p.id
            WHERE a.is_deleted = 0 AND a.report_date >= ? AND a.report_date <= ?";
    $params = [$startDate . " 00:00:00", $endDate . " 23:59:59"];
    $types = "ss";

    if (!empty($projectId)) {
        $sql .= " AND a.project_id = ?";
        $params[] = (int)$projectId;
        $types .= "i";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $accomplishments = [];
    while ($row = $result->fetch_assoc()) {
        $accomplishments[] = $row;
    }
    $stmt->close();

    // Fetch holidays for working days calculation
    require_once '../../models/holiday_model.php';
    $holidays = getHolidaysBetween($startDate, $endDate);

    // Calculate Stats
    $totalTasks = count($accomplishments);
    $statusStats = [];
    $projectStats = [];
    
    foreach ($accomplishments as $acc) {
        $status = $acc['status'] ?: 'Unknown';
        $statusStats[$status] = ($statusStats[$status] ?? 0) + 1;
        
        $pName = $acc['project_name'] ?: 'General / Uncategorized';
        $projectStats[$pName] = ($projectStats[$pName] ?? 0) + 1;
    }

    // Working Days Calculation
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $end->modify('+1 day');
    $interval = DateInterval::createFromDateString('1 day');
    $period = new DatePeriod($start, $interval, $end);
    
    $workingDays = 0;
    $weekendDays = 0;
    $holidayDays = 0;
    $totalDays = 0;

    foreach ($period as $dt) {
        $totalDays++;
        $dateStr = $dt->format('Y-m-d');
        $dayOfWeek = $dt->format('N');
        
        if (isset($holidays[$dateStr])) {
            $holidayDays++;
        } elseif ($dayOfWeek >= 6) {
            $weekendDays++;
        } else {
            $workingDays++;
        }
    }

    // Group accomplishments by project_id
    $groupedAccomplishments = [];
    foreach ($accomplishments as $acc) {
        $pId = (int)($acc['project_id'] ?? 0);
        if (!isset($groupedAccomplishments[$pId])) {
            $groupedAccomplishments[$pId] = [];
        }
        $groupedAccomplishments[$pId][] = $acc;
    }

    // Generate HTML Summary
    $html = '<div class="row g-4">';
    
    // Sort projects: Specific projects first, then General (0)
    ksort($groupedAccomplishments);
    if (isset($groupedAccomplishments[0]) && count($groupedAccomplishments) > 1) {
        $general = $groupedAccomplishments[0];
        unset($groupedAccomplishments[0]);
        $groupedAccomplishments[0] = $general;
    }

    require_once '../../models/project_model.php';

    foreach ($groupedAccomplishments as $pId => $accs) {
        $startTime = min(array_column($accs, 'report_date'));
        $endTime = max(array_column($accs, 'report_date'));
        
        $uniqueModules = [];
        foreach ($accs as $acc) {
            $module = trim($acc['title'] ?: $acc['description']);
            if (!empty($module) && !in_array($module, $uniqueModules)) {
                $uniqueModules[] = $module;
            }
        }
        $modulesList = implode(', ', $uniqueModules);
        
        $projectName = 'GENERAL SYSTEM MODULES';
        $projectStatus = 'Completed'; 
        $projectStartDate = $startTime;
        $projectEndDate = $endTime;

        if ($pId > 0) {
            $projectData = getProjectById($pId);
            if ($projectData) {
                $projectName = strtoupper($projectData['name']);
                $projectStatus = $projectData['status'] ?: 'Completed';
                $projectStartDate = $projectData['start_date'] ?: $startTime;
                $projectEndDate = $projectData['end_date'] ?: $endTime;
            }
        }

        // Project Summary Section (Compact & Professional)
        $html .= '
        <div class="col-12">
            <div class="project-summary-box p-3 border-start border-4 border-primary bg-light-subtle rounded-1 mb-3">
                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-0 letter-spacing-1">PROJECT SUMMARY</h6>
                        <small class="text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Individual Project Analysis</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.6rem;">' . (strpos($projectName, 'GENERAL') !== false ? 'SYSTEM' : 'PROJECT') . '</span>
                </div>
                
                <div class="summary-details mt-2">
                    <div class="row g-1">
                        <div class="col-12 py-1 d-flex flex-row align-items-start">
                            <span class="fw-bold text-dark x-small me-2" style="min-width: 150px; font-size: 0.75rem;">NAME:</span>
                            <span class="text-dark text-uppercase" style="font-size: 0.95rem;">' . htmlspecialchars($projectName) . (strpos(strtoupper($projectName), 'MODULES') === false ? ' MODULES' : '') . '</span>
                        </div>
                        <div class="col-12 py-1 d-flex flex-row align-items-start">
                            <span class="fw-bold text-dark x-small me-2" style="min-width: 150px; font-size: 0.75rem;">DESCRIPTION:</span>
                            <span class="text-dark-emphasis" style="font-size: 0.85rem;">' . ($modulesList ?: 'No entries found in this range') . '</span>
                        </div>
                        <div class="col-12 py-1 d-flex flex-row align-items-start">
                            <span class="fw-bold text-dark x-small me-2" style="min-width: 150px; font-size: 0.75rem;">DATE STARTED:</span>
                            <span class="text-dark" style="font-size: 0.85rem;">' . date('F j, Y', strtotime($projectStartDate)) . '</span>
                        </div>
                        <div class="col-12 py-1 d-flex flex-row align-items-start">
                            <span class="fw-bold text-dark x-small me-2" style="min-width: 150px; font-size: 0.75rem;">DATE COMPLETED:</span>
                            <span class="text-dark" style="font-size: 0.85rem;">' . date('F j, Y', strtotime($projectEndDate)) . '</span>
                        </div>
                        <div class="col-12 py-1 d-flex flex-row align-items-start border-top-0">
                            <span class="fw-bold text-dark x-small me-2" style="min-width: 150px; font-size: 0.75rem;">STATUS:</span>
                            <span class="' . (strtolower($projectStatus) == 'completed' ? 'text-success' : 'text-info') . ' text-capitalize" style="font-size: 0.85rem;">' . htmlspecialchars(ucfirst(strtolower($projectStatus))) . '</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }

    // High-level stats cards (Horizontal scrolling list or small cards)
    $html .= '
    <div class="col-md-4">
        <div class="card bg-primary-subtle border-0 h-100 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="h3 fw-bold text-primary mb-1">' . $totalTasks . '</div>
                <div class="text-uppercase fw-semibold text-primary-emphasis x-small" style="font-size: 0.7rem;">Total Tasks</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success-subtle border-0 h-100 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="h3 fw-bold text-success mb-1">' . $workingDays . '</div>
                <div class="text-uppercase fw-semibold text-success-emphasis x-small" style="font-size: 0.7rem;">Working Days</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info-subtle border-0 h-100 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="h3 fw-bold text-info mb-1">' . count($projectStats) . '</div>
                <div class="text-uppercase fw-semibold text-info-emphasis x-small" style="font-size: 0.7rem;">Projects Involved</div>
            </div>
        </div>
    </div>';

    // Status Breakdown
    $html .= '<div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3 px-3 pb-0">
                <h6 class="fw-bold mb-0">Status Distribution (Across All Selected)</h6>
            </div>
            <div class="card-body p-3">
                <div class="row">';
                foreach ($statusStats as $status => $count) {
                    $percent = round(($count / $totalTasks) * 100);
                    $colorClass = 'bg-primary';
                    if (strpos(strtolower($status), 'done') !== false || strpos(strtolower($status), '100%') !== false || strpos(strtolower($status), 'completed') !== false) $colorClass = 'bg-success';
                    if (strpos(strtolower($status), 'pending') !== false) $colorClass = 'bg-warning text-dark';
                    if (strpos(strtolower($status), 'progress') !== false) $colorClass = 'bg-info';
                    
                    $html .= '
                    <div class="col-md-6 mb-2">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem;">
                            <span>' . htmlspecialchars($status) . '</span>
                            <span class="text-muted">' . $count . ' (' . $percent . '%)</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar ' . $colorClass . '" role="progressbar" style="width: ' . $percent . '%"></div>
                        </div>
                    </div>';
                }
    $html .= '</div></div></div></div>';

    $html .= '</div>'; // End Row

    $conn->close();
    echo json_encode(['success' => true, 'html' => $html]);

} else {
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
?>
