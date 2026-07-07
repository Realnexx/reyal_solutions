<!-- Footer Area -->
<footer id="footer" class="footer-landing">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <a class="navbar-brand d-flex align-items-center mb-3 text-dark" href="#hero">
                    <svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="me-2">
                        <path
                            d="M8 6C8 4.89543 8.89543 4 10 4H20C25.5228 4 30 8.47715 30 14C30 18.5303 26.9859 22.3564 22.8437 23.541L30.2929 31.2929C31.074 32.107 30.4975 33.4357 29.3789 33.4357H23.5858C22.7902 33.4357 22.027 33.12 21.4645 32.5574L15 26.0929V32C15 33.1046 14.1046 34 13 34H10C8.89543 34 8 33.1046 8 32V6Z"
                            fill="#2563eb" />
                        <path d="M15 10V18H20C22.2091 18 24 16.2091 24 14C24 11.7909 22.2091 10 20 10H15Z"
                            fill="#FFFFFF" />
                    </svg>
                    <span class="fw-bold fs-4 text-dark">Reyal Solutions</span>
                </a>
                <p class="small text-muted">Empowering organizations through smart technology implementation, secure
                    operations, and innovative custom architectures.</p>
            </div>

            <div class="col-lg-2 col-sm-6">
                <h5>Services</h5>
                <ul class="footer-links">
                    <li><a href="#services">Software Engineering</a></li>
                    <li><a href="#services">Cloud Architecture</a></li>
                    <li><a href="#services">IT Consulting</a></li>
                    <li><a href="#services">Cybersecurity Audits</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-sm-6">
                <h5>Company</h5>
                <ul class="footer-links">
                    <li><a href="#process">About Our Team</a></li>
                    <li><a href="#process">Our Case Studies</a></li>
                    <li><a href="login.php">Admin Console</a></li>
                    <li><a href="#footer">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5>Connect With Us</h5>
                <p class="small text-muted mb-3">Subscribe to our newsletter to receive the latest tech alerts and
                    optimization insights.</p>
                <div class="input-group mb-3">
                    <input type="email" class="form-control border-secondary text-dark small"
                        placeholder="Your Email Address" aria-label="Your Email Address">
                    <button class="btn btn-primary" type="button">Subscribe</button>
                </div>
            </div>
        </div>

        <hr class="my-4 border-secondary" style="opacity: 0.1;">

        <div class="d-flex flex-sm-row flex-column justify-content-between align-items-center gap-2">
            <span class="small text-muted">&copy;
                <?= date('Y') ?> Reyal Solutions. All rights reserved. | Founded by
                <?= htmlspecialchars($ceoName) ?> (
                <?= htmlspecialchars($ceoPosition) ?>)
            </span>
            <div class="d-flex gap-3">
                <a href="#" class="text-secondary text-decoration-none hover-primary"><i
                        class="fa-brands fa-facebook"></i></a>
                <a href="#" class="text-secondary text-decoration-none hover-primary"><i
                        class="fa-brands fa-x-twitter"></i></a>
                <a href="#" class="text-secondary text-decoration-none hover-primary"><i
                        class="fa-brands fa-linkedin"></i></a>
                <a href="#" class="text-secondary text-decoration-none hover-primary"><i
                        class="fa-brands fa-github"></i></a>
            </div>
        </div>
    </div>
</footer>