<?php
require_once 'components/auth_check.php';
if (!hasPermission('dashboard.view')) {
    header('Location: restricted.php');
    exit();
}
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'Admin');
$userRoleLabel = htmlspecialchars($userRole ?? 'Admin');
$today = date('l, F j, Y');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard – Reyal Solutions</title>
  <?php include('components/links.php'); ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    .kpi-card { border-radius:16px; transition:all .3s ease; border:none; }
    .kpi-card:hover { transform:translateY(-4px); box-shadow:0 12px 28px rgba(0,0,0,.1)!important; }
    .kpi-icon { width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.4rem; }
    .avatar-initials { width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0; }
    .user-avatar-sm  { width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0; }
    .progress { border-radius:20px; }
    .progress-bar { border-radius:20px;transition:width 1.2s ease; }
    .stat-badge { font-size:.72rem;padding:4px 10px;border-radius:20px;font-weight:600; }
    .skeleton { background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;border-radius:8px;height:20px; }
    @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
  </style>
</head>
<body>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
  <?php include 'components/sidebar.php'; ?>
  <div class="body-wrapper">
    <?php include 'components/header.php'; ?>
    <div class="container-fluid">

      <!-- Welcome Banner -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card border-0 animate__animated animate__fadeInDown"
               style="background:linear-gradient(135deg, #0369a1 0%, #0d9488 100%);border-radius:18px;">
            <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3 py-4">
              <div>
                <h4 class="text-white fw-bold mb-1">Welcome back, <?php echo $userName; ?>!</h4>
                <p class="text-white opacity-75 mb-0">
                  <?php echo $today; ?> &bull;
                  <span class="badge fw-semibold" style="background:rgba(255,255,255,0.15);color:#fff;"><?php echo $userRoleLabel; ?></span>
                </p>
              </div>
              <div class="d-flex gap-2">
                <a href="tasks.php" class="btn fw-semibold px-4" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.2);border-radius:10px;">
                  <i class="ti ti-list-check me-1"></i> My Tasks
                  <span class="badge bg-danger ms-1 d-none" id="tasksBadge"></span>
                </a>
                <a href="users.php" class="btn btn-outline-light fw-semibold px-4" style="border-radius:10px;">
                  <i class="ti ti-users me-1"></i> Users
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- KPI Cards -->
      <div class="row g-4 mb-4 animate__animated animate__fadeInUp">
        <div class="col-lg-3 col-md-6">
          <div class="card kpi-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="kpi-icon bg-light-primary"><i class="ti ti-users text-primary"></i></div>
              <div>
                <p class="mb-0 text-muted small">Active Users</p>
                <h4 class="fw-bold mb-0" id="kpi-users"><span class="skeleton d-inline-block" style="width:60px;height:28px;"></span></h4>
                <small class="text-muted">Total registered staff</small>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="card kpi-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="kpi-icon bg-light-success"><i class="ti ti-user-check text-success"></i></div>
              <div>
                <p class="mb-0 text-muted small">Active Subscriptions</p>
                <h4 class="fw-bold mb-0" id="kpi-subs"><span class="skeleton d-inline-block" style="width:60px;height:28px;"></span></h4>
                <small id="kpi-subs-growth" class="text-muted">Loading…</small>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="card kpi-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="kpi-icon bg-light-info"><i class="ti ti-box text-info"></i></div>
              <div>
                <p class="mb-0 text-muted small">Total Products</p>
                <h4 class="fw-bold mb-0" id="kpi-products"><span class="skeleton d-inline-block" style="width:60px;height:28px;"></span></h4>
                <small class="text-muted">Active in catalog</small>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="card kpi-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="kpi-icon bg-light-warning"><i class="ti ti-clipboard-list text-warning"></i></div>
              <div>
                <p class="mb-0 text-muted small">Open Tasks</p>
                <h4 class="fw-bold mb-0" id="kpi-tasks"><span class="skeleton d-inline-block" style="width:60px;height:28px;"></span></h4>
                <small id="kpi-tasks-overdue" class="text-muted">Loading…</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Row -->
      <div class="row g-4">

        <!-- Left: Chart + Activity -->
        <div class="col-lg-8">

          <!-- Subscription Chart -->
          <div class="card shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="card-title fw-bold mb-0">New Subscriptions (Last 7 Months)</h5>
                <span class="badge bg-light-primary text-primary">Monthly Trend</span>
              </div>
              <div id="subscriptionChart" style="height:280px;"></div>
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="card shadow-sm" style="border-radius:16px;">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="card-title fw-bold mb-0">Recent Activity</h5>
                <a href="audit-logs.php" class="btn btn-sm btn-outline-primary">View All</a>
              </div>
              <div id="activityList">
                <!-- skeleton rows -->
                <?php for ($i=0;$i<5;$i++): ?>
                <div class="d-flex align-items-start gap-3 mb-3">
                  <div class="skeleton" style="width:36px;height:36px;border-radius:50%;flex-shrink:0;"></div>
                  <div class="flex-grow-1"><div class="skeleton mb-1" style="width:60%;height:14px;"></div><div class="skeleton" style="width:85%;height:12px;"></div></div>
                  <div class="skeleton" style="width:45px;height:12px;flex-shrink:0;"></div>
                </div>
                <?php endfor; ?>
              </div>
            </div>
          </div>

        </div>

        <!-- Right: Plans + Tasks + Users -->
        <div class="col-lg-4">

          <!-- Subscriptions by Plan -->
          <div class="card shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="card-title fw-bold mb-0">Subscriptions by Plan</h5>
                <a href="subscription-plans.php" class="btn btn-sm btn-outline-primary">Manage</a>
              </div>
              <div id="plansList">
                <?php for($i=0;$i<3;$i++): ?>
                <div class="mb-3"><div class="skeleton mb-1" style="width:55%;height:14px;"></div><div class="skeleton" style="width:100%;height:7px;"></div></div>
                <?php endfor; ?>
              </div>
            </div>
          </div>

          <!-- Task Breakdown -->
          <div class="card shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-3">Task Breakdown</h5>
              <div id="taskBreakdown">
                <?php for($i=0;$i<4;$i++): ?>
                <div class="d-flex align-items-center gap-3 mb-3">
                  <div class="skeleton" style="width:38px;height:38px;border-radius:50%;flex-shrink:0;"></div>
                  <div class="flex-grow-1"><div class="skeleton" style="width:70%;height:13px;"></div></div>
                  <div class="skeleton" style="width:28px;height:22px;"></div>
                </div>
                <?php endfor; ?>
              </div>
              <a href="tasks.php" class="btn btn-primary w-100 fw-semibold mt-2">
                <i class="ti ti-list-check me-1"></i> View All Tasks
              </a>
            </div>
          </div>

          <!-- Recent Users -->
          <div class="card shadow-sm" style="border-radius:16px;">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="card-title fw-bold mb-0">Recent Users</h5>
                <a href="users.php" class="btn btn-sm btn-outline-primary">View All</a>
              </div>
              <div id="recentUsersList">
                <?php for($i=0;$i<4;$i++): ?>
                <div class="d-flex align-items-center gap-2 mb-3">
                  <div class="skeleton" style="width:38px;height:38px;border-radius:50%;flex-shrink:0;"></div>
                  <div class="flex-grow-1"><div class="skeleton mb-1" style="width:65%;height:13px;"></div><div class="skeleton" style="width:80%;height:11px;"></div></div>
                  <div class="skeleton" style="width:52px;height:20px;border-radius:20px;"></div>
                </div>
                <?php endfor; ?>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Top Products -->
      <div class="row mt-4">
        <div class="col-12">
          <div class="card shadow-sm" style="border-radius:16px;">
            <div class="card-body">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="card-title fw-bold mb-0">Top Products</h5>
                <a href="products.php" class="btn btn-sm btn-outline-primary">View All</a>
              </div>
              <div class="row g-3" id="productsList">
                <?php for($i=0;$i<4;$i++): ?>
                <div class="col-lg-3 col-md-6">
                  <div class="d-flex align-items-center gap-3 p-3 border rounded-3">
                    <div class="skeleton" style="width:42px;height:42px;border-radius:50%;flex-shrink:0;"></div>
                    <div class="flex-grow-1"><div class="skeleton mb-1" style="width:75%;height:14px;"></div><div class="skeleton" style="width:50%;height:12px;"></div></div>
                  </div>
                </div>
                <?php endfor; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
    <?php include('components/footer.php'); ?>
  </div>
