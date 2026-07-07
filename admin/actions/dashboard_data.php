<?php
require_once '../components/auth_check_api.php';
require_once '../../core/config/database.php';
require_once '../../core/helpers/functions.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$conn   = getDBConnection();

// ─── KPIs ──────────────────────────────────────────────────────────────────
if ($action === 'get_kpis') {

    $r = $conn->query("SELECT COUNT(*) c FROM users WHERE deleted_at IS NULL AND status='active'");
    $totalUsers = (int)($r ? $r->fetch_assoc()['c'] : 0);

    $r = $conn->query("SELECT COUNT(*) c FROM subscriptions WHERE is_deleted=0 AND status='active'");
    $activeSubs = (int)($r ? $r->fetch_assoc()['c'] : 0);

    $r = $conn->query("SELECT COUNT(*) c FROM subscriptions WHERE is_deleted=0 AND status='active'
        AND created_at < DATE_FORMAT(NOW(),'%Y-%m-01')");
    $prevSubs = (int)($r ? $r->fetch_assoc()['c'] : 0);
    $subGrowth = $prevSubs > 0 ? round((($activeSubs - $prevSubs) / $prevSubs) * 100, 1) : 0;

    $r = $conn->query("SELECT COUNT(*) c FROM products WHERE is_deleted=0");
    $totalProducts = (int)($r ? $r->fetch_assoc()['c'] : 0);

    $r = $conn->query("SELECT
        SUM(status NOT IN ('completed','done')) open_tasks,
        SUM(due_date < CURDATE() AND status NOT IN ('completed','done')) overdue
        FROM tasks WHERE deleted_at IS NULL");
    $ts = $r ? $r->fetch_assoc() : [];
    $openTasks = (int)($ts['open_tasks'] ?? 0);
    $overdue   = (int)($ts['overdue'] ?? 0);

    echo json_encode([
        'success'       => true,
        'total_users'   => $totalUsers,
        'active_subs'   => $activeSubs,
        'sub_growth'    => $subGrowth,
        'total_products'=> $totalProducts,
        'open_tasks'    => $openTasks,
        'overdue'       => $overdue,
    ]);

// ─── Subscription Chart (last 7 months) ────────────────────────────────────
} elseif ($action === 'get_chart') {

    $labels = [];
    $data   = [];
    for ($i = 6; $i >= 0; $i--) {
        $labels[] = date('M Y', strtotime("-$i months"));
        $ym = date('Y-m', strtotime("-$i months"));
        $r  = $conn->query("SELECT COUNT(*) c FROM subscriptions
            WHERE is_deleted=0 AND DATE_FORMAT(created_at,'%Y-%m')='$ym'");
        $data[] = (int)($r ? $r->fetch_assoc()['c'] : 0);
    }
    echo json_encode(['success' => true, 'labels' => $labels, 'data' => $data]);

// ─── Plans breakdown ────────────────────────────────────────────────────────
} elseif ($action === 'get_plans') {

    $plans = [];
    $r = $conn->query("SELECT sp.name, sp.price, COUNT(s.id) as sub_count
        FROM subscription_plans sp
        LEFT JOIN subscriptions s ON s.plan_id=sp.id AND s.is_deleted=0 AND s.status='active'
        WHERE sp.is_deleted=0
        GROUP BY sp.id, sp.name, sp.price
        ORDER BY sub_count DESC");
    if ($r) while ($row = $r->fetch_assoc()) $plans[] = $row;
    echo json_encode(['success' => true, 'plans' => $plans]);

// ─── Recent Activity (last 10) ──────────────────────────────────────────────
} elseif ($action === 'get_activity') {

    $logs = [];
    $r = $conn->query("SELECT al.action, al.entity_type, al.summary, al.ip_address, al.created_at,
        COALESCE(CONCAT(u.first_name,' ',u.last_name), u.username, 'System') as actor
        FROM audit_logs al
        LEFT JOIN users u ON al.actor_user_id = u.id
        ORDER BY al.created_at DESC LIMIT 10");
    if ($r) while ($row = $r->fetch_assoc()) $logs[] = $row;
    echo json_encode(['success' => true, 'logs' => $logs]);

// ─── Recent Users (last 5) ──────────────────────────────────────────────────
} elseif ($action === 'get_users') {

    $users = [];
    $r = $conn->query("SELECT u.first_name, u.last_name, u.email, u.status, u.avatar_path,
        r.name as role_name
        FROM users u LEFT JOIN roles r ON u.role_id=r.id
        WHERE u.deleted_at IS NULL
        ORDER BY u.created_at DESC LIMIT 5");
    if ($r) while ($row = $r->fetch_assoc()) $users[] = $row;
    echo json_encode(['success' => true, 'users' => $users]);

// ─── Top Products ───────────────────────────────────────────────────────────
} elseif ($action === 'get_products') {

    $products = [];
    $r = $conn->query("SELECT name, price FROM products WHERE is_deleted=0 ORDER BY price DESC LIMIT 4");
    if ($r) while ($row = $r->fetch_assoc()) $products[] = $row;
    echo json_encode(['success' => true, 'products' => $products]);

// ─── Task Stats ─────────────────────────────────────────────────────────────
} elseif ($action === 'get_tasks') {

    $r = $conn->query("SELECT
        SUM(status IN ('pending','open')) pending,
        SUM(status IN ('in_progress','in progress')) in_progress,
        SUM(status IN ('completed','done')) completed,
        SUM(due_date < CURDATE() AND status NOT IN ('completed','done')) overdue
        FROM tasks WHERE deleted_at IS NULL");
    $ts = $r ? $r->fetch_assoc() : [];
    echo json_encode([
        'success'     => true,
        'pending'     => (int)($ts['pending'] ?? 0),
        'in_progress' => (int)($ts['in_progress'] ?? 0),
        'completed'   => (int)($ts['completed'] ?? 0),
        'overdue'     => (int)($ts['overdue'] ?? 0),
    ]);

} else {
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
}

$conn->close();
