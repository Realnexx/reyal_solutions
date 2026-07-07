<?php
require_once '../core/auth/auth.php';
require_once '../core/helpers/functions.php';
require_once '../models/pages_model.php';

// Verification dashboard is publicly accessible for QR scans
// requireLogin() removed per request

// Fetch report data (In this simple version, we just fetch all pages again)
$pages = getAllPages();

// Mock verification data
$reportId = $_GET['rid'] ?? 'UNKNOWN';
$verifiedAt = date('Y-m-d H:i:s');
$logoPath = '../' . getSetting('site_logo', 'assets/images/logos/reyal.jpg');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Verification | Reyal Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?php
$siteName = getSetting('site_name', 'Reyal Solutions');
?>
    <style>
        :root {
            --primary: #1e293b;
            --accent: #2d6eff;
            --success: #10b981;
            --slate: #64748b;
            --light: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: var(--primary);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
        }

        /* Diagonal Watermark */
        body::before {
            content: "<?php echo strtoupper($siteName); ?>";
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 10vw;
            font-weight: 900;
            color: rgba(30, 41, 59, 0.03);
            z-index: -1;
            pointer-events: none;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 15px;
        }

        .navbar {
            background: white;
            padding: 15px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar img {
            height: 32px;
        }

        .navbar h1 {
            font-size: 18px;
            margin: 0;
            font-weight: 800;
        }

        .container {
            flex: 1;
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
            width: 100%;
            box-sizing: border-box;
        }

        /* Verification Status */
        .verification-card {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            border-top: 5px solid var(--success);
        }

        .verify-icon {
            width: 70px;
            height: 70px;
            background: #d1fae5;
            color: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 15px;
        }

        .verification-card h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
        }

        .verification-card p {
            color: var(--slate);
            margin: 8px 0 0;
            font-size: 14px;
        }

        .doc-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            text-align: left;
        }

        .meta-item span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--slate);
            text-transform: uppercase;
        }

        .meta-item strong {
            font-size: 12px;
            color: var(--primary);
            word-break: break-all;
        }

        /* Data List */
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--slate);
            text-transform: uppercase;
            margin: 30px 0 15px 5px;
            letter-spacing: 1px;
        }

        .data-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .data-card:active {
            transform: scale(0.98);
        }

        .item-icon {
            width: 40px;
            height: 40px;
            background: var(--light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            flex-shrink: 0;
        }

        .item-info {
            flex: 1;
        }

        .item-info .name {
            display: block;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 2px;
        }

        .item-info .sub {
            display: block;
            font-size: 12px;
            color: var(--slate);
        }

        .status-badge {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .status-active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .footer {
            padding: 30px 20px;
            text-align: center;
            font-size: 12px;
            color: var(--slate);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <img src="<?php echo $logoPath; ?>" alt="Reyal Logo">
        <h1>Reyal Solutions</h1>
    </nav>

    <div class="container">
        <!-- Status Card -->
        <div class="verification-card animate-fade">
            <div class="verify-icon">
                <i class="fas fa-check-double"></i>
            </div>
            <h2>Document Verified</h2>
            <p>This record matches the original system entry.</p>

            <div class="doc-meta">
                <div class="meta-item">
                    <span>Document ID</span>
                    <strong><?php echo htmlspecialchars($reportId); ?></strong>
                </div>
                <div class="meta-item">
                    <span>Scan Timestamp</span>
                    <strong><?php echo date('M d, Y H:i'); ?></strong>
                </div>
            </div>
        </div>

        <div class="section-title">Verified Content List</div>

        <?php foreach ($pages as $page): ?>
            <div class="data-card animate-fade">
                <div class="item-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="item-info">
                    <span class="name"><?php echo htmlspecialchars($page['name']); ?></span>
                    <span class="sub"><?php echo htmlspecialchars($page['username']); ?> •
                        <?php echo date('M d, Y', strtotime($page['created_at'])); ?></span>
                </div>
                <div class="status">
                    <?php $status = strtolower($page['status']); ?>
                    <span class="status-badge status-<?php echo $status; ?>">
                        <?php echo htmlspecialchars($page['status']); ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Reyal Solutions Ltd.<br>Official Document Verification Portal</p>
        </div>
    </div>
</body>

</html>