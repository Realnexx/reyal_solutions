<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/category_model.php';

// Check if user has permission to print categories
if (!hasPermission('categories.print')) {
    die("Unauthorized access. You do not have permission to print this report.");
}

// Get all categories
$categories = getAllCategories();

// Calculate stats
$totalItems   = count($categories);
$activeItems  = 0;
$inactiveItems = 0;
$pendingItems = 0;
foreach ($categories as $c) {
    $s = strtolower($c['status']);
    if ($s === 'active')   $activeItems++;
    if ($s === 'inactive') $inactiveItems++;
    if ($s === 'pending')  $pendingItems++;
}

// Security metadata
$ipAddress      = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$sessionID      = session_id();
$generationTime = date('Y-m-d H:i:s');
$reportID       = "RS-CAT-" . date('YmdHis');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Categories Catalog | Reyal Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<?php $siteName = getSetting('site_name', 'Reyal Solutions'); ?>
    <style>
        :root {
            --primary:      #1e293b;
            --accent:       #c5a059;
            --success:      #059669;
            --warning:      #d97706;
            --danger:       #dc2626;
            --slate:        #64748b;
            --slate-light:  #f8fafc;
            --border:       #e2e8f0;
        }

        @page {
            size: A4;
            margin: 1.5cm;
        }

        .print-watermark {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            pointer-events: none;
            overflow: hidden;
            -webkit-print-color-adjust: exact;
        }

        .print-watermark-text {
            transform: rotate(-30deg);
            font-size: 120px;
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
            width: 80px; height: 80px;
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
            padding: 14px 15px;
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

        .cat-name {
            font-weight: 700;
            color: var(--primary);
            font-size: 13px;
        }

        .cat-desc {
            font-size: 11px;
            color: var(--slate);
            margin-top: 2px;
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
            width: 8px; height: 8px;
            border-radius: 50%;
        }

        .pill-active   { color: var(--success); }
        .pill-active::before   { background: var(--success); }
        .pill-inactive { color: var(--danger); }
        .pill-inactive::before { background: var(--danger); }
        .pill-pending  { color: var(--warning); }
        .pill-pending::before  { background: var(--warning); }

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
            width: 60px; height: 60px;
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
            width: 45px; height: 45px;
            align-self: flex-end;
            border: 1px solid var(--border);
        }

        @media print {
            .print-fab { display: none !important; }
            .report-border { border: none; padding: 0; }
            th { background-color: var(--primary) !important; color: white !important; -webkit-print-color-adjust: exact; }
            .metric-item { background-color: var(--slate-light) !important; border-left: 4px solid var(--accent) !important; -webkit-print-color-adjust: exact; }
            .row-num { color: var(--accent) !important; }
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
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
        </button>
    </div>

    <div class="report-container">
        <div class="report-border">
<?php
$protocol       = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host           = $_SERVER['HTTP_HOST'];
$scriptPath     = dirname($_SERVER['SCRIPT_NAME']);
$verificationUrl = $protocol . "://" . $host . $scriptPath . "/verify_report.php?rid=" . urlencode($reportID);
$logoPath       = '../' . getSetting('site_logo', 'assets/images/logos/reyal.jpg');
?>
            <header class="header-main">
                <div class="brand-zone">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                        <img src="<?php echo $logoPath; ?>" alt="Logo" style="height: 50px; width: auto; object-fit: contain;">
                        <h1 style="border-left: 2px solid var(--accent); padding-left: 15px;">Reyal Solutions</h1>
                    </div>
                    <p>Content Categories Catalog</p>
                </div>
                <div class="document-id">
                    <img class="qrcode" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($verificationUrl); ?>" alt="Report QR Code">
                    <h4>Document Verification</h4>
                    <span>Scan to verify authenticity</span>
                </div>
            </header>

            <div class="metrics-bar">
                <div class="metric-item">
                    <span class="m-label">Total Categories</span>
                    <span class="m-value"><?php echo $totalItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Active</span>
                    <span class="m-value" style="color: var(--success);"><?php echo $activeItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Pending Review</span>
                    <span class="m-value" style="color: var(--warning);"><?php echo $pendingItems; ?></span>
                </div>
                <div class="metric-item">
                    <span class="m-label">Inactive</span>
                    <span class="m-value" style="color: var(--danger);"><?php echo $inactiveItems; ?></span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 35px;">Ref</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th style="text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $index => $category): ?>
                        <tr>
                            <td class="row-num"><?php echo str_pad($index + 1, 3, '0', STR_PAD_LEFT); ?></td>
                            <td>
                                <div class="cat-name"><?php echo htmlspecialchars($category['name']); ?></div>
                            </td>
                            <td>
                                <div class="cat-desc"><?php echo htmlspecialchars($category['description'] ?: '—'); ?></div>
                            </td>
                            <td style="white-space: nowrap;">
                                <?php echo date('d M Y', strtotime($category['created_at'])); ?>
                            </td>
                            <td style="text-align: right;">
                                <?php
                                $status    = strtolower($category['status']);
                                $pillClass = "pill-" . $status;
                                ?>
                                <span class="status-pill <?php echo $pillClass; ?>">
                                    <?php echo htmlspecialchars(ucfirst($category['status'])); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="approval-block">
                <div class="signature-line">
                    <h5><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Content Manager'); ?></h5>
                    <p>Prepared By (Content Lead)</p>
                </div>
                <div class="signature-line">
                    <h5>__________________________</h5>
                    <p>Reviewed By (Operations)</p>
                </div>
                <div class="signature-line">
                    <h5>__________________________</h5>
                    <p>Authorized By (Executive)</p>
                </div>
            </div>

            <footer class="meta-footer">
                <div>
                    REPORT ID: <?php echo $reportID; ?> | IP: <?php echo $ipAddress; ?>
                </div>
                <div>
                    &copy; <?php echo date('Y'); ?> REYAL SOLUTIONS | CONFIDENTIAL
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
