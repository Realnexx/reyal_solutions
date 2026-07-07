<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include system configurations and models
include_once __DIR__ . '/../core/helpers/functions.php';
require_once __DIR__ . '/../models/services_model.php';
require_once __DIR__ . '/../models/setting_model.php';

$siteName = getSystemSetting('site_name', 'Reyal Solutions');

// Fetch Sarah Jenkins success story dynamically from the database
$testimonialQuote = 'Reyal Solutions transformed our deployment flow, reducing release cycle duration by 40%.';
$testimonialAuthor = 'Sarah Jenkins';
$testimonialPosition = 'CTO, Apex Logistics';

try {
    $conn = getDBConnection();
    $resTestimonial = $conn->query("SELECT excerpt, author_name, author_position FROM success_stories WHERE author_name = 'Sarah Jenkins' LIMIT 1");
    if ($resTestimonial && $resTestimonial->num_rows > 0) {
        $testiRow = $resTestimonial->fetch_assoc();
        $testimonialQuote = $testiRow['excerpt'];
        $testimonialAuthor = $testiRow['author_name'];
        $testimonialPosition = $testiRow['author_position'];
    }
    $conn->close();
} catch (Exception $e) {
    // Fallback
}

// Fetch Founder & CEO dynamically from the database
$ceoName = '';
$ceoPosition = '';
$ceoCategory = '';
$ceoPhoto = '';
try {
    $conn = getDBConnection();
    $resCeo = $conn->query("SELECT name, position, category, photo FROM team_members WHERE category = 'founder' AND (position = 'CEO' OR position LIKE '%CEO%') LIMIT 1");
    if ($resCeo && $resCeo->num_rows > 0) {
        $ceoRow = $resCeo->fetch_assoc();
        $ceoName = $ceoRow['name'];
        $ceoPosition = $ceoRow['position'];
        $ceoCategory = $ceoRow['category'];
        $ceoPhoto = $ceoRow['photo'];
    }
    $conn->close();
} catch (Exception $e) {
    // Fallback
}
if (empty($ceoName)) {
    $ceoName = 'Alvin Real Golosino';
    $ceoPosition = 'CEO';
    $ceoCategory = 'founder';
    $ceoPhoto = 'assets/images/team/1773129084_cot (1).png';
}

// Define dynamic services list with fallback for reference image compatibility
function getLandingServices()
{
    $dbServices = [];
    try {
        $dbServices = getAllServices();
    } catch (Exception $e) {
        // Fallback if DB table query fails
    }

    $filtered = [];
    if (!empty($dbServices)) {
        foreach ($dbServices as $ds) {
            if (isset($ds['status']) && (strtolower($ds['status']) === 'active')) {
                $filtered[] = [
                    'id' => $ds['id'],
                    'name' => $ds['name'],
                    'icon' => $ds['icon'] ?: 'fa-solid fa-gears',
                    'description' => $ds['description'] ?? '',
                    'category' => $ds['category'] ?: 'IT Solutions'
                ];
            }
        }
    }

    $referenceServices = [
        [
            'id' => 'ref-1',
            'name' => 'Software Development',
            'icon' => 'fa-solid fa-code',
            'description' => 'Custom software solutions built for performance, scalability, and growth.',
            'category' => 'Development',
            'color_class' => 'service-card-purple'
        ],
        [
            'id' => 'ref-2',
            'name' => 'Web & Mobile App Solutions',
            'icon' => 'fa-solid fa-mobile-screen-button',
            'description' => 'Responsive websites and feature-rich mobile apps that engage and convert.',
            'category' => 'Applications',
            'color_class' => 'service-card-blue'
        ],
        [
            'id' => 'ref-3',
            'name' => 'Cloud Solutions',
            'icon' => 'fa-solid fa-cloud',
            'description' => 'Scalable, secure, and cost-effective cloud solutions for your business.',
            'category' => 'Cloud',
            'color_class' => 'service-card-green'
        ],
        [
            'id' => 'ref-4',
            'name' => 'IT Consulting',
            'icon' => 'fa-solid fa-lightbulb',
            'description' => 'Strategic consulting to optimize systems, reduce costs, and drive success.',
            'category' => 'Consulting',
            'color_class' => 'service-card-orange'
        ],
        [
            'id' => 'ref-5',
            'name' => 'Hosting & Deployment',
            'icon' => 'fa-solid fa-server',
            'description' => 'Reliable hosting and seamless deployment for uninterrupted performance.',
            'category' => 'Hosting',
            'color_class' => 'service-card-indigo'
        ],
        [
            'id' => 'ref-6',
            'name' => 'Support & Maintenance',
            'icon' => 'fa-solid fa-headset',
            'description' => 'Proactive support and maintenance to keep your business running smoothly.',
            'category' => 'Support',
            'color_class' => 'service-card-pink'
        ]
    ];

    if (count($filtered) < 4) {
        return $referenceServices;
    }

    // Assign color classes to DB services
    $finalServices = [];
    $colors = ['service-card-purple', 'service-card-blue', 'service-card-green', 'service-card-orange', 'service-card-indigo', 'service-card-pink'];
    foreach ($filtered as $index => $item) {
        $item['color_class'] = $colors[$index % count($colors)];
        if (stripos($item['name'], 'software') !== false)
            $item['color_class'] = 'service-card-purple';
        else if (stripos($item['name'], 'web') !== false || stripos($item['name'], 'mobile') !== false)
            $item['color_class'] = 'service-card-blue';
        else if (stripos($item['name'], 'cloud') !== false)
            $item['color_class'] = 'service-card-green';
        else if (stripos($item['name'], 'consulting') !== false)
            $item['color_class'] = 'service-card-orange';
        else if (stripos($item['name'], 'hosting') !== false || stripos($item['name'], 'deployment') !== false)
            $item['color_class'] = 'service-card-indigo';
        else if (stripos($item['name'], 'security') !== false || stripos($item['name'], 'cyber') !== false)
            $item['color_class'] = 'service-card-pink';

        $finalServices[] = $item;
    }

    return $finalServices;
}

