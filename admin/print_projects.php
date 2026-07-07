<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/project_model.php';

// Check if user has permission to print projects
if (!hasPermission('projects.print')) {
    die("Unauthorized access. You do not have permission to print this report.");
}

// Get all projects
$projects = getAllProjects();

// Calculate stats
$totalItems = count($projects);
$activeItems = 0;
$completedItems = 0;
foreach ($projects as $p) {
    if (strtolower($p['status']) === 'active') $activeItems++;
    if (strtolower($p['status']) === 'completed') $completedItems++;
}

// Security metadata
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$sessionID = session_id();
$generationTime = date('Y-m-d H:i:s');
$reportID = "RS-PROJ-" . date('YmdHis');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Projects Portfolio | Reyal Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<?php 
$siteName = getSetting('site_name', 'Reyal Solutions'); 
?>
    <style>
        :root {
            --primary: #1e293b; /* Deep Navy */
            --accent: #c5a059;  /* Metallic Gold */
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --slate: #64748b;
            --slate-light: #f8fafc;
            --border: #e2e8f0;
        }

        @page {
            size: A4;
            margin: 1.5cm;
            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
            }
        }

        /* Repeating Multi-page Watermark */
        .print-watermark {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            pointer-events: none;
            overflow: hidden;
            -webkit-print-color-adjust: exact;
        }

        .print-watermark-text {
            content: "<?php echo $siteName; ?>";
            transform: rotate(-30deg);
            font-size: 140px; 
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            color: rgba(0, 0, 0, 0.04);
            white-space: nowrap;
        }

        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            background: transparent !important;
            min-height: 100vh;
        }

        .report-border {
            border: 1px solid var(--border);
            padding: 40px;
            position: relative;
            z-index: 1; 
            background: transparent !important;
        }

        .header-main {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px double var(--accent);
            padding-bottom: 30px;
            margin-bottom: 40px;
        }

        .brand-zone h1 {
            font-family: 'Playfair Display', serif;
            margin: 0;
            font-size: 36px;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .brand-zone p {
            margin: 5px 0 0;
            color: var(--accent);
            text-transform: uppercase;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .document-id {
            text-align: right;
            border-left: 2px solid var(--accent);
            padding-left: 20px;
        }

        .document-id .qrcode {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
            display: inline-block;
            background: #fff;
            padding: 5px;
            border: 1px solid var(--border);
        }

        .document-id h4 {
            margin: 0;
            font-size: 12px;
            color: var(--slate);
            text-transform: uppercase;
        }

        .document-id span {
            display: block;
            font-family: monospace;
            font-size: 11px;
            color: var(--primary);
            font-weight: 600;
        }

        .metrics-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
        }

        .metric-item {
            flex: 1;
            background: var(--slate-light);
            border-left: 4px solid var(--accent);
            padding: 15px 20px;
            border-radius: 4px;
        }

        .metric-item .m-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--slate);
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
        }

        .metric-item .m-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 50px;
            background: transparent;
        }

        th {
            background: var(--primary);
            color: #fff;
            text-align: left;
            padding: 15px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
            color: #334155;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: rgba(248, 250, 252, 0.5);
        }

        .row-num {
            color: var(--accent);
            font-weight: 700;
        }

        .p-name {
            font-weight: 700;
            color: var(--primary);
            font-size: 13px;
            display: block;
        }

        .p-client {
            font-size: 11px;
            color: var(--slate);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
        }

        .status-pill::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .pill-active { color: var(--success); }
        .pill-active::before { background: var(--success); }
        .pill-completed { color: var(--primary); }
        .pill-completed::before { background: var(--primary); }
        .pill-onhold { color: var(--warning); }
        .pill-onhold::before { background: var(--warning); }
        .pill-cancelled { color: var(--danger); }
        .pill-cancelled::before { background: var(--danger); }

        .progress-box {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
        }

        .progress-mini {
            height: 4px;
            width: 60px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--accent);
        }

        .priority-badge {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 3px;
        }

        .priority-high { background: rgba(220, 38, 38, 0.1); color: var(--danger); }
        .priority-medium { background: rgba(217, 119, 6, 0.1); color: var(--warning); }
        .priority-low { background: rgba(5, 150, 105, 0.1); color: var(--success); }

        .approval-block {
            margin-top: 60px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            page-break-inside: avoid;
        }

        .signature-line {
            border-top: 1px solid var(--primary);
            margin-top: 60px;
            padding-top: 10px;
            text-align: center;
        }

        .signature-line h5 {
            margin: 0;
            font-size: 12px;
            text-transform: uppercase;
        }

        .signature-line p {
            margin: 2px 0 0;
            font-size: 11px;
            color: var(--slate);
        }

        .meta-footer {
            margin-top: 80px;
            padding-top: 15px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: var(--slate);
            font-family: monospace;
        }

        .print-fab {
            position: fixed;
            bottom: 40px;
            right: 40px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 9999;
        }

        .fab-btn {
            background: var(--primary);
            color: #fff;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(30,41,59,0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .fab-btn-close {
            background: #fff;
            color: var(--primary);
            width: 45px;
            height: 45px;
            align-self: flex-end;
            border: 1px solid var(--border);
        }

        @media print {
            .print-fab { display: none !important; }
            .report-border { border: none; padding: 0; }
            th { background-color: var(--primary) !important; color: white !important; }
            .metric-item { background-color: var(--slate-light) !important; border-left: 4px solid var(--accent) !important; }
            .row-num { color: var(--accent) !important; }
            .progress-mini { border: 1px solid #ccc; -webkit-print-color-adjust: exact; }
            .progress-fill { background-color: var(--accent) !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body style="font-family: 'Inter', sans-serif; color: #1e293b; margin: 0; padding: 0; background: #fff; position: relative;">
    <div class="print-watermark">
        <div class="print-watermark-text"><?php echo $siteName; ?></div>
    </div>

    <div class="print-fab">
        <button onclick="window.close()" class="fab-btn fab-btn-close" title="Close Report">×</button>
        <button onclick="window.print()" class="fab-btn" title="Print Report">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
        </button>
    </div>

    <div class="report-container">
        <div class="report-border">
<?php
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$host = $_SERVER['HTTP_HOST'];
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$verificationUrl = $protocol . "://" . $host . $scriptPath . "/verify_report.php?rid=" . urlencode($reportID);
$logoPath = '../' . getSetting('site_logo', 'assets/images/logos/reyal.jpg');
?>
            <header class="header-main">
                <div class="brand-zone">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                        <img src="<?php echo $logoPath; ?>" alt="Logo" style="height: 50px; width: auto; object-fit: contain;">
                        <h1 style="border-left: 2px solid var(--accent); padding-left: 15px;">Reyal Solutions</h1>
                    </div>
                    <p>Strategic Project Portfolio</p>
                </div>
                <div class="document-id">
                    <img class="qrcode" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($verificationUrl); ?>" alt="Report QR Code">
                    <h4>Document Verification</h4>
                    <span>Scan to verify authenticity</span>
                </div>
            </header>

            <div class="metrics-bar">
                <div class="metric-item">
                    <span class="m-label">Project Assets</span>
                    <span class="m-value"><?php echo $totalItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Active Deployments</span>
                    <span class="m-value" style="color: var(--success);"><?php echo $activeItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Successful Closures</span>
                    <span class="m-value" style="color: var(--primary);"><?php echo $completedItems; ?></span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">Ref</th>
                        <th>Project Entity</th>
                        <th>Priority & Scale</th>
                        <th>Completion Metric</th>
                        <th style="text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $index => $project): ?>
                        <tr>
                            <td class="row-num"><?php echo str_pad($index + 1, 3, '0', STR_PAD_LEFT); ?></td>
                            <td>
                                <span class="p-name"><?php echo htmlspecialchars($project['name']); ?></span>
                                <span class="p-client">Client: <?php echo htmlspecialchars($project['client_name'] ?? 'General'); ?></span>
                            </td>
                            <td>
                                <span class="priority-badge priority-<?php echo strtolower($project['priority']); ?>">
                                    <?php echo htmlspecialchars($project['priority']); ?>
                                </span>
                                <div style="font-size: 10px; color: var(--slate); margin-top: 4px;">
                                    Budget: $<?php echo number_format($project['budget'], 2); ?>
                                </div>
                            </td>
                            <td>
                                <div class="progress-box">
                                    <div class="progress-mini">
                                        <div class="progress-fill" style="width: <?php echo (int)$project['progress_percentage']; ?>%"></div>
                                    </div>
                                    <span style="font-size: 10px; font-weight: 700;"><?php echo (int)$project['progress_percentage']; ?>%</span>
                                </div>
                                <div style="font-size: 10px; color: var(--slate); margin-top: 2px;">
                                    Due: <?php echo $project['end_date'] ? date('d M Y', strtotime($project['end_date'])) : 'N/A'; ?>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <?php 
                                $status = str_replace(' ', '', strtolower($project['status']));
                                $pillClass = "pill-" . $status;
                                ?>
                                <span class="status-pill <?php echo $pillClass; ?>">
                                    <?php echo htmlspecialchars($project['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="approval-block">
                <div class="signature-line">
                    <h5><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Project Director'); ?></h5>
                    <p>Prepared By (PMO Lead)</p>
                </div>
                <div class="signature-line">
                    <h5>__________________________</h5>
                    <p>Reviewed By (Controller)</p>
                </div>
                <div class="signature-line">
                    <h5>__________________________</h5>
                    <p>Authorized By (Executive)</p>
                </div>
            </div>

            <footer class="meta-footer">
                <div>
                    SYSTEM AUDIT: <?php echo $reportID; ?> | SESSION: <?php echo substr($sessionID, 0, 8); ?>
                </div>
                <div>
                    CONFIDENTIAL | &copy; <?php echo date('Y'); ?> REYAL SOLUTIONS
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
