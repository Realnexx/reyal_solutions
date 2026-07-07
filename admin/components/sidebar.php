<?php
include_once '../core/helpers/functions.php';
?>
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="index.php" class="text-nowrap logo-img ms-3 mt-3">
                <img src="<?php echo '../' . getSetting('site_logo', 'assets/images/logos/reyal.jpg'); ?>" width="180"
                    alt="Logo" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap <?php echo !hasPermission('dashboard.view') ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('dashboard.view') ? 'd-none' : ''; ?>"
                    data-permission="dashboard.view">
                    <a class="sidebar-link <?php echo isActiveLink('index.php'); ?>" href="index.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-home"></i>
                        </span>
                        <span class="hide-menu"> Dashboard</span>
                    </a>
                </li>


                <?php
                $affiliatePages = ['platforms.php', 'affiliate-links.php', 'products.php', 'creators.php', 'commissions.php', 'payouts.php', 'reports.php'];
                $isAffiliatePage = in_array(basename($_SERVER['PHP_SELF']), $affiliatePages);
                $affiliatePerms = hasPermission('platform.view') || hasPermission('affiliate_links.view') || hasPermission('products.view') || hasPermission('creators.view') || hasPermission('commissions.view') || hasPermission('payouts.view') || hasPermission('reports.view');
                ?>


                <!-- Affiliate Marketing parent with collapsible sub-menu -->
                <li class="sidebar-item <?php echo !$affiliatePerms ? 'd-none' : ''; ?>">
                    <a class="sidebar-link <?php echo $isAffiliatePage ? 'active' : ''; ?>"
                       href="javascript:void(0)"
                       id="affiliateToggle"
                       onclick="toggleSubmenu(this, 'affiliateSubmenu')">
                        <span>
                            <i class="ti ti-affiliate"></i>
                        </span>
                        <span class="hide-menu d-flex align-items-center justify-content-between w-100">
                            Affiliate Marketing
                            <i class="ti ti-chevron-down ms-auto affiliate-chevron"
                               style="font-size:13px; transition:transform 0.25s ease; <?php echo $isAffiliatePage ? 'transform:rotate(180deg);' : ''; ?>"></i>
                        </span>
                    </a>
                    <ul id="affiliateSubmenu"
                        style="list-style:none; padding-left:16px; overflow:hidden; max-height:<?php echo $isAffiliatePage ? '500px' : '0'; ?>; transition:max-height 0.3s ease;">

                        <?php if (hasPermission('platform.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('platforms.php'); ?>" href="platforms.php">
                                    <span><i class="ti ti-shopping-cart"></i></span>
                                    <span class="hide-menu">Platforms</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (hasPermission('affiliate_links.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('affiliate-links.php'); ?>"
                                    href="affiliate-links.php">
                                    <span><i class="ti ti-link"></i></span>
                                    <span class="hide-menu">Affiliate Links</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (hasPermission('products.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('products.php'); ?>" href="products.php">
                                    <span><i class="ti ti-package"></i></span>
                                    <span class="hide-menu">Products</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (hasPermission('creators.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('creators.php'); ?>" href="creators.php">
                                    <span><i class="ti ti-users"></i></span>
                                    <span class="hide-menu">Creators</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (hasPermission('commissions.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('commissions.php'); ?>"
                                    href="commissions.php">
                                    <span><i class="ti ti-currency-dollar"></i></span>
                                    <span class="hide-menu">Commissions</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (hasPermission('payouts.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('payouts.php'); ?>" href="payouts.php">
                                    <span><i class="ti ti-wallet"></i></span>
                                    <span class="hide-menu">Payouts</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (hasPermission('reports.view')): ?>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?php echo isActiveLink('reports.php'); ?>" href="reports.php">
                                    <span><i class="ti ti-chart-bar"></i></span>
                                    <span class="hide-menu">Reports &amp; Analytics</span>
                                </a>
                            </li>
                        <?php endif; ?>

                    </ul>
                </li>


                <!-- RETAIL Section -->
                <li class="nav-small-cap <?php echo !hasPermission('inventory.view') ? 'd-none' : ''; ?>"
                    data-permission="inventory.view">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">RETAIL</span>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('inventory.view') ? 'd-none' : ''; ?>"
                    data-permission="inventory.view">
                    <a class="sidebar-link <?php echo isActiveLink('inventory.php'); ?>" href="inventory.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-building-store"></i>
                        </span>
                        <span class="hide-menu"> Inventory</span>
                    </a>
                </li>
                <?php
                $corePages = ['pages.php', 'services.php', 'projects.php', 'media-library.php'];
                $isCoreActive = in_array(basename($_SERVER['PHP_SELF']), $corePages);
                $corePerms = hasPermission('pages.view') || hasPermission('services.view') || hasPermission('projects.view') || hasPermission('media.view');

                $blogPages = ['blog.php', 'categories.php'];
                $isBlogActive = in_array(basename($_SERVER['PHP_SELF']), $blogPages);
                $blogPerms = hasPermission('blog.view') || hasPermission('categories.view');

                $companyPages = ['tech-stack.php', 'success-stories.php', 'team.php', 'vision.php'];
                $isCompanyActive = in_array(basename($_SERVER['PHP_SELF']), $companyPages);
                $companyPerms = hasPermission('tech_stack.view') || hasPermission('success_stories.view') || hasPermission('team.view') || hasPermission('vision_mission.view');

                $contentSectionPerms = $corePerms || $blogPerms || $companyPerms;
                ?>
                <li class="nav-small-cap <?php echo !$contentSectionPerms ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">CONTENT</span>
                </li>

                <!-- Submenu 1: Core Pages -->
                <li class="sidebar-item <?php echo !$corePerms ? 'd-none' : ''; ?>">
                    <a class="sidebar-link <?php echo $isCoreActive ? 'active' : ''; ?>"
                       href="javascript:void(0)"
                       onclick="toggleSubmenu(this, 'coreSubmenu')">
                        <span>
                            <i class="ti ti-layout-grid"></i>
                        </span>
                        <span class="hide-menu d-flex align-items-center justify-content-between w-100">
                            Core Pages
                            <i class="ti ti-chevron-down ms-auto submenu-chevron"
                               style="font-size:13px; transition:transform 0.25s ease; <?php echo $isCoreActive ? 'transform:rotate(180deg);' : ''; ?>"></i>
                        </span>
                    </a>
                    <ul id="coreSubmenu"
                        style="list-style:none; padding-left:16px; overflow:hidden; max-height:<?php echo $isCoreActive ? '500px' : '0'; ?>; transition:max-height 0.3s ease;">
                        <?php if (hasPermission('pages.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('pages.php'); ?>" href="pages.php">
                                <span><i class="ti ti-file-text"></i></span>
                                <span class="hide-menu">Pages <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('services.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('services.php'); ?>" href="services.php">
                                <span><i class="ti ti-server"></i></span>
                                <span class="hide-menu">Services <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('projects.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('projects.php'); ?>" href="projects.php">
                                <span><i class="ti ti-layout"></i></span>
                                <span class="hide-menu">Projects <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('media.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('media-library.php'); ?>" href="media-library.php">
                                <span><i class="ti ti-photo"></i></span>
                                <span class="hide-menu">Media Library <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- Submenu 2: Blog & Categories -->
                <li class="sidebar-item <?php echo !$blogPerms ? 'd-none' : ''; ?>">
                    <a class="sidebar-link <?php echo $isBlogActive ? 'active' : ''; ?>"
                       href="javascript:void(0)"
                       onclick="toggleSubmenu(this, 'blogSubmenu')">
                        <span>
                            <i class="ti ti-news"></i>
                        </span>
                        <span class="hide-menu d-flex align-items-center justify-content-between w-100">
                            Blog &amp; Categories
                            <i class="ti ti-chevron-down ms-auto submenu-chevron"
                               style="font-size:13px; transition:transform 0.25s ease; <?php echo $isBlogActive ? 'transform:rotate(180deg);' : ''; ?>"></i>
                        </span>
                    </a>
                    <ul id="blogSubmenu"
                        style="list-style:none; padding-left:16px; overflow:hidden; max-height:<?php echo $isBlogActive ? '500px' : '0'; ?>; transition:max-height 0.3s ease;">
                        <?php if (hasPermission('blog.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('blog.php'); ?>" href="blog.php">
                                <span><i class="ti ti-news"></i></span>
                                <span class="hide-menu">Blog</span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('categories.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('categories.php'); ?>" href="categories.php">
                                <span><i class="ti ti-tags"></i></span>
                                <span class="hide-menu">Categories <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- Submenu 3: Company Profile -->
                <li class="sidebar-item <?php echo !$companyPerms ? 'd-none' : ''; ?>">
                    <a class="sidebar-link <?php echo $isCompanyActive ? 'active' : ''; ?>"
                       href="javascript:void(0)"
                       onclick="toggleSubmenu(this, 'companySubmenu')">
                        <span>
                            <i class="ti ti-building"></i>
                        </span>
                        <span class="hide-menu d-flex align-items-center justify-content-between w-100">
                            Company Profile
                            <i class="ti ti-chevron-down ms-auto submenu-chevron"
                               style="font-size:13px; transition:transform 0.25s ease; <?php echo $isCompanyActive ? 'transform:rotate(180deg);' : ''; ?>"></i>
                        </span>
                    </a>
                    <ul id="companySubmenu"
                        style="list-style:none; padding-left:16px; overflow:hidden; max-height:<?php echo $isCompanyActive ? '500px' : '0'; ?>; transition:max-height 0.3s ease;">
                        <?php if (hasPermission('tech_stack.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('tech-stack.php'); ?>" href="tech-stack.php">
                                <span><i class="ti ti-cpu"></i></span>
                                <span class="hide-menu">Tech Stack <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('success_stories.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('success-stories.php'); ?>" href="success-stories.php">
                                <span><i class="ti ti-award"></i></span>
                                <span class="hide-menu">Success Stories <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('team.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('team.php'); ?>" href="team.php">
                                <span><i class="ti ti-users"></i></span>
                                <span class="hide-menu">Team <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php if (hasPermission('vision_mission.view')): ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link <?php echo isActiveLink('vision.php'); ?>" href="vision.php">
                                <span><i class="ti ti-target"></i></span>
                                <span class="hide-menu">Vision &amp; Mission <i class="ti ti-check text-success"></i></span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>

                <li
                    class="nav-small-cap <?php echo !hasPermission('leads.view') || !hasPermission('clients.view') || !hasPermission('requests.view') || !hasPermission('messages.view') || !hasPermission('orders.view') || !hasPermission('tasks.view') || !hasPermission('milestones.view') || !hasPermission('files.view') || !hasPermission('quotations.view') ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">CUSTOMERS</span>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('leads.view') ? 'd-none' : ''; ?>"
                    data-permission="leads.view">
                    <a class="sidebar-link <?php echo isActiveLink('leads.php'); ?>" href="leads.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-user-plus"></i>
                        </span>
                        <span class="hide-menu">Leads </span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('clients.view') ? 'd-none' : ''; ?>"
                    data-permission="clients.view">
                    <a class="sidebar-link <?php echo isActiveLink('active-clients.php'); ?>" href="active-clients.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-user-check"></i>
                        </span>
                        <span class="hide-menu">Active Clients</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('requests.view') ? 'd-none' : ''; ?>"
                    data-permission="requests.view">
                    <a class="sidebar-link <?php echo isActiveLink('requests.php'); ?>" href="requests.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-message"></i>
                        </span>
                        <span class="hide-menu">Requests</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('messages.view') ? 'd-none' : ''; ?>"
                    data-permission="messages.view">
                    <a class="sidebar-link <?php echo isActiveLink('messages.php'); ?>" href="messages.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-messages"></i>
                        </span>
                        <span class="hide-menu">Messages</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('orders.view') ? 'd-none' : ''; ?>"
                    data-permission="orders.view">
                    <a class="sidebar-link <?php echo isActiveLink('orders.php'); ?>" href="orders.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-shopping-cart"></i>
                        </span>
                        <span class="hide-menu">Orders</span>
                    </a>
                </li>

                <li
                    class="nav-small-cap <?php echo !hasPermission('tasks.view') || !hasPermission('milestones.view') || !hasPermission('files.view') || !hasPermission('quotations.view') ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">WORK</span>
                </li>

                <li class="sidebar-item <?php echo !hasPermission('tasks.view') ? 'd-none' : ''; ?>"
                    data-permission="tasks.view">
                    <a class="sidebar-link <?php echo isActiveLink('tasks.php'); ?>" href="tasks.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-list-check"></i>
                        </span>
                        <span class="hide-menu">Tasks <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('milestones.view') ? 'd-none' : ''; ?>"
                    data-permission="milestones.view">
                    <a class="sidebar-link <?php echo isActiveLink('milestones.php'); ?>" href="milestones.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-flag"></i>
                        </span>
                        <span class="hide-menu">Milestones <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('files.view') ? 'd-none' : ''; ?>"
                    data-permission="files.view">
                    <a class="sidebar-link <?php echo isActiveLink('files.php'); ?>" href="files.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-folder"></i>
                        </span>
                        <span class="hide-menu">Files</span>
                    </a>
                </li>

                <li
                    class="nav-small-cap <?php echo !hasPermission('quotations.view') || !hasPermission('invoices.view') || !hasPermission('payments.view') || !hasPermission('subscriptions.view') || !hasPermission('plans.view') ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">REVENUE</span>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('quotations.view') ? 'd-none' : ''; ?>"
                    data-permission="quotations.view">
                    <a class="sidebar-link <?php echo isActiveLink('quotations.php'); ?>" href="quotations.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-file-dollar"></i>
                        </span>
                        <span class="hide-menu">Quotations</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('invoices.view') ? 'd-none' : ''; ?>"
                    data-permission="invoices.view">
                    <a class="sidebar-link <?php echo isActiveLink('invoices.php'); ?>" href="invoices.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-receipt"></i>
                        </span>
                        <span class="hide-menu">Invoices</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('payments.view') ? 'd-none' : ''; ?>"
                    data-permission="payments.view">
                    <a class="sidebar-link <?php echo isActiveLink('payments.php'); ?>" href="payments.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-cash"></i>
                        </span>
                        <span class="hide-menu">Payments</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('subscriptions.view') ? 'd-none' : ''; ?>"
                    data-permission="subscriptions.view">
                    <a class="sidebar-link <?php echo isActiveLink('subscriptions.php'); ?>" href="subscriptions.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-repeat"></i>
                        </span>
                        <span class="hide-menu">Subscriptions <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('plans.view') ? 'd-none' : ''; ?>"
                    data-permission="plans.view">
                    <a class="sidebar-link <?php echo isActiveLink('subscription-plans.php'); ?>"
                        href="subscription-plans.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-credit-card"></i>
                        </span>
                        <span class="hide-menu">Subscription Plans <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>

                <li
                    class="nav-small-cap <?php echo !hasPermission('analytics.view') || !hasPermission('client_reports.view') || !hasPermission('sales_reports.view') ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">ANALYTICS</span>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('analytics.view') ? 'd-none' : ''; ?>"
                    data-permission="analytics.view">
                    <a class="sidebar-link <?php echo isActiveLink('analytics.php'); ?>" href="analytics.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-chart-line"></i>
                        </span>
                        <span class="hide-menu">Analytics</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('client_reports.view') ? 'd-none' : ''; ?>"
                    data-permission="client_reports.view">
                    <a class="sidebar-link <?php echo isActiveLink('client-reports.php'); ?>" href="client-reports.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-user-circle"></i>
                        </span>
                        <span class="hide-menu">Client Reports</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('sales_reports.view') ? 'd-none' : ''; ?>"
                    data-permission="sales_reports.view">
                    <a class="sidebar-link <?php echo isActiveLink('sales-reports.php'); ?>" href="sales-reports.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-chart-pie"></i>
                        </span>
                        <span class="hide-menu">Sales Reports</span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('accomplishments.view') ? 'd-none' : ''; ?>"
                    data-permission="accomplishments.view">
                    <a class="sidebar-link <?php echo isActiveLink('accomplishments.php'); ?>"
                        href="accomplishments.php" aria-expanded="false">
                        <span>
                            <i class="ti ti-report"></i>
                        </span>
                        <span class="hide-menu">Accomplishment Reports <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>

                <li
                    class="nav-small-cap <?php echo !hasPermission('user.view') || !hasPermission('role.view') ? 'd-none' : ''; ?>">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">ADMIN</span>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('user.view') || !hasPermission('role.view') ? 'd-none' : ''; ?>"
                    data-permission="user.view">
                    <a class="sidebar-link <?php echo isActiveLink('users-roles.php'); ?>" href="users-roles.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-user-plus"></i>
                        </span>
                        <span class="hide-menu">Users & Roles <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('department.view') ? 'd-none' : ''; ?>"
                    data-permission="department.view">
                    <a class="sidebar-link <?php echo isActiveLink('departments.php'); ?>" href="departments.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-building"></i>
                        </span>
                        <span class="hide-menu">Departments <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('settings.view') ? 'd-none' : ''; ?>"
                    data-permission="settings.view">
                    <a class="sidebar-link <?php echo isActiveLink('settings.php'); ?>" href="settings.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-settings"></i>
                        </span>
                        <span class="hide-menu">Settings <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('security.view') ? 'd-none' : ''; ?>"
                    data-permission="security.view">
                    <a class="sidebar-link <?php echo isActiveLink('security.php'); ?>" href="security.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-shield-lock"></i>
                        </span>
                        <span class="hide-menu">Security <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('integrations.view') ? 'd-none' : ''; ?>"
                    data-permission="integrations.view">
                    <a class="sidebar-link <?php echo isActiveLink('integrations.php'); ?>" href="integrations.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-plug"></i>
                        </span>
                        <span class="hide-menu">Integrations <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('backups.view') ? 'd-none' : ''; ?>"
                    data-permission="backups.view">
                    <a class="sidebar-link <?php echo isActiveLink('backups.php'); ?>" href="backups.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-database"></i>
                        </span>
                        <span class="hide-menu">Backups <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>
                <li class="sidebar-item <?php echo !hasPermission('audit_logs.view') ? 'd-none' : ''; ?>"
                    data-permission="audit_logs.view">
                    <a class="sidebar-link <?php echo isActiveLink('audit-logs.php'); ?>" href="audit-logs.php"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-clipboard-list"></i>
                        </span>
                        <span class="hide-menu">Audit Logs <i class="ti ti-check text-success"></i></span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">USER</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-logout"></i>
                        </span>
                        <span class="hide-menu">Logout</span>
                    </a>
                </li>


            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
<script>
    // ── Generic Sidebar dropdown toggle (avoids theme conflicts) ─────────────
    function toggleSubmenu(link, submenuId) {
        var submenu = document.getElementById(submenuId);
        if (!submenu) return;
        
        // Find the chevron inside this link (using either class .affiliate-chevron or .submenu-chevron)
        var chevron = link.querySelector('.affiliate-chevron, .submenu-chevron');

        var isOpen = submenu.style.maxHeight && submenu.style.maxHeight !== '0px' && submenu.style.maxHeight !== '0';

        if (isOpen) {
            submenu.style.maxHeight = '0';
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        } else {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        }
    }

    function scrollToActiveLink() {
        // Find the active sidebar link
        const activeLink = document.querySelector('.sidebar-link.active');

        if (activeLink) {
            // Get the sidebar navigation container
            const sidebarNav = document.querySelector('.sidebar-nav');

            if (sidebarNav) {
                // Check if SimpleBar is initialized
                if (sidebarNav.SimpleBar && sidebarNav.SimpleBar.getScrollElement) {
                    // Get the SimpleBar scroll element
                    const scrollElement = sidebarNav.SimpleBar.getScrollElement();
                    if (scrollElement) {
                        // Calculate the position where the active link should be in the view
                        const activeLinkTop = activeLink.offsetTop;
                        const activeLinkHeight = activeLink.offsetHeight;
                        const sidebarHeight = scrollElement.clientHeight;

                        // Calculate the target scroll position to center the active link
                        let targetScrollTop = activeLinkTop - (sidebarHeight / 2) + (activeLinkHeight / 2);

                        // Ensure the target scroll position is within valid bounds
                        targetScrollTop = Math.max(0, Math.min(targetScrollTop, scrollElement.scrollHeight - sidebarHeight));

                        // Scroll to the active link
                        scrollElement.scrollTo({
                            top: targetScrollTop,
                            behavior: 'smooth'
                        });

                        console.log('Scrolled to active link using SimpleBar');
                    }
                } else {
                    // Fallback for regular scroll
                    const activeLinkOffsetTop = activeLink.offsetTop;
                    const activeLinkHeight = activeLink.offsetHeight;
                    const sidebarHeight = sidebarNav.clientHeight;

                    // Calculate the target scroll position to center the active link
                    let targetScrollTop = activeLinkOffsetTop - (sidebarHeight / 2) + (activeLinkHeight / 2);

                    // Ensure the target scroll position is within valid bounds
                    targetScrollTop = Math.max(0, Math.min(targetScrollTop, sidebarNav.scrollHeight - sidebarHeight));

                    // Scroll to the active link
                    sidebarNav.scrollTo({
                        top: targetScrollTop,
                        behavior: 'smooth'
                    });

                    console.log('Scrolled to active link using regular scroll');
                }
            }
        }
    }

    // Method 1: Wait for DOM content to load
    document.addEventListener('DOMContentLoaded', function () {
        // Try immediately
        scrollToActiveLink();

        // Then wait for SimpleBar to initialize
        setTimeout(function () {
            scrollToActiveLink();
        }, 500);

        // Try again after more time
        setTimeout(function () {
            scrollToActiveLink();
        }, 1000);
    });

    // Method 2: Wait for window load (all resources loaded)
    window.addEventListener('load', function () {
        setTimeout(function () {
            scrollToActiveLink();
        }, 100);
    });

    // Method 3: Use MutationObserver to detect when SimpleBar is fully initialized
    const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'data-simplebar') {
                setTimeout(function () {
                    scrollToActiveLink();
                }, 100);
            }
        });
    });

    const sidebarNav = document.querySelector('.sidebar-nav');
    if (sidebarNav) {
        observer.observe(sidebarNav, {
            attributes: true,
            attributeFilter: ['data-simplebar']
        });
    }
</script>



<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to logout? You will need to login again to access the system.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
                <a href="logout.php" class="btn btn-primary">Logout</a>
            </div>
        </div>
    </div>
</div>