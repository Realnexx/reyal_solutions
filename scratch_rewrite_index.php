<?php
$file = 'admin/index.php';
$content = file_get_contents($file);

function wrapPermission(&$content, $startComment, $permissionSlug) {
    // We expect the opening div of the card/section right after the comment
    // So we replace the start comment with start comment + permission check
    $search = $startComment;
    
    // For sections we just wrap them. Since we don't know the exact end, we'll replace the exact start line and end div manually.
    // Instead of regex, I will do simple string replacement.
}

// I will do standard str_replace
// 1. Stats Row
$content = str_replace(
    '<!-- Stats Row -->',
    '<!-- Stats Row -->'."\n".'<?php if (hasPermission(\'dashboard.view_kpi\')): ?>',
    $content
);
$content = str_replace(
    '<!-- Main Content Row -->',
    '<?php endif; ?>'."\n".'        <!-- Main Content Row -->',
    $content
);

// 2. Revenue Chart
$content = str_replace(
    '<?php if (hasPermission(\'project.view\')): // Example permission check implemented at the dashboard ?>',
    '<?php if (hasPermission(\'dashboard.view_analytics\')): ?>',
    $content
);

// 3. Recent Activity
$content = str_replace(
    '<!-- Recent Activity -->',
    '<!-- Recent Activity -->'."\n".'<?php if (hasPermission(\'dashboard.view_activity\')): ?>',
    $content
);
$content = str_replace(
    '<div class="col-lg-4">',
    '<?php endif; ?>'."\n".'          <div class="col-lg-4">',
    $content
);

// 4. Subscriptions by Plan
$content = str_replace(
    '<!-- Subscriptions by Plan -->',
    '<!-- Subscriptions by Plan -->'."\n".'<?php if (hasPermission(\'dashboard.view_subscriptions\')): ?>',
    $content
);
$content = str_replace(
    '<!-- Quick Actions -->',
    '<?php endif; ?>'."\n".'            <!-- Quick Actions -->',
    $content
);

// 5. Quick Actions
$content = str_replace(
    '<!-- Quick Actions -->',
    '<!-- Quick Actions -->'."\n".'<?php if (hasPermission(\'dashboard.quick_actions\')): ?>',
    $content
);
$content = str_replace(
    '<!-- Recent Customers -->',
    '<?php endif; ?>'."\n".'            <!-- Recent Customers -->',
    $content
);

// 6. Recent Customers
$content = str_replace(
    '<!-- Recent Customers -->',
    '<!-- Recent Customers -->'."\n".'<?php if (hasPermission(\'dashboard.view_customers\')): ?>',
    $content
);
$content = str_replace(
    '<!-- Additional Dashboard Elements -->',
    '<?php endif; ?>'."\n".'        <!-- Additional Dashboard Elements -->',
    $content
);

// 7. Top Performing Products
$content = str_replace(
    '<!-- Top Performing Products -->',
    '<!-- Top Performing Products -->'."\n".'<?php if (hasPermission(\'dashboard.view_products\')): ?>',
    $content
);
$content = str_replace(
    '<!-- System Status -->',
    '<?php endif; ?>'."\n".'          <!-- System Status -->',
    $content
);

// 8. System Status
$content = str_replace(
    '<!-- System Status -->',
    '<!-- System Status -->'."\n".'<?php if (hasPermission(\'dashboard.view_system_status\')): ?>',
    $content
);
$content = str_replace(
    '<!-- Support Tickets -->',
    '<?php endif; ?>'."\n".'          <!-- Support Tickets -->',
    $content
);

// 9. Support Tickets
$content = str_replace(
    '<!-- Support Tickets -->',
    '<!-- Support Tickets -->'."\n".'<?php if (hasPermission(\'dashboard.view_tickets\')): ?>',
    $content
);
$content = str_replace(
    '<!-- Feature Announcements Row -->',
    '<?php endif; ?>'."\n".'        <!-- Feature Announcements Row -->',
    $content
);

// 10. Feature Announcements Row
$content = str_replace(
    '<!-- Feature Announcements Row -->',
    '<!-- Feature Announcements Row -->'."\n".'<?php if (hasPermission(\'dashboard.view_announcements\')): ?>',
    $content
);
$content = str_replace(
    '<?php include(\'components/footer.php\'); ?>',
    '<?php endif; ?>'."\n".'       <?php include(\'components/footer.php\'); ?>',
    $content
);

file_put_contents($file, $content);
echo "Rewritten index.php\n";
