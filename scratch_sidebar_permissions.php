<?php
$file = 'admin/components/sidebar.php';
$content = file_get_contents($file);

$mappings = [
    'platforms.php' => 'platform.view',
    'affiliate-links.php' => 'affiliate_links.view',
    'products.php' => 'products.view',
    'creators.php' => 'creators.view',
    'commissions.php' => 'commissions.view',
    'payouts.php' => 'payouts.view',
    'reports.php' => 'reports.view',
    'pages.php' => 'pages.view',
    'services.php' => 'services.view',
    'projects.php' => 'projects.view',
    'blog.php' => 'blog.view',
    'categories.php' => 'categories.view',
    'media-library.php' => 'media.view',
    'tech-stack.php' => 'tech_stack.view',
    'success-stories.php' => 'success_stories.view',
    'team.php' => 'team.view',
    'vision.php' => 'vision_mission.view',
    'leads.php' => 'leads.view',
    'active-clients.php' => 'clients.view',
    'requests.php' => 'requests.view',
    'messages.php' => 'messages.view',
    'orders.php' => 'orders.view',
    'tasks.php' => 'tasks.view',
    'milestones.php' => 'milestones.view',
    'files.php' => 'files.view',
    'quotations.php' => 'quotations.view',
    'invoices.php' => 'invoices.view',
    'payments.php' => 'payments.view',
    'subscriptions.php' => 'subscriptions.view',
    'subscription-plans.php' => 'plans.view',
    'analytics.php' => 'analytics.view',
    'client-reports.php' => 'client_reports.view',
    'sales-reports.php' => 'sales_reports.view',
    'users-roles.php' => 'permission.manage',
    'departments.php' => 'departments.view',
    'settings.php' => 'settings.view',
    'security.php' => 'security.view',
    'integrations.php' => 'integrations.view',
    'backups.php' => 'backups.view',
    'audit-logs.php' => 'audit_logs.view'
];

foreach ($mappings as $link => $slug) {
    // Correcting regex by using .*? with /is modifiers
    $pattern = '/<li class="sidebar-item"(>.*?href="' . preg_quote($link, '/') . '")/is';
    $replacement = '<li class="sidebar-item <?php echo !hasPermission(\'' . $slug . '\') ? \'d-none\' : \'\'; ?>" data-permission="' . $slug . '"$1';
    $content = preg_replace($pattern, $replacement, $content);
}

// Special case for dashboard
$dashboardLink = 'index.php';
$dashboardSlug = 'dashboard.view';
$pattern = '/<li class="sidebar-item"(>.*?href="' . preg_quote($dashboardLink, '/') . '")/is';
$replacement = '<li class="sidebar-item <?php echo !hasPermission(\'' . $dashboardSlug . '\') ? \'d-none\' : \'\'; ?>" data-permission="' . $dashboardSlug . '"$1';
$content = preg_replace($pattern, $replacement, $content);

file_put_contents($file, $content);
echo "Sidebar rewritten properly.\n";
