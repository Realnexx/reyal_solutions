<?php
// Determine active page for nav link highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Fetch avatar_path if not already loaded by the parent page
if (!isset($userData) || !array_key_exists('avatar_path', $userData)) {
    $headerConn = getDBConnection();
    $hStmt = $headerConn->prepare("SELECT avatar_path FROM users WHERE id = ? LIMIT 1");
    $hStmt->bind_param("i", $_SESSION['user_id']);
    $hStmt->execute();
    $hResult = $hStmt->get_result()->fetch_assoc();
    $hStmt->close();
    $headerConn->close();
    if (!isset($userData)) $userData = [];
    $userData['avatar_path'] = $hResult['avatar_path'] ?? '';
}
?>
<style>
    /* =============================================
       Client Portal Navbar
    ============================================= */
    .portal-navbar {
        background-color: #ffffff;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        padding: 0;
        position: sticky;
        top: 0;
        z-index: 1050;
        box-shadow: 0 1px 8px rgba(15, 23, 42, 0.04);
    }

    .portal-navbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 24px;
        gap: 16px;
    }

    .portal-brand img {
        height: 44px;
        object-fit: contain;
    }

    /* ---- Hamburger Button ---- */
    .portal-hamburger {
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 4px;
        border-radius: 10px;
        transition: background 0.2s ease;
        position: relative;
    }

    .portal-hamburger:hover {
        background: #f1f5f9;
    }

    .portal-hamburger .bar {
        display: block;
        width: 22px;
        height: 2px;
        background-color: #0f172a;
        border-radius: 4px;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                    opacity 0.3s ease,
                    width 0.3s ease;
        transform-origin: center;
    }

    .portal-hamburger .bar + .bar {
        margin-top: 5px;
    }

    /* X state */
    .portal-hamburger.is-open .bar:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }

    .portal-hamburger.is-open .bar:nth-child(2) {
        opacity: 0;
        width: 0;
    }

    .portal-hamburger.is-open .bar:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }

    /* ---- Desktop Right Side ---- */
    .portal-nav-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .portal-user-info {
        text-align: right;
    }

    .portal-user-info h6 {
        font-size: 0.875rem;
        font-weight: 700;
        margin-bottom: 0;
        color: #0f172a;
        line-height: 1.3;
    }

    .portal-user-info span {
        font-size: 0.72rem;
        color: #64748b;
    }

    .portal-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0f62fe 0%, #7c3aed 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(15, 98, 254, 0.2);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .portal-avatar:hover {
        box-shadow: 0 6px 20px rgba(15, 98, 254, 0.3);
        transform: scale(1.05);
    }

    /* ---- Mobile Collapsible Menu ---- */
    .portal-mobile-nav {
        display: none;
        flex-direction: column;
        border-top: 1px solid rgba(15, 23, 42, 0.07);
        padding: 12px 16px 16px;
        gap: 4px;
        background: #ffffff;
        /* Animate open/close */
        overflow: hidden;
        max-height: 0;
        opacity: 0;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                    opacity 0.25s ease,
                    padding 0.3s ease;
        padding-top: 0;
        padding-bottom: 0;
    }

    .portal-mobile-nav.is-open {
        max-height: 400px;
        opacity: 1;
        padding: 12px 16px 16px;
    }

    .portal-mobile-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 10px;
        color: #374151;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .portal-mobile-nav-link i {
        font-size: 0.95rem;
        width: 18px;
        text-align: center;
        color: #64748b;
        transition: color 0.2s ease;
    }

    .portal-mobile-nav-link:hover,
    .portal-mobile-nav-link.active {
        background: #eff6ff;
        color: #0f62fe;
    }

    .portal-mobile-nav-link:hover i,
    .portal-mobile-nav-link.active i {
        color: #0f62fe;
    }

    .portal-mobile-nav-link.text-danger {
        color: #dc2626 !important;
    }

    .portal-mobile-nav-link.text-danger i {
        color: #dc2626 !important;
    }

    .portal-mobile-nav-link.text-danger:hover {
        background: #fef2f2;
        color: #dc2626 !important;
    }

    .portal-mobile-divider {
        height: 1px;
        background: rgba(15, 23, 42, 0.07);
        margin: 6px 0;
    }

    /* ---- Responsive Breakpoint ---- */
    @media (max-width: 767.98px) {
        .portal-hamburger {
            display: flex;
        }

        .portal-nav-right .portal-user-info {
            display: none;
        }

        .portal-mobile-nav {
            display: flex;
        }
    }
</style>

