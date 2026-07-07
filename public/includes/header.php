<?php
$logoPath = '../admin/assets/images/logos/reyal.jpg';
if (function_exists('getSetting')) {
    $dbLogo = getSetting('site_logo');
    if (!empty($dbLogo)) {
        $logoPath = '../' . $dbLogo;
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-landing" aria-label="Landing navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#hero">
            <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo"
                style="height: 54px; width: auto; object-fit: contain;">

        </a>

        <button class="navbar-toggler-custom" id="navbarToggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarLandingContent"
            aria-controls="navbarLandingContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="toggler-bar bar-top"></span>
            <span class="toggler-bar bar-mid"></span>
            <span class="toggler-bar bar-bot"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLandingContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link nav-link-landing active" href="#hero">Home</a></li>
                <li class="nav-item"><a class="nav-link nav-link-landing" href="#services">Services <i
                            class="fa-solid fa-chevron-down ms-1 fs-8 text-muted" style="font-size: 0.65rem;"></i></a>
                </li>
                <li class="nav-item"><a class="nav-link nav-link-landing" href="#process">About Us</a></li>
                <li class="nav-item"><a class="nav-link nav-link-landing" href="#services">Industries</a></li>
                <li class="nav-item"><a class="nav-link nav-link-landing" href="#process">Portfolio</a></li>
                <li class="nav-item"><a class="nav-link nav-link-landing" href="#services">Resources <i
                            class="fa-solid fa-chevron-down ms-1 fs-8 text-muted" style="font-size: 0.65rem;"></i></a>
                </li>
                <li class="nav-item"><a class="nav-link nav-link-landing" href="#footer">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="customer_login.php" class="text-dark fw-semibold text-decoration-none"
                    style="font-size: 0.92rem;">Sign
                    In</a>
                <a href="get-started.php" class="btn btn-landing-primary">Get a Free Quote <i
                        class="fa-solid fa-arrow-right fs-7 ms-1"></i></a>
            </div>
        </div>
    </div>
</nav>

<script>
(function () {
    var toggler = document.getElementById('navbarToggler');
    var collapseEl = document.getElementById('navbarLandingContent');

    /* ── Hamburger ↔ X toggle ── */
    if (toggler && collapseEl) {
        collapseEl.addEventListener('show.bs.collapse', function () {
            toggler.classList.add('is-active');
            toggler.setAttribute('aria-expanded', 'true');
        });
        collapseEl.addEventListener('hide.bs.collapse', function () {
            toggler.classList.remove('is-active');
            toggler.setAttribute('aria-expanded', 'false');
        });
    }

    /* ── Close mobile menu on nav link click ── */
    var navLinks = document.querySelectorAll('#navbarLandingContent .nav-link-landing');
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (collapseEl && collapseEl.classList.contains('show')) {
                var bsCollapse = bootstrap.Collapse.getInstance(collapseEl);
                if (bsCollapse) bsCollapse.hide();
            }
        });
    });

    /* ── Active link tracking via IntersectionObserver ── */
    var sectionMap = {};
    navLinks.forEach(function (link) {
        var href = link.getAttribute('href');
        if (href && href.startsWith('#') && href.length > 1) {
            var section = document.querySelector(href);
            if (section) sectionMap[href] = link;
        }
    });

    function setActive(link) {
        navLinks.forEach(function (l) { l.classList.remove('active'); });
        if (link) link.classList.add('active');
    }

    if ('IntersectionObserver' in window && Object.keys(sectionMap).length > 0) {
        var visibilityMap = {};
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                visibilityMap['#' + entry.target.id] = entry.intersectionRatio;
            });
            // find most visible section
            var best = null, bestRatio = 0;
            Object.keys(visibilityMap).forEach(function (id) {
                if (visibilityMap[id] > bestRatio) {
                    bestRatio = visibilityMap[id];
                    best = id;
                }
            });
            if (best && sectionMap[best]) setActive(sectionMap[best]);
        }, { threshold: [0, 0.1, 0.25, 0.5, 0.75, 1] });

        Object.keys(sectionMap).forEach(function (id) {
            var section = document.querySelector(id);
            if (section) observer.observe(section);
        });
    }
})();
</script>