</div>

<?php include('components/scripts.php'); ?>
<script src="assets/libs/apexcharts/dist/apexcharts.min.js"></script>
<script>
var dashboardChart = null;

// ── Helpers ──────────────────────────────────────────────────────────────────
function numberFmt(n) { return Number(n).toLocaleString(); }
function timeAgo(ts) {
  var diff = Math.floor((Date.now() - new Date(ts).getTime()) / 1000);
  if (diff < 60)    return diff + 's ago';
  if (diff < 3600)  return Math.floor(diff/60) + 'm ago';
  if (diff < 86400) return Math.floor(diff/3600) + 'h ago';
  var d = new Date(ts);
  return d.toLocaleDateString('en-US',{month:'short',day:'numeric'});
}
function escHtml(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Load KPIs ────────────────────────────────────────────────────────────────
function loadKpis() {
  $.getJSON('actions/dashboard_data.php?action=get_kpis', function(d) {
    if (!d.success) return;

    $('#kpi-users').text(numberFmt(d.total_users));
    $('#kpi-subs').text(numberFmt(d.active_subs));
    $('#kpi-products').text(numberFmt(d.total_products));
    $('#kpi-tasks').text(numberFmt(d.open_tasks));

    var gClass = d.sub_growth >= 0 ? 'text-success' : 'text-danger';
    var gIcon  = d.sub_growth >= 0 ? 'ti-arrow-up'  : 'ti-arrow-down';
    $('#kpi-subs-growth').attr('class', gClass)
      .html('<i class="ti ' + gIcon + '"></i> ' + Math.abs(d.sub_growth) + '% vs last month');

    if (d.overdue > 0) {
      $('#kpi-tasks-overdue').attr('class','text-danger')
        .html('<i class="ti ti-alert-circle"></i> ' + d.overdue + ' overdue');
      $('#tasksBadge').text(d.open_tasks).removeClass('d-none');
    } else {
      $('#kpi-tasks-overdue').attr('class','text-success')
        .html('<i class="ti ti-circle-check"></i> None overdue');
    }
  });
}

// ── Load Chart ───────────────────────────────────────────────────────────────
function loadChart() {
  $.getJSON('actions/dashboard_data.php?action=get_chart', function(d) {
    if (!d.success) return;
    if (dashboardChart) dashboardChart.destroy();
    dashboardChart = new ApexCharts(document.querySelector('#subscriptionChart'), {
      chart: { type:'area', height:280, toolbar:{show:false}, foreColor:'#9aa0ac' },
      series: [{ name:'New Subscriptions', data: d.data }],
      xaxis: { categories: d.labels, axisBorder:{show:false}, axisTicks:{show:false} },
      yaxis: { labels:{ offsetX:-10 } },
      stroke: { curve:'smooth', width:2 },
      fill: { type:'gradient', gradient:{ shadeIntensity:1, opacityFrom:.6, opacityTo:.05, stops:[0,80,100] } },
      colors: ['#1f52fa'],
      grid: { borderColor:'rgba(0,0,0,.07)', strokeDashArray:4 },
      tooltip: { theme:'dark' },
      dataLabels: { enabled:false }
    });
    dashboardChart.render();
  });
}

// ── Load Plans ───────────────────────────────────────────────────────────────
function loadPlans() {
  $.getJSON('actions/dashboard_data.php?action=get_plans', function(d) {
    if (!d.success) return;
    var colors = ['bg-primary','bg-success','bg-info','bg-warning','bg-danger','bg-secondary'];
    var total  = d.plans.reduce(function(s,p){ return s + parseInt(p.sub_count); }, 0) || 1;
    var html   = '';
    $.each(d.plans, function(i, p) {
      var pct = Math.round((p.sub_count / total) * 100);
      var col = colors[i % colors.length];
      html += '<div class="mb-3">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
          '<div><h6 class="mb-0 fw-semibold" style="font-size:.88rem;">' + escHtml(p.name) + '</h6>' +
          '<small class="text-muted">' + p.sub_count + ' subscriber' + (p.sub_count!=1?'s':'') + '</small></div>' +
          '<span class="badge bg-light-primary text-primary">₱' + Number(p.price).toFixed(2) + '</span>' +
        '</div>' +
        '<div class="progress" style="height:7px;"><div class="progress-bar ' + col + '" style="width:0%" data-width="' + pct + '%"></div></div>' +
      '</div>';
    });
    $('#plansList').html(html || '<p class="text-muted text-center small py-2">No plans found.</p>');
    setTimeout(function(){
      $('#plansList .progress-bar').each(function(){
        $(this).css('width', $(this).data('width'));
      });
    }, 100);
  });
}

// ── Load Activity ────────────────────────────────────────────────────────────
function loadActivity() {
  $.getJSON('actions/dashboard_data.php?action=get_activity', function(d) {
    if (!d.success) return;
    var icons = {
      'create':  ['bg-light-success','ti-plus','text-success'],
      'update':  ['bg-light-warning','ti-edit','text-warning'],
      'delete':  ['bg-light-danger','ti-trash','text-danger'],
      'login':   ['bg-light-primary','ti-login','text-primary'],
      'restore': ['bg-light-info','ti-restore','text-info']
    };
    if (!d.logs.length) {
      $('#activityList').html('<div class="text-center text-muted py-4"><i class="ti ti-history fs-2 d-block mb-2"></i><small>No recent activity found.</small></div>');
      return;
    }
    var html = '';
    $.each(d.logs, function(i, log) {
      var key = (log.action || '').toLowerCase();
      var ic  = icons[key] || ['bg-light-secondary','ti-activity','text-secondary'];
      var label = (log.action || '').charAt(0).toUpperCase() + (log.action||'').slice(1) +
                  ' ' + (log.entity_type || '').replace(/_/g,' ');
      var summary = (log.summary || '').substring(0, 70);
      if ((log.summary || '').length > 70) summary += '…';
      html += '<div class="d-flex align-items-start gap-3 mb-3">' +
        '<div class="' + ic[0] + ' rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;">' +
          '<i class="ti ' + ic[1] + ' ' + ic[2] + ' fs-6"></i></div>' +
        '<div class="flex-grow-1">' +
          '<p class="mb-0 fw-semibold" style="font-size:.88rem;">' + escHtml(label) + '</p>' +
          '<small class="text-muted">' + escHtml(log.actor) + ' &bull; ' + escHtml(summary) + '</small>' +
        '</div>' +
        '<small class="text-muted text-nowrap">' + timeAgo(log.created_at) + '</small>' +
      '</div>';
    });
    $('#activityList').html(html);
  });
}

// ── Load Task Breakdown ───────────────────────────────────────────────────────
function loadTasks() {
  $.getJSON('actions/dashboard_data.php?action=get_tasks', function(d) {
    if (!d.success) return;
    var items = [
      { label:'Pending',    val:d.pending,     icon:'ti-clock',          cls:'text-warning', bg:'bg-light-warning' },
      { label:'In Progress',val:d.in_progress, icon:'ti-loader',          cls:'text-primary', bg:'bg-light-primary' },
      { label:'Completed',  val:d.completed,   icon:'ti-circle-check',   cls:'text-success', bg:'bg-light-success' },
      { label:'Overdue',    val:d.overdue,     icon:'ti-alert-triangle',  cls:'text-danger',  bg:'bg-light-danger'  },
    ];
    var html = '';
    $.each(items, function(i, t) {
      html += '<div class="d-flex align-items-center gap-3 mb-3">' +
        '<div class="' + t.bg + ' rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px;height:38px;">' +
          '<i class="ti ' + t.icon + ' ' + t.cls + '"></i></div>' +
        '<div class="flex-grow-1"><small class="text-muted">' + t.label + '</small></div>' +
        '<h5 class="mb-0 fw-bold ' + t.cls + '">' + t.val + '</h5>' +
      '</div>';
    });
    $('#taskBreakdown').html(html);
  });
}

// ── Load Recent Users ─────────────────────────────────────────────────────────
function loadUsers() {
  $.getJSON('actions/dashboard_data.php?action=get_users', function(d) {
    if (!d.success) return;
    var statusCls = { active:'bg-light-success text-success', inactive:'bg-light-danger text-danger', pending:'bg-light-warning text-warning' };
    var avatarBgs = ['bg-light-primary text-primary','bg-light-success text-success','bg-light-info text-info','bg-light-warning text-warning','bg-light-danger text-danger'];
    if (!d.users.length) {
      $('#recentUsersList').html('<p class="text-muted small text-center py-3">No users found.</p>');
      return;
    }
    var html = '';
    $.each(d.users, function(i, u) {
      var name     = $.trim((u.first_name||'') + ' ' + (u.last_name||'')) || 'User';
      var initials = ((u.first_name||'U').charAt(0) + (u.last_name||'').charAt(0)).toUpperCase();
      var stCls    = statusCls[(u.status||'inactive').toLowerCase()] || 'bg-light-secondary text-secondary';
      var avatarHtml = '<div class="avatar-initials ' + avatarBgs[i % avatarBgs.length] + '">' + initials + '</div>';
      html += '<div class="d-flex align-items-center gap-2 mb-3">' +
        avatarHtml +
        '<div class="flex-grow-1 overflow-hidden">' +
          '<h6 class="mb-0 fw-semibold text-truncate" style="font-size:.88rem;">' + escHtml(name) + '</h6>' +
          '<small class="text-muted text-truncate d-block">' + escHtml(u.email||'') + '</small>' +
        '</div>' +
        '<span class="badge ' + stCls + ' stat-badge">' + escHtml(u.status||'') + '</span>' +
      '</div>';
    });
    $('#recentUsersList').html(html);
  });
}

// ── Load Products ─────────────────────────────────────────────────────────────
function loadProducts() {
  $.getJSON('actions/dashboard_data.php?action=get_products', function(d) {
    if (!d.success) return;
    var prodColors = [
      ['bg-light-primary','text-primary','ti-layout'],
      ['bg-light-success','text-success','ti-chart-bar'],
      ['bg-light-info','text-info','ti-settings'],
      ['bg-light-warning','text-warning','ti-file-text']
    ];
    if (!d.products.length) {
      $('#productsList').html('<div class="col-12 text-muted text-center py-3">No products found.</div>');
      return;
    }
    var html = '';
    $.each(d.products, function(i, p) {
      var pc = prodColors[i % prodColors.length];
      html += '<div class="col-lg-3 col-md-6">' +
        '<div class="d-flex align-items-center gap-3 p-3 border rounded-3">' +
          '<div class="' + pc[0] + ' rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;">' +
            '<i class="ti ' + pc[2] + ' ' + pc[1] + ' fs-5"></i></div>' +
          '<div class="overflow-hidden">' +
            '<h6 class="mb-0 fw-semibold text-truncate" style="font-size:.88rem;">' + escHtml(p.name) + '</h6>' +
            '<small class="text-muted">₱' + Number(p.price).toFixed(2) + '</small>' +
          '</div>' +
        '</div>' +
      '</div>';
    });
    $('#productsList').html(html);
  });
}

// ── Init ──────────────────────────────────────────────────────────────────────
$(function() {
  loadKpis();
  loadChart();
  loadPlans();
  loadActivity();
  loadTasks();
  loadUsers();
  loadProducts();
});
</script>
</body>
</html>