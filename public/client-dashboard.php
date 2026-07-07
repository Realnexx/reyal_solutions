<?php
require_once __DIR__ . '/../core/auth/auth.php';
require_once __DIR__ . '/../core/helpers/functions.php';

// Require customer login
if (!isLoggedIn() || !isset($_SESSION['user_role']) || strtolower($_SESSION['user_role']) !== 'customer') {
    header("Location: customer_login.php");
    exit();
}

$siteName = getSystemSetting('site_name', 'Reyal Solutions');
$dbLogo = getSystemSetting('site_logo', '');
$logoPath = !empty($dbLogo) ? '../' . $dbLogo : '../admin/assets/images/logos/reyal.jpg';

// Get current user info from session
$userId = $_SESSION['user_id'];
$username = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'] ?? '';

// Connect to database to fetch client info and dynamic data
$conn = getDBConnection();

// Fetch customer user details
$userQuery = $conn->prepare("SELECT * FROM users WHERE id = ?");
$userQuery->bind_param("i", $userId);
$userQuery->execute();
$userData = $userQuery->get_result()->fetch_assoc();
$displayName = !empty($userData['display_name']) ? $userData['display_name'] : (!empty($userData['first_name']) ? $userData['first_name'] . ' ' . $userData['last_name'] : $username);

// Try to map to a client in the `clients` table by email
$clientQuery = $conn->prepare("SELECT * FROM clients WHERE email = ? LIMIT 1");
$clientQuery->bind_param("s", $userEmail);
$clientQuery->execute();
$clientData = $clientQuery->get_result()->fetch_assoc();

$clientId = null;
$companyName = "Individual Client";
$projects = [];
$invoices = [];
$subscriptions = [];

