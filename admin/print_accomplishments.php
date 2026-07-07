<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/accomplishment_model.php';

// Check if user has permission
if (!hasPermission('accomplishments.print')) {
    die("Unauthorized access. You do not have permission to print this report.");
}

// Get all accomplishments
$accomplishments = getAllAccomplishments();

// Calculate stats
$totalItems   = count($accomplishments);
$activeItems  = 0;
$inactiveItems = 0;
$pendingItems = 0;
foreach ($accomplishments as $a) {
    $s = strtolower($a['status']);
    if ($s === 'active')   $activeItems++;
    if ($s === 'inactive') $inactiveItems++;
    if ($s === 'pending')  $pendingItems++;
}

// Security metadata
$ipAddress      = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$generationTime = date('Y-m-d H:i:s');
$reportID       = "RS-ACC-" . date('YmdHis');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Accomplishment Report | Reyal Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e293b;
            --accent: #c5a059;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --slate: #64748b;
            --border: #e2e8f0;
        }
        @page { size: A4; margin: 1.5cm; }
        body { font-family: 'Inter', sans-serif; color: var(--primary); margin: 0; padding: 0; }
        .report-container { max-width: 1000px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 4px double var(--accent); padding-bottom: 20px; margin-bottom: 30px; }
        .brand h1 { font-family: 'Playfair Display', serif; margin: 0; font-size: 32px; }
        .metrics { display: flex; gap: 15px; margin-bottom: 30px; }
        .metric { flex: 1; background: #f8fafc; border-left: 4px solid var(--accent); padding: 15px; border-radius: 4px; }
        .metric .label { font-size: 11px; font-weight: 700; color: var(--slate); text-transform: uppercase; }
        .metric .value { font-size: 24px; font-weight: 800; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        th { background: var(--primary); color: #fff; text-align: left; padding: 12px; font-size: 11px; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid var(--border); font-size: 12px; }
        .status-pill { font-weight: 700; font-size: 10px; text-transform: uppercase; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; font-size: 10px; color: var(--slate); border-top: 1px solid var(--border); padding-top: 10px; }
        .btn-print { position: fixed; bottom: 30px; right: 30px; padding: 15px 25px; background: var(--primary); color: #fff; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">Print Report</button>
    <div class="report-container">
        <div class="header">
            <div class="brand">
                <h1>Reyal Solutions</h1>
                <p style="color: var(--accent); font-weight: 700; font-size: 12px; letter-spacing: 2px; margin: 5px 0 0;">ACCOMPLISHMENT REPORT</p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 11px; margin: 0;">Report ID: <strong><?php echo $reportID; ?></strong></p>
                <p style="font-size: 11px; margin: 0;">Generated: <?php echo date('M d, Y h:i A'); ?></p>
            </div>
        </div>

        <div class="metrics">
            <div class="metric"><span class="label">Total Reports</span><div class="value"><?php echo $totalItems; ?></div></div>
            <div class="metric"><span class="label">Active</span><div class="value" style="color: var(--success);"><?php echo $activeItems; ?></div></div>
            <div class="metric"><span class="label">Pending</span><div class="value" style="color: var(--warning);"><?php echo $pendingItems; ?></div></div>
            <div class="metric"><span class="label">Inactive</span><div class="value" style="color: var(--danger);"><?php echo $inactiveItems; ?></div></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Ref</th>
                    <th>Date</th>
                    <th>Project</th>
                    <th>Description</th>
                    <th>Solution</th>
                    <th style="text-align: right;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accomplishments as $index => $acc): ?>
                <tr>
                    <td style="color: var(--accent); font-weight: 700;"><?php echo str_pad($index + 1, 3, '0', STR_PAD_LEFT); ?></td>
                    <td style="white-space: nowrap;"><?php echo date('M d, Y', strtotime($acc['report_date'])); ?></td>
                    <td>
                        <div style="font-weight: 600; color: var(--primary);"><?php echo htmlspecialchars($acc['project_name'] ?: 'General'); ?></div>
                    </td>
                    <td>
                        <div style="font-weight: 400;"><?php echo htmlspecialchars($acc['description']); ?></div>
                    </td>
                    <td>
                        <div style="font-weight: 400;"><?php echo htmlspecialchars($acc['solution'] ?: '—'); ?></div>
                    </td>
                    <td style="text-align: right;"><span class="status-pill"><?php echo strtoupper($acc['status']); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 60px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px;">
            <div style="border-top: 1px solid var(--primary); padding-top: 10px; text-align: center;">
                <p style="font-size: 11px; font-weight: 700; margin: 0;"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Authorized Personnel'); ?></p>
                <p style="font-size: 10px; color: var(--slate); margin: 0;">Prepared By</p>
            </div>
            <div></div>
            <div style="border-top: 1px solid var(--primary); padding-top: 10px; text-align: center;">
                <p style="font-size: 11px; font-weight: 700; margin: 0;">__________________________</p>
                <p style="font-size: 10px; color: var(--slate); margin: 0;">Approved By</p>
            </div>
        </div>

        <div class="footer">
            <div>REYAL SOLUTIONS | INTERNAL DOCUMENT</div>
            <div>Generated via IP: <?php echo $ipAddress; ?></div>
        </div>
    </div>
</body>
</html>
