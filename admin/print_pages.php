<?php
require_once '../core/auth/auth.php';
require_once '../core/helpers/functions.php';
require_once '../models/pages_model.php';

// Check if user is logged in
requireLogin();

// Check if user has permission to print pages
if (!hasPermission('pages.print')) {
    die("Unauthorized access. You do not have permission to print this report.");
}

// Get all active pages
$pages = getAllPages();

// Calculate stats
$totalItems = count($pages);
$activeItems = 0;
$pendingItems = 0;
foreach ($pages as $p) {
    if ($p['status'] === 'active') $activeItems++;
    if ($p['status'] === 'pending') $pendingItems++;
}

// Security metadata
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$sessionID = session_id();
$generationTime = date('Y-m-d H:i:s');
$reportID = "RS-PAGE-" . date('YmdHis');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Pages Inventory | Reyal Solutions</title>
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

        /* Repeating Multi-page Watermark - Optimized for all pages */
        .print-watermark {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999; /* Moved to top layer per request */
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
            color: rgba(0, 0, 0, 0.04); /* Adjusted opacity for overlay readability */
            white-space: nowrap;
            opacity: 1; /* Using RGBA for better print control */
        }

        /* Diagonal Watermark Container - Transparent for multi-page visibility */
        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            background: transparent !important; /* Must be transparent for fixed watermark */
            min-height: 100vh;
        }

        /* Ensure all report content stays on top of the watermark */
        .report-border {
            border: 1px solid var(--border);
            padding: 40px;
            position: relative;
            z-index: 1; 
            background: transparent !important;
        }

        /* Executive Header */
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

        /* Metrics Row */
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

        /* Table Aesthetics */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 50px;
            background: transparent; /* Allow watermark through */
        }

        th {
            background: var(--primary);
            color: #fff;
            text-align: left;
            padding: 15px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            color: #334155;
            background: transparent; /* Allow watermark through */
        }

        tr:nth-child(even) {
            background-color: rgba(248, 250, 252, 0.5); /* Semi-transparent zebra striping */
        }

        .row-num {
            color: var(--accent);
            font-weight: 700;
        }

        .p-title {
            font-weight: 700;
            color: var(--primary);
            font-size: 14px;
            display: block;
        }

        .p-slug {
            font-size: 11px;
            color: var(--slate);
            font-family: monospace;
        }

        /* Professional Status Markers */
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
        .pill-pending { color: var(--warning); }
        .pill-pending::before { background: var(--warning); }
        .pill-inactive { color: var(--danger); }
        .pill-inactive::before { background: var(--danger); }

        /* Approval Box */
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

        /* Meta Footer */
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

        /* Interactive Controls */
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

        .fab-btn:hover {
            transform: scale(1.1) translateY(-5px);
            background: var(--accent);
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
            body::before { -webkit-print-color-adjust: exact; }
            th { -webkit-print-color-adjust: exact; background-color: var(--primary) !important; color: white !important; }
            .metric-item { -webkit-print-color-adjust: exact; background-color: var(--slate-light) !important; border-left: 4px solid var(--accent) !important; }
            .row-num { color: var(--accent) !important; }
        }
    </style>
</head>
<body style="font-family: 'Inter', sans-serif; color: #1e293b; margin: 0; padding: 0; background: #fff; position: relative;">
    <!-- Repeating Multi-page Watermark Layer -->
    <div class="print-watermark">
        <div class="print-watermark-text"><?php echo $siteName; ?></div>
    </div>

    <!-- Screen only Floating Actions -->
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
// Get the base path (e.g., /reyal_solutions/admin/)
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
                    <p>Enterprise Repository Administration</p>
                </div>
                <div class="document-id">
                    <img class="qrcode" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($verificationUrl); ?>" alt="Report QR Code">
                    <h4>Document Verification</h4>
                    <span>Scan to verify authenticity</span>
                </div>
            </header>

            <div class="metrics-bar">
                <div class="metric-item">
                    <span class="m-label">Records Accounted</span>
                    <span class="m-value"><?php echo $totalItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Verified Active</span>
                    <span class="m-value" style="color: var(--success);"><?php echo $activeItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Pending Synchronization</span>
                    <span class="m-value" style="color: var(--warning);"><?php echo $pendingItems; ?></span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">Ref</th>
                        <th>Resource Configuration</th>
                        <th>Administrator</th>
                        <th>Deployment Date</th>
                        <th style="text-align: right;">Authorization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pages as $index => $page): ?>
                        <tr>
                            <td class="row-num"><?php echo str_pad($index + 1, 3, '0', STR_PAD_LEFT); ?></td>
                            <td>
                                <span class="p-title"><?php echo htmlspecialchars($page['name']); ?></span>
                                <span class="p-slug">/<?php echo str_replace(' ', '-', strtolower($page['name'])); ?>.php</span>
                            </td>
                            <td>
                                <strong>
                                    <?php echo !empty($page['first_name']) ? htmlspecialchars($page['first_name'] . ' ' . $page['last_name']) : htmlspecialchars($page['username']); ?>
                                </strong>
                            </td>
                            <td><?php echo date('d M Y', strtotime($page['created_at'])); ?></td>
                            <td style="text-align: right;">
                                <?php 
                                $status = strtolower($page['status']);
                                $pillClass = "pill-" . $status;
                                ?>
                                <span class="status-pill <?php echo $pillClass; ?>">
                                    <?php echo htmlspecialchars($page['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="approval-block">
                <div class="signature-line">
                    <h5><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
                    <p>Prepared By (System Administrator)</p>
                </div>
                <div class="signature-line">
                    <h5>__________________________</h5>
                    <p>Reviewed By (Quality Assurance)</p>
                </div>
                <div class="signature-line">
                    <h5>__________________________</h5>
                    <p>Authorized By (Management)</p>
                </div>
            </div>

            <footer class="meta-footer">
                <div>
                    SYSTEM AUDIT: Generated via <?php echo $ipAddress; ?> | Session [<?php echo substr($sessionID, 0, 8); ?>...]
                </div>
                <div>
                    CONFIDENTIAL | &copy; <?php echo date('Y'); ?> REYAL SOLUTIONS
                </div>
            </footer>
        </div>
    </div>

    <script>
        // Optional: Pre-print loading logic
    </script>
</body>
</html>
