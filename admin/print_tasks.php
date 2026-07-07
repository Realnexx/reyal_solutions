<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';

// Permission check
if (!hasPermission('tasks.print')) {
    die("Unauthorized access. You do not have permission to print this report.");
}

$conn = getDBConnection();

// Read filter params from GET
$filterSearch   = isset($_GET['search'])   ? $conn->real_escape_string(trim($_GET['search']))   : '';
$filterPerson   = isset($_GET['person'])   ? $conn->real_escape_string(trim($_GET['person']))   : '';
$filterStatus   = isset($_GET['status'])   && is_array($_GET['status'])   ? array_map([$conn, 'real_escape_string'], $_GET['status'])   : [];
$filterPriority = isset($_GET['priority']) && is_array($_GET['priority']) ? array_map([$conn, 'real_escape_string'], $_GET['priority']) : [];
$filterProject  = isset($_GET['project'])  && is_array($_GET['project'])  ? array_map([$conn, 'real_escape_string'], $_GET['project'])  : [];

// Build WHERE clauses dynamically
$where = "WHERE is_deleted = 0";

if ($filterSearch !== '') {
    $where .= " AND (title LIKE '%{$filterSearch}%' OR assignee_name LIKE '%{$filterSearch}%')";
}
if ($filterPerson !== '') {
    $where .= " AND assignee_name = '{$filterPerson}'";
}
if (!empty($filterStatus)) {
    $inStatus = "'" . implode("','", $filterStatus) . "'";
    $where .= " AND status IN ({$inStatus})";
}
if (!empty($filterPriority)) {
    $inPriority = "'" . implode("','", $filterPriority) . "'";
    $where .= " AND priority IN ({$inPriority})";
}
if (!empty($filterProject)) {
    $inProject = "'" . implode("','", $filterProject) . "'";
    $where .= " AND project_name IN ({$inProject})";
}