if ($clientData) {
    $clientId = $clientData['id'];
    $companyName = $clientData['company_name'];

    // Fetch Projects
    $projStmt = $conn->prepare("SELECT * FROM projects WHERE client_id = ? AND deleted_at IS NULL ORDER BY created_at DESC");
    $projStmt->bind_param("i", $clientId);
    $projStmt->execute();
    $projects = $projStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $projStmt->close();

    // Fetch Invoices
    $invStmt = $conn->prepare("SELECT i.*, COALESCE(s.name, 'Pending') as status_name FROM invoices i LEFT JOIN invoice_statuses s ON i.status_id = s.id WHERE i.client_id = ? ORDER BY i.created_at DESC LIMIT 5");
    $invStmt->bind_param("i", $clientId);
    $invStmt->execute();
    $invoices = $invStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $invStmt->close();

    // Fetch Active Subscriptions
    $subStmt = $conn->prepare("SELECT s.*, p.name as plan_name, p.price FROM subscriptions s JOIN subscription_plans p ON s.plan_id = p.id WHERE s.client_id = ? AND s.status = 'active' AND s.deleted_at IS NULL");
    $subStmt->bind_param("i", $clientId);
    $subStmt->execute();
    $subscriptions = $subStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $subStmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal Dashboard | <?= htmlspecialchars($siteName) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom styling inside public folder -->
    <style>
        :root {
            --primary: #0f62fe;
            --primary-hover: #0043ce;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --border-color: rgba(15, 23, 42, 0.08);
            --transition-smooth: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }


        /* Container Layout */

        .portal-layout {
            display: flex;
            flex: 1;
        }

        /* Sidebar Navigation */
        .portal-sidebar {
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid var(--border-color);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition-smooth);
        }

        .sidebar-menu-link:hover {
            background-color: #f1f5f9;
            color: var(--primary);
        }

        .sidebar-menu-link.active {
            background-color: #eff6ff;
            color: var(--primary);
            font-weight: 600;
        }

        .portal-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        /* Cards & Widgets */
        .portal-card {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            padding: 24px;
            height: 100%;
        }

        .kpi-card {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: #eff6ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .kpi-icon.success {
            background-color: #f0fdf4;
            color: #10b981;
        }

        .kpi-icon.warning {
            background-color: #fffbeb;
            color: #f59e0b;
        }

        /* Welcome Header */
        .welcome-banner {
            background: linear-gradient(135deg, #0f62fe 0%, #7c3aed 100%);
            border-radius: 18px;
            color: #ffffff;
            padding: 32px;
            margin-bottom: 30px;
        }

        /* Progress Bar */
        .progress {
            height: 8px;
            border-radius: 99px;
            background-color: #f1f5f9;
        }

        .progress-bar {
            border-radius: 99px;
            background-color: var(--primary);
        }

        /* Badges */
        .status-badge {
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-badge.active,
        .status-badge.completed,
        .status-badge.paid {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-badge.pending,
        .status-badge.on-hold {
            background-color: #fef3c7;
            color: #92400e;
        }

        /* Tables */
        .custom-table th {
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
            padding: 14px 16px;
            font-size: 0.88rem;
        }

        .custom-table td {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.92rem;
            vertical-align: middle;
        }

        @media (max-width: 991.98px) {
            .portal-layout {
                flex-direction: column;
            }

            .portal-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                padding: 16px;
            }

            .portal-content {
                padding: 20px;
            }
        }

        @media (max-width: 767.98px) {
            .portal-sidebar {
                display: none;
            }

            .portal-content {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- Portal Top Navbar -->
    <?php include 'includes/client-header.php'; ?>

    <!-- Main Layout Container -->
    <div class="portal-layout">

        <!-- Sidebar Navigation -->
        <?php include 'includes/client-sidebar.php'; ?>

        <!-- Main Content Area -->
        <main class="portal-content">

            <!-- Welcome Header Banner -->
            <div class="welcome-banner">
                <h3 class="fw-bold mb-1">Welcome back, <?= htmlspecialchars($displayName) ?>!</h3>
                <p class="mb-0 opacity-75">Access your active projects, track invoices, or request custom quotes
                    directly from your client panel.</p>
            </div>

            <!-- KPI Summary Widgets -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="portal-card kpi-card">
                        <div class="kpi-icon">
                            <i class="fa-solid fa-cubes"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Active Projects</span>
                            <h3 class="fw-bold mb-0"><?= count($projects) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portal-card kpi-card">
                        <div class="kpi-icon success">
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Total Invoices</span>
                            <h3 class="fw-bold mb-0"><?= count($invoices) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portal-card kpi-card">
                        <div class="kpi-icon warning">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block">Subscriptions</span>
                            <h3 class="fw-bold mb-0"><?= count($subscriptions) ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Modules -->
            <div class="row g-4">

                <!-- Left: Projects List -->
                <div class="col-lg-8">
                    <div class="portal-card">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h5 class="fw-bold mb-0">Active Project Workspace</h5>
                            <a href="get-started.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">Request
                                Project</a>
                        </div>

                        <?php if (empty($projects)): ?>
                            <div class="text-center py-5">
                                <img src="../admin/assets/images/profile/user-1.jpg" alt="No projects"
                                    class="opacity-25 rounded-circle mb-3" style="width: 60px; filter: grayscale(1);">
                                <h6 class="fw-bold text-muted mb-2">No Active Projects</h6>
                                <p class="text-muted small mb-4">You do not have any active project workspace configured
                                    yet.</p>
                                <a href="get-started.php" class="btn btn-primary rounded-pill px-4">Start Your First
                                    Project</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table custom-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Project Title</th>
                                            <th>Progress</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($projects as $proj): ?>
                                            <tr>
                                                <td class="fw-bold text-dark"><?= htmlspecialchars($proj['name']) ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2" style="max-width: 160px;">
                                                        <div class="progress w-100">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: <?= (float) $proj['progress_percentage'] ?>%">
                                                            </div>
                                                        </div>
                                                        <span
                                                            class="small fw-semibold"><?= (int) $proj['progress_percentage'] ?>%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="status-badge <?= str_replace(' ', '-', strtolower($proj['status'])) ?>">
                                                        <?= htmlspecialchars($proj['status']) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right: Recent Billing/Invoices -->
                <div class="col-lg-4">
                    <div class="portal-card">
                        <h5 class="fw-bold mb-4">Recent Invoices</h5>

                        <?php if (empty($invoices)): ?>
                            <div class="text-center py-5">
                                <i class="fa-regular fa-money-check-dollar fs-2 text-muted mb-3 opacity-50"></i>
                                <h6 class="fw-bold text-muted mb-0">No Invoices Found</h6>
                                <p class="text-muted small">Billing history is clean.</p>
                            </div>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($invoices as $inv): ?>
                                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between">
                                        <div>
                                            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">
                                                <?= htmlspecialchars($inv['invoice_number']) ?>
                                            </h6>
                                            <span
                                                class="text-muted small d-block"><?= date('M d, Y', strtotime($inv['issue_date'])) ?></span>
                                        </div>
                                        <div class="text-end">
                                            <h6 class="fw-bold text-primary mb-1" style="font-size: 0.9rem;">
                                                <?= htmlspecialchars($inv['currency_code']) ?>
                                                <?= number_format($inv['total_amount'], 2) ?>
                                            </h6>
                                            <span
                                                class="status-badge <?= str_replace(' ', '-', strtolower($inv['status_name'])) ?>"
                                                style="font-size: 0.68rem; padding: 2px 8px;">
                                                <?= htmlspecialchars($inv['status_name']) ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>