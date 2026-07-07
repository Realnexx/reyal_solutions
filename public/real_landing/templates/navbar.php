<?php
$currentPage = basename($_SERVER['PHP_SELF']);
require_once __DIR__ . '/../../../models/setting_model.php';
$siteName = getSystemSetting('site_name', 'Reyal Solutions');
$siteLogo = getSystemSetting('site_logo', '');
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top navbar-dark modern-navbar" id="mainNav" aria-label="Main navigation">
    <div class="container container-nav">
        <a class="navbar-brand fw-bold text-uppercase d-flex align-items-center" href="index.php" aria-label="<?= htmlspecialchars($siteName) ?> Home">
            <?php if (!empty($siteLogo)): ?>
                <img src="../../<?= htmlspecialchars($siteLogo) ?>" alt="<?= htmlspecialchars($siteName) ?> Logo" style="height: 35px; width: auto; max-width: 150px; object-fit: contain; margin-right: 10px; border-radius: 4px;">
            <?php else: ?>
                <span class="text-primary me-1">&lt;</span>
            <?php endif; ?>
            <span class="text-white"><?= htmlspecialchars($siteName) ?></span>
            <?php if (empty($siteLogo)): ?>
                <span class="text-primary ms-1">/&gt;</span>
            <?php endif; ?>
        </a>
        <button class="navbar-toggler custom-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="toggler-icon top-bar"></span>
            <span class="toggler-icon middle-bar"></span>
            <span class="toggler-icon bottom-bar"></span>
        </button>
        <div class="collapse navbar-collapse navbar-collapse-modern" id="navbarNav">
            <ul class="navbar-nav navbar-nav-modern mx-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 py-lg-0 <?= ($currentPage == 'index.php') ? 'active' : ''; ?> hover-underline-animation" href="index.php" <?= ($currentPage == 'index.php') ? 'aria-current="page"' : ''; ?>>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 py-lg-0 <?= ($currentPage == 'services.php') ? 'active' : ''; ?> hover-underline-animation" href="services.php" <?= ($currentPage == 'services.php') ? 'aria-current="page"' : ''; ?>>Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 py-lg-0 <?= ($currentPage == 'projects.php') ? 'active' : ''; ?> hover-underline-animation" href="projects.php" <?= ($currentPage == 'projects.php') ? 'aria-current="page"' : ''; ?>>Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 py-lg-0 <?= ($currentPage == 'about.php') ? 'active' : ''; ?> hover-underline-animation" href="about.php" <?= ($currentPage == 'about.php') ? 'aria-current="page"' : ''; ?>>About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 py-lg-0 <?= ($currentPage == 'pricing.php') ? 'active' : ''; ?> hover-underline-animation" href="pricing.php" <?= ($currentPage == 'pricing.php') ? 'aria-current="page"' : ''; ?>>Pricing</a>
                </li>
            </ul>
            <div class="navbar-cta mt-3 mt-lg-0 ms-lg-3">
                <a class="btn btn-primary cta-glow px-4 py-2 text-white rounded-pill fw-semibold w-100 w-lg-auto text-center" href="login.php">
                    Get Started <i class="fas fa-arrow-right ms-2 btn-icon-transition" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</nav>