$res = $conn->query("
    SELECT tasks.*,
           (SELECT COUNT(*) FROM task_updates WHERE task_id = tasks.id) as updates_count
    FROM tasks
    {$where}
    ORDER BY created_at DESC
");

$tasks = [];
while ($row = $res->fetch_assoc()) {
    $tasks[] = $row;
}

$total = count($tasks);

// Build human-readable active filter summary
$activeFilterLabels = [];
if ($filterSearch)              $activeFilterLabels[] = "Search: \"{$filterSearch}\"";
if ($filterPerson)              $activeFilterLabels[] = "Person: {$filterPerson}";
if (!empty($filterStatus))      $activeFilterLabels[] = "Status: " . implode(', ', $filterStatus);
if (!empty($filterPriority))    $activeFilterLabels[] = "Priority: " . implode(', ', $filterPriority);
if (!empty($filterProject))     $activeFilterLabels[] = "Project: " . implode(', ', $filterProject);
$filterSummary = empty($activeFilterLabels) ? 'All Tasks' : implode(' | ', $activeFilterLabels);

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$reportID  = "RS-TSK-" . date('YmdHis');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Report | Reyal Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e293b;
            --accent: #c5a059;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --info: #0284c7;
            --slate: #64748b;
            --border: #e2e8f0;
        }
        @page { size: A4; margin: 0.8cm 1.2cm; }
        body { font-family: 'Inter', sans-serif; color: var(--primary); margin: 0; padding: 0; font-size: 11px; }
        .report-container { max-width: 1000px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px double var(--accent); padding-bottom: 6px; margin-bottom: 10px; }
        .brand h1 { font-family: 'Playfair Display', serif; margin: 0; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: var(--primary); color: #fff; text-align: left; padding: 5px 8px; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 4px 8px; border-bottom: 1px solid var(--border); font-size: 10px; vertical-align: middle; }
        tr:nth-child(even) td { background: #f8fafc; }
        .status-pill { font-weight: 700; font-size: 8px; text-transform: uppercase; padding: 1px 5px; border-radius: 20px; display: inline-block; white-space: nowrap; }
        .status-done     { background: #dcfce7; color: var(--success); }
        .status-working  { background: #dbeafe; color: var(--info); }
        .status-stuck    { background: #fee2e2; color: var(--danger); }
        .status-default  { background: #f1f5f9; color: var(--slate); }
        .priority-high   { color: var(--danger); font-weight: 700; }
        .priority-medium { color: var(--warning); font-weight: 700; }
        .priority-low    { color: var(--success); font-weight: 700; }
        .footer { margin-top: 20px; display: flex; justify-content: space-between; font-size: 9px; color: var(--slate); border-top: 1px solid var(--border); padding-top: 6px; }
        .btn-print { position: fixed; bottom: 30px; right: 30px; padding: 12px 20px; background: var(--primary); color: #fff; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">🖨️ Print Report</button>
    <div class="report-container">
        <div class="header">
            <div class="brand">
                <h1>Reyal Solutions</h1>
                <p style="color: var(--accent); font-weight: 700; font-size: 12px; letter-spacing: 2px; margin: 5px 0 0;">TASK REPORT</p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 11px; margin: 0;">Report ID: <strong><?php echo $reportID; ?></strong></p>
                <p style="font-size: 11px; margin: 0;">Generated: <?php echo date('M d, Y h:i A'); ?></p>
            </div>
        </div>

        <p style="font-size: 10px; color: var(--slate); margin: 0 0 12px;">Total Tasks: <strong><?php echo $total; ?></strong></p>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Task Title</th>
                    <th>Project</th>
                    <th>Assignee</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th style="text-align: right;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $index => $task): ?>
                <?php
                    $statusClass = 'status-default';
                    $s = strtolower($task['status']);
                    if ($s === 'done')             $statusClass = 'status-done';
                    elseif ($s === 'working on it') $statusClass = 'status-working';
                    elseif ($s === 'stuck')         $statusClass = 'status-stuck';

                    $priorityClass = 'priority-medium';
                    $p = strtolower($task['priority'] ?? '');
                    if ($p === 'high')   $priorityClass = 'priority-high';
                    elseif ($p === 'low') $priorityClass = 'priority-low';
                ?>
                <tr>
                    <td style="color: var(--accent); font-weight: 700; white-space: nowrap;"><?php echo str_pad($index + 1, 3, '0', STR_PAD_LEFT); ?></td>
                    <td style="font-weight: 600;"><?php echo htmlspecialchars(htmlspecialchars_decode($task['title'], ENT_QUOTES)); ?></td>
                    <td><?php echo htmlspecialchars(htmlspecialchars_decode($task['project_name'] ?: '—', ENT_QUOTES)); ?></td>
                    <td><?php echo htmlspecialchars(htmlspecialchars_decode($task['assignee_name'] ?: '—', ENT_QUOTES)); ?></td>
                    <td class="<?php echo $priorityClass; ?>" style="white-space: nowrap;"><?php echo ucfirst($task['priority'] ?? '—'); ?></td>
                    <td style="white-space: nowrap;"><?php echo $task['due_date'] ? date('M d, Y', strtotime($task['due_date'])) : '—'; ?></td>
                    <td style="text-align: right; white-space: nowrap;"><span class="status-pill <?php echo $statusClass; ?>"><?php echo htmlspecialchars(htmlspecialchars_decode($task['status'], ENT_QUOTES)); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
            <div style="border-top: 1px solid var(--primary); padding-top: 6px; text-align: center;">
                <p style="font-size: 10px; font-weight: 700; margin: 0;"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Authorized Personnel'); ?></p>
                <p style="font-size: 9px; color: var(--slate); margin: 0;">Prepared By</p>
            </div>
            <div></div>
            <div style="border-top: 1px solid var(--primary); padding-top: 6px; text-align: center;">
                <p style="font-size: 10px; font-weight: 700; margin: 0;">__________________________</p>
                <p style="font-size: 9px; color: var(--slate); margin: 0;">Approved By</p>
            </div>
        </div>

        <div class="footer">
            <div>REYAL SOLUTIONS | INTERNAL DOCUMENT</div>
            <div>Generated via IP: <?php echo $ipAddress; ?></div>
        </div>
    </div>
</body>
</html>