<nav class="portal-navbar" id="portalNavbar">
    <div class="portal-navbar-inner">
        <!-- Brand Logo -->
        <a class="portal-brand" href="client-dashboard.php">
            <img src="<?= htmlspecialchars($logoPath) ?>" alt="<?= htmlspecialchars($siteName) ?> Logo">
        </a>

        <!-- Desktop Right: User Info + Avatar Dropdown -->
        <div class="portal-nav-right">
            <!-- User name/company (desktop only) -->
            <div class="portal-user-info d-none d-md-block">
                <h6><?= htmlspecialchars($displayName) ?></h6>
                <span><?= htmlspecialchars($companyName) ?></span>
            </div>

            <!-- Avatar Dropdown -->
            <div class="dropdown d-none d-md-flex align-items-center">
                <div class="portal-avatar" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false"
                    data-bs-offset="0,8" style="overflow:hidden; padding:0;">
                    <?php if (!empty($userData['avatar_path'])): ?>
                        <img src="../<?= htmlspecialchars($userData['avatar_path']) ?>"
                            alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                    <?php else: ?>
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 mt-0 p-0 overflow-hidden"
                    aria-labelledby="dropdownUser"
                    style="min-width: 240px; border-radius: 16px; box-shadow: 0 8px 32px rgba(15,23,42,0.12), 0 2px 8px rgba(15,23,42,0.06);">

                    <!-- Header / Identity -->
                    <li>
                        <div class="d-flex align-items-center gap-3 px-4 py-3"
                            style="background: linear-gradient(135deg, #0f62fe 0%, #7c3aed 100%);">
                            <?php if (!empty($userData['avatar_path'])): ?>
                                <img src="../<?= htmlspecialchars($userData['avatar_path']) ?>"
                                    alt="Avatar"
                                    class="rounded-circle flex-shrink-0"
                                    style="width:44px;height:44px;object-fit:cover;border:2px solid rgba(255,255,255,0.4);">
                            <?php else: ?>
                                <div class="rounded-circle bg-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                    style="width: 44px; height: 44px; font-size: 1.1rem; color: #0f62fe;">
                                    <?= strtoupper(substr($username, 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-white text-truncate" style="font-size: 0.875rem; line-height: 1.3;">
                                    <?= htmlspecialchars($displayName) ?>
                                </div>
                                <div class="text-truncate" style="font-size: 0.72rem; color: rgba(255,255,255,0.7);">
                                    <?= htmlspecialchars($companyName) ?>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- Menu Items -->
                    <li>
                        <div class="px-2 pt-2 pb-1">
                            <a class="dropdown-item d-flex align-items-center gap-3 rounded-3 py-2 px-3" href="client-dashboard.php"
                                style="font-size: 0.875rem; font-weight: 500; color: #374151; transition: background 0.15s ease;">
                                <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                    style="width: 30px; height: 30px; background: #eff6ff; color: #0f62fe; font-size: 0.8rem;">
                                    <i class="fa-solid fa-gauge"></i>
                                </span>
                                Dashboard
                            </a>
                            <a class="dropdown-item d-flex align-items-center gap-3 rounded-3 py-2 px-3 mt-1" href="my-account.php"
                                style="font-size: 0.875rem; font-weight: 500; color: #374151; transition: background 0.15s ease;">
                                <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                    style="width: 30px; height: 30px; background: #f0fdf4; color: #10b981; font-size: 0.8rem;">
                                    <i class="fa-solid fa-user-pen"></i>
                                </span>
                                Account Settings
                            </a>
                            <a class="dropdown-item d-flex align-items-center gap-3 rounded-3 py-2 px-3 mt-1" href="get-started.php"
                                style="font-size: 0.875rem; font-weight: 500; color: #374151; transition: background 0.15s ease;">
                                <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                    style="width: 30px; height: 30px; background: #fefce8; color: #d97706; font-size: 0.8rem;">
                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                </span>
                                Get a Quote
                            </a>
                        </div>
                    </li>

                    <!-- Divider + Sign Out -->
                    <li>
                        <div class="px-2 pb-2 pt-1 border-top mx-2" style="margin-top: 4px;">
                            <a class="dropdown-item d-flex align-items-center gap-3 rounded-3 py-2 px-3 mt-1"
                                href="../admin/logout.php"
                                style="font-size: 0.875rem; font-weight: 500; color: #dc2626; transition: background 0.15s ease;">
                                <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                    style="width: 30px; height: 30px; background: #fef2f2; color: #dc2626; font-size: 0.8rem;">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                </span>
                                Sign Out
                            </a>
                        </div>
                    </li>

                </ul>
            </div>

            <!-- Hamburger (mobile only) -->
            <button class="portal-hamburger" id="portalHamburger" aria-label="Toggle navigation" aria-expanded="false">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </div>

    <!-- Mobile Collapsible Nav -->
    <div class="portal-mobile-nav" id="portalMobileNav">
        <a href="client-dashboard.php"
            class="portal-mobile-nav-link <?= $currentPage === 'client-dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge"></i>
            Dashboard
        </a>
        <a href="my-account.php"
            class="portal-mobile-nav-link <?= $currentPage === 'my-account.php' ? 'active' : '' ?>">
            <i class="fa-regular fa-circle-user"></i>
            My Account
        </a>
        <a href="get-started.php"
            class="portal-mobile-nav-link <?= $currentPage === 'get-started.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            Get a Quote
        </a>
        <div class="portal-mobile-divider"></div>
        <a href="../admin/logout.php" class="portal-mobile-nav-link text-danger">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Sign Out
        </a>
    </div>
</nav>

<script>
    (function () {
        const btn = document.getElementById('portalHamburger');
        const menu = document.getElementById('portalMobileNav');

        if (!btn || !menu) return;

        btn.addEventListener('click', function () {
            const isOpen = menu.classList.toggle('is-open');
            btn.classList.toggle('is-open', isOpen);
            btn.setAttribute('aria-expanded', isOpen);
        });

        // Close menu when a nav link is clicked
        menu.querySelectorAll('.portal-mobile-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                menu.classList.remove('is-open');
                btn.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            });
        });

        // Close menu on resize to desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) {
                menu.classList.remove('is-open');
                btn.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>