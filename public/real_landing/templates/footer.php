<?php
$currentPageFooter = basename($_SERVER['PHP_SELF']);
$hideMainFooter = in_array($currentPageFooter, ['login.php', 'signup.php', 'forgot-password.php']);
require_once __DIR__ . '/../../../models/setting_model.php';
$footerSiteName = getSystemSetting('site_name', 'Reyal Solutions');
$footerSiteLogo = getSystemSetting('site_logo', '');
?>
    <footer class="bg-black py-5 border-top border-secondary" style="--bs-border-opacity: 0.1;">
        <div class="container">
            <?php if (!$hideMainFooter): ?>
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6 text-center text-md-start">
                    <a class="navbar-brand fw-bold text-uppercase h4 d-flex align-items-center justify-content-center justify-content-md-start mb-3 text-decoration-none" href="#">
                        <?php if (!empty($footerSiteLogo)): ?>
                            <img src="../../<?= htmlspecialchars($footerSiteLogo) ?>" alt="<?= htmlspecialchars($footerSiteName) ?> Logo" style="height: 35px; width: auto; max-width: 150px; object-fit: contain; margin-right: 10px; border-radius: 4px;">
                        <?php else: ?>
                            <span class="text-primary me-1">&lt;</span>
                        <?php endif; ?>
                        <span class="text-white"><?= htmlspecialchars($footerSiteName) ?></span>
                        <?php if (empty($footerSiteLogo)): ?>
                            <span class="text-primary ms-1">/&gt;</span>
                        <?php endif; ?>
                    </a>
                    <p class="text-white small">
                        Pioneering the next generation of digital solutions. We build software that matters.
                    </p>
                    <div class="d-flex justify-content-center justify-content-md-start gap-3 mt-3">
                        <a href="#" class="text-white hover-primary"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white hover-primary"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-white hover-primary"><i class="fab fa-github"></i></a>
                        <a href="#" class="text-white hover-primary"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 text-center text-md-start">
                    <h5 class="text-primary mb-3 h6 uppercase">Services</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Web
                                Development</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Mobile Apps</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Cloud
                                Services</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Consulting</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 text-center text-md-start">
                    <h5 class="text-primary mb-3 h6 uppercase">Company</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">About Us</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Careers</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Blog</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-white">Contact</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 text-center text-md-start">
                    <h5 class="text-primary mb-3 h6 uppercase">Newsletter</h5>
                    <p class="text-white small">Subscribe to get the latest tech trends and updates.</p>
                    <form class="input-group">
                        <input type="email" class="form-control bg-dark border-secondary text-white"
                            placeholder="Enter your email">
                        <button class="btn btn-primary" type="button">Subscribe</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            <div class="row pt-4 <?php echo !$hideMainFooter ? 'border-top border-secondary' : ''; ?>" style="--bs-border-opacity: 0.1;">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small text-white mb-0">&copy; <?= date('Y') ?> <?= htmlspecialchars($footerSiteName) ?>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="small text-white mb-0">Designed for the Future.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Toast Container -->
    <div id="toastContainer" class="toast-container-custom"></div>