$services = getLandingServices();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Reyal Solutions delivers smart IT consulting, custom software development, cloud computing, and managed tech support.">
    <title><?= htmlspecialchars($siteName) ?> | Smart Solutions for a Digital Tomorrow</title>

    <!-- Preload / Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome & Tabler Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Ambient glow containers -->
    <div class="bg-glow-container">
        <div class="bg-glow-blue"></div>
        <div class="bg-glow-teal"></div>
    </div>

    <!-- Navigation Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left hero info -->
                <div class="col-lg-6 pr-lg-5">
                    <span class="hero-subtitle">Innovate. Integrate. Elevate.</span>
                    <h1 class="hero-title">Smart Solutions for a<br><span>Digital Tomorrow</span></h1>
                    <p class="hero-description">Reyal Solutions delivers end-to-end IT services—from strategy and
                        development to deployment and support—empowering businesses to innovate, scale, and succeed in
                        the digital era.</p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#services" class="btn btn-landing-primary">Explore Our Services <i
                                class="fa-solid fa-arrow-right"></i></a>
                        <a href="get-started.php" class="btn btn-landing-outline">Get a Free Quote <i
                                class="fa-regular fa-comment-dots fs-5 text-primary"></i></a>
                    </div>

                    <div class="hero-metrics row g-2">
                        <div class="col-sm-4 metric-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Client-Centric Approach</span>
                        </div>
                        <div class="col-sm-4 metric-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Agile & Scalable Solutions</span>
                        </div>
                        <div class="col-sm-4 metric-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>On-Time, On-Budget Delivery</span>
                        </div>
                    </div>
                </div>

                <!-- Right 3D Isometric Visual Scene -->
                <div class="col-lg-6">
                    <div class="hero-visual-wrapper">
                        <!-- High Quality Isometric Cube Image -->
                        <img src="assets/images/landing_hero_cube.png" alt="Reyal Solutions Cube" class="hero-cube-img">

                        <!-- Floating badges positioned with overlay coordinates matching the design reference -->
                        <a href="get-started.php?service=Cloud+Solutions"
                            class="floating-overlay-card card-cloud text-decoration-none">
                            <div class="floating-icon-wrapper"><i class="fa-solid fa-cloud"></i></div>
                            <div>
                                <div class="floating-card-title">Cloud Solutions</div>
                            </div>
                        </a>

                        <a href="get-started.php?service=Software+Development"
                            class="floating-overlay-card card-software text-decoration-none">
                            <div class="floating-icon-wrapper"><i class="fa-solid fa-code"></i></div>
                            <div>
                                <div class="floating-card-title">Software Development</div>
                            </div>
                        </a>

                        <a href="get-started.php?service=IT+Consulting"
                            class="floating-overlay-card card-consulting text-decoration-none">
                            <div class="floating-icon-wrapper"><i class="fa-solid fa-user-group"></i></div>
                            <div>
                                <div class="floating-card-title">IT Consulting</div>
                            </div>
                        </a>

                        <a href="get-started.php?service=Hosting+and+Deployment"
                            class="floating-overlay-card card-managed text-decoration-none">
                            <div class="floating-icon-wrapper"><i class="fa-solid fa-sliders"></i></div>
                            <div>
                                <div class="floating-card-title">Managed Services</div>
                            </div>
                        </a>

                        <a href="get-started.php?service=Web+and+Mobile+Apps"
                            class="floating-overlay-card card-web text-decoration-none">
                            <div class="floating-icon-wrapper"><i class="fa-solid fa-mobile-screen-button"></i></div>
                            <div>
                                <div class="floating-card-title">Web & Mobile Solutions</div>
                            </div>
                        </a>

                        <a href="get-started.php?service=Cyber+Security"
                            class="floating-overlay-card card-security text-decoration-none">
                            <div class="floating-icon-wrapper"><i class="fa-solid fa-shield-halved"></i></div>
                            <div>
                                <div class="floating-card-title">Security Solutions</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted Partners Banner -->
    <div class="partners-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 text-center text-lg-start mb-3 mb-lg-0">
                    <span class="partner-title text-muted text-uppercase tracking-wider font-semibold"
                        style="font-size: 0.75rem;">Trusted by businesses worldwide</span>
                </div>
                <div class="col-lg-9">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-4 px-lg-3">
                        <div class="partner-logo">
                            <svg width="18" height="18" viewBox="0 0 23 23" fill="none" class="me-2">
                                <rect width="10" height="10" fill="#737373" />
                                <rect x="11" width="10" height="10" fill="#737373" />
                                <rect y="11" width="10" height="10" fill="#737373" />
                                <rect x="11" y="11" width="10" height="10" fill="#737373" />
                            </svg>
                            <span class="fw-bold text-secondary" style="font-size: 0.85rem;">Microsoft <span
                                    class="text-secondary fw-normal">Partner</span></span>
                        </div>

                        <div class="partner-logo">
                            <svg width="24" height="16" viewBox="0 0 32 20" fill="none" class="me-2">
                                <path
                                    d="M12.5 14.5C11.5 15.2 9.8 15.5 8.5 15.5C5.5 15.5 3.5 13.5 3.5 10C3.5 6.5 5.5 4.5 8.5 4.5C9.8 4.5 11.5 4.8 12.5 5.5V14.5ZM16.5 3V15.5H19.5V3H16.5ZM25.5 14.5C24.5 15.2 22.8 15.5 21.5 15.5C18.5 15.5 16.5 13.5 16.5 10C16.5 6.5 18.5 4.5 21.5 4.5C22.8 4.5 24.5 4.8 25.5 5.5V14.5Z"
                                    fill="#737373" />
                                <path d="M3 16C7 19.5 16 20.5 29 16" stroke="#737373" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>
                            <span class="text-secondary" style="font-size: 0.6rem; line-height: 1;">partner <span
                                    class="fw-bold">network</span></span>
                        </div>

                        <div class="partner-logo">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="me-2">
                                <path d="M12 2L4 6.5V15.5L12 20L20 15.5V6.5L12 2Z" fill="#737373" />
                                <path d="M12 6L7 9V14.5L12 17.5L17 14.5V9L12 6Z" fill="#ffffff" />
                            </svg>
                            <span class="fw-bold text-secondary" style="font-size: 0.85rem;">Google Cloud <span
                                    class="text-secondary fw-normal">Partner</span></span>
                        </div>

                        <div class="partner-logo">
                            <span class="fw-bold text-secondary tracking-tight"
                                style="font-size: 1rem; font-family: 'Space Grotesk', sans-serif;">ORACLE</span>
                            <span class="text-secondary ms-1" style="font-size: 0.85rem;">Partner</span>
                        </div>

                        <div class="partner-logo">
                            <span class="fw-bold text-secondary me-1"
                                style="font-size: 0.85rem; letter-spacing: -0.5px;">DELL <span
                                    class="fw-normal text-secondary"
                                    style="font-size: 0.75rem;">Technologies</span></span>
                        </div>

                        <div class="partner-logo">
                            <span class="fw-bold text-secondary" style="font-size: 0.85rem; font-style: italic;">cisco
                                <span class="fw-normal text-secondary" style="font-size: 0.75rem;">Partner</span></span>
                        </div>

                        <div class="partner-logo border px-2 py-1 rounded"
                            style="border-color: rgba(15,23,42,0.15) !important;">
                            <span class="fw-bold text-secondary" style="font-size: 0.65rem; letter-spacing: 0.5px;">ISO
                                27001</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container text-center">
            <span class="section-tag">what we do</span>
            <h2 class="section-title">Comprehensive IT Solutions to Drive Your Business Forward</h2>
            <p class="section-desc">We combine technology, talent, and experience to deliver powerful solutions tailored
                to your unique business needs.</p>

            <div class="row g-4 text-start">
                <?php foreach ($services as $service): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-card-new <?= $service['color_class'] ?>">
                            <div class="icon-box">
                                <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                            </div>
                            <h4><?= htmlspecialchars($service['name']) ?></h4>
                            <p><?= htmlspecialchars($service['description']) ?></p>
                            <a href="get-started.php?service=<?= urlencode($service['name']) ?>" class="card-arrow"
                                aria-label="Get Quote for <?= htmlspecialchars($service['name']) ?>">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Process & Impact Section -->
    <section class="process-impact-section">
        <div class="container">
            <div class="row g-5">
                <!-- Our Process (Left) -->
                <div id="process" class="col-lg-6">
                    <span class="section-tag">our process</span>
                    <h3 class="fw-bold text-dark mb-4" style="font-size: 1.8rem; letter-spacing: -0.5px;">A Proven
                        Process for Predictable Results</h3>

                    <div class="timeline-row">
                        <div class="timeline-line"></div>

                        <div class="timeline-item-horizontal">
                            <div class="timeline-item-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                            <h5>Discover</h5>
                            <p>We understand your needs and goals.</p>
                        </div>

                        <div class="timeline-item-horizontal">
                            <div class="timeline-item-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                            <h5>Plan</h5>
                            <p>We create a strategic roadmap.</p>
                        </div>

                        <div class="timeline-item-horizontal">
                            <div class="timeline-item-icon"><i class="fa-solid fa-code"></i></div>
                            <h5>Design & Develop</h5>
                            <p>We build with best practices.</p>
                        </div>

                        <div class="timeline-item-horizontal">
                            <div class="timeline-item-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <h5>Test & Deploy</h5>
                            <p>We ensure quality deployment.</p>
                        </div>

                        <div class="timeline-item-horizontal">
                            <div class="timeline-item-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <h5>Support & Grow</h5>
                            <p>We help you scale & monitor.</p>
                        </div>
                    </div>
                </div>

                <!-- Our Impact (Right) -->
                <div id="impact" class="col-lg-6">
                    <span class="section-tag">our impact</span>
                    <h3 class="fw-bold text-dark mb-4" style="font-size: 1.8rem; letter-spacing: -0.5px;">Delivering
                        Value That Matters</h3>

                    <div class="stats-grid-row">
                        <div class="stat-item-horizontal">
                            <div class="stat-icon"><i class="fa-regular fa-file-lines"></i></div>
                            <h3>150+</h3>
                            <p>Projects Delivered</p>
                        </div>
                        <div class="stat-item-horizontal">
                            <div class="stat-icon"><i class="fa-regular fa-thumbs-up"></i></div>
                            <h3>98%</h3>
                            <p>Client Satisfaction</p>
                        </div>
                        <div class="stat-item-horizontal">
                            <div class="stat-icon"><i class="fa-solid fa-user-gear"></i></div>
                            <h3>50+</h3>
                            <p>Expert Engineers</p>
                        </div>
                        <div class="stat-item-horizontal">
                            <div class="stat-icon"><i class="fa-solid fa-headset"></i></div>
                            <h3>24/7</h3>
                            <p>Support Available</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>

</html>