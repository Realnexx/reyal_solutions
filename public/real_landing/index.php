<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reyal Solutions | Intelligent Digital Solutions</title>
    <?php include 'templates/links.php'; ?>
    <style>
        .skeleton-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 40px;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .skeleton-card::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            transform: translateX(-100%);
            background-image: linear-gradient(90deg,
                    rgba(255, 255, 255, 0) 0,
                    rgba(255, 255, 255, 0.05) 20%,
                    rgba(255, 255, 255, 0.1) 60%,
                    rgba(255, 255, 255, 0));
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            100% {
                transform: translateX(100%);
            }
        }

        .skeleton-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .skeleton-title {
            width: 70%;
            height: 24px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .skeleton-text {
            width: 100%;
            height: 16px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            margin-bottom: 10px;
        }

        /* Ensure project images show fully */
        .project-img {
            object-fit: contain !important;
            background-color: rgba(112, 0, 255, 0.05);
            padding: 10px;
        }
    </style>
</head>

<body class="bg-dark text-white">

    <?php include 'templates/navbar.php'; ?>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section id="hero" class="hero-section">
            <div class="hero-bg-glow"></div>
            <div class="hero-bg-glow-2"></div>

            <div class="container hero-content text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-10" data-aos="fade-up" data-aos-duration="1000">
                        <div
                            class="badge bg-dark border border-secondary text-info mb-4 mt-5 py-2 px-3 rounded-pill fw-normal">
                            <i class="fas fa-rocket me-2"></i> Innovating the Future of Tech
                        </div>
                        <h1 class="hero-title mb-4">
                            Building <span class="text-primary">Intelligent</span> Digital<br>Solutions for Tomorrow
                        </h1>
                        <p class="hero-subtitle mx-auto mb-5">
                            Reyal Solutions empowers businesses with scalable software, cutting-edge AI integration, and
                            future-proof digital strategies.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                            <a href="login.php" class="btn btn-primary btn-lg rounded-pill">
                                Get Started <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="#services" class="btn btn-outline-light btn-lg rounded-pill">
                                View Services
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Abstract Visual -->
                <div class="row justify-content-center mt-5 pt-4 mb-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-10">
                        <div class="position-relative text-start"
                            style="background: rgba(10, 14, 23, 0.95); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                            <div class="d-flex gap-2 mb-3 border-bottom border-secondary pb-2"
                                style="--bs-border-opacity: 0.2">
                                <div class="rounded-circle bg-danger" style="width:12px; height:12px;"></div>
                                <div class="rounded-circle bg-warning" style="width:12px; height:12px;"></div>
                                <div class="rounded-circle bg-success" style="width:12px; height:12px;"></div>
                            </div>
                            <div class="font-monospace small" style="min-height: 120px;">
                                <div id="typewriter-output" class="text-success fw-bold"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="section-padding bg-dark">
            <div class="container">
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8" data-aos="fade-up">
                        <span class="section-subtitle">What We Do</span>
                        <h2 class="section-title">Comprehensive Digital Solutions</h2>
                        <p class="text-white">End-to-end technology services tailored to scale your business.</p>
                    </div>
                </div>

                <div class="row g-4" id="services-container">
                    <!-- Skeleton Loader -->
                    <?php for($i=0; $i<6; $i++): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="skeleton-card">
                            <div class="skeleton-icon mb-4"></div>
                            <div class="skeleton-title"></div>
                            <div class="skeleton-text"></div>
                            <div class="skeleton-text" style="width: 85%;"></div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- Service Modal -->
                <div class="modal fade" id="serviceDetailModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content bg-dark border-secondary">
                            <div class="modal-header border-secondary-subtle">
                                <h5 class="modal-title fw-bold text-primary" id="modalServiceName">Service Details</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0 position-relative">
                                <!-- Image at Top -->
                                <div class="w-100 text-center py-4" style="background: rgba(0,0,0,0.2); border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <img src="" id="modalServiceImage" class="img-fluid rounded" style="display: none; max-height: 250px; width: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                                </div>
                                
                                <!-- Content Below -->
                                <div class="p-4 px-md-5">
                                    <div class="text-center mb-5 mt-2">
                                        <span class="badge bg-primary text-white border border-primary rounded-pill px-3 py-2 mb-3 shadow-sm" id="modalServiceCategory">Category</span>
                                        <h2 class="fw-bold mb-4 text-white display-6" id="modalServiceTitle">Service Name</h2>
                                        <p class="text-white-50 lead mx-auto" id="modalServiceDescription" style="line-height: 1.8; max-width: 700px;">Description goes here.</p>
                                    </div>
                                    
                                    <div class="row g-4 mb-4">
                                        <div class="col-md-8">
                                            <h6 class="fw-bold text-uppercase small text-primary mb-3 d-flex align-items-center">
                                                <i class="fas fa-layer-group me-2"></i> Key Features
                                            </h6>
                                            <div class="p-3 rounded bg-white bg-opacity-10 border border-white border-opacity-10">
                                                <ul class="list-unstyled mb-0 row g-2" id="modalServiceFeatures">
                                                    <!-- Features loaded here -->
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="d-flex flex-column gap-3">
                                                <div class="p-3 rounded bg-primary bg-opacity-10 border border-primary border-opacity-25 text-center">
                                                    <label class="d-block small text-primary text-uppercase fw-bold mb-1">Pricing From</label>
                                                    <div class="fw-bolder fs-3 text-white" id="modalServicePrice">$0.00</div>
                                                </div>
                                                
                                                <div class="p-3 rounded bg-white bg-opacity-10 border border-white border-opacity-10 text-center">
                                                    <label class="d-block small text-white-50 text-uppercase fw-bold mb-1">Estimated Duration</label>
                                                    <div class="fw-bold fs-5 text-white" id="modalServiceDuration">TBD</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary-subtle">
                                <a href="login.php" class="btn btn-primary rounded-pill px-4">Get Started <i class="fas fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-12 text-center">
                        <a href="services.php" class="btn btn-outline-light btn-lg rounded-pill px-5">
                            See All Services <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Us Section -->
        <section id="why-us" class="section-padding position-relative overflow-hidden">
            <div
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, var(--dark-bg) 0%, rgba(112, 0, 255, 0.05) 50%, var(--dark-bg) 100%); z-index: -1;">
            </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                        <span class="section-subtitle">Why Choose Us</span>
                        <h2 class="section-title mb-4">Future-Ready Solutions for Modern Businesses</h2>
                        <p class="text-white mb-4 lead">
                            We don't just write code; we engineer success. Our team combines technical expertise with
                            business acumen to deliver results.
                        </p>
                        <div class="d-flex mb-4 align-items-start">
                            <div class="feature-icon-box"><i class="fas fa-bolt"></i></div>
                            <div>
                                <h5>Fast & Scalable</h5>
                                <p class="text-white small">Modern architectures that grow with you.</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4 align-items-start">
                            <div class="feature-icon-box"><i class="fas fa-shield-halved"></i></div>
                            <div>
                                <h5>Secure by Design</h5>
                                <p class="text-white small">Enterprise-grade security built-in.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="feature-icon-box"><i class="fas fa-users-viewfinder"></i></div>
                            <div>
                                <h5>Client-Centric</h5>
                                <p class="text-white small">Transparent communication and long-term partnership.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                        <div class="row g-3">
                            <div class="col-6 text-end">
                                <div class="stat-card mb-3" style="transform: translateY(30px);">
                                    <h3 class="text-primary fw-bold display-4">98%</h3>
                                    <p class="mb-0 small text-white">Client Retention</p>
                                </div>
                                <div class="stat-card">
                                    <h3 class="text-white fw-bold display-4">50+</h3>
                                    <p class="mb-0 small text-white">Enterprise Projects</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card stat-card-primary mb-3">
                                    <h3 class="fw-bold display-4">24/7</h3>
                                    <p class="mb-0 small fw-bold">Support</p>
                                </div>
                                <div class="stat-card" style="transform: translateY(-30px);">
                                    <h3 class="text-primary fw-bold display-4">5yr</h3>
                                    <p class="mb-0 small text-white">Excellence</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="section-padding bg-dark">
            <div class="container">
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8" data-aos="fade-up">
                        <span class="section-subtitle">Our Work</span>
                        <h2 class="section-title">Showcasing Excellence</h2>
                        <p class="text-white">A collection of our most impactful digital transformations.</p>
                    </div>
                </div>

                <div class="row g-4" id="home-projects-container">
                    <!-- Skeleton loaders -->
                    <?php for($i=0; $i<6; $i++): ?>
                    <div class="col-lg-4 col-md-6 project-skeleton-item">
                        <div class="skeleton-card" style="padding:0; border-radius:20px; overflow:hidden;">
                            <div style="height:220px; background:rgba(255,255,255,0.06);"></div>
                            <div style="padding:24px;">
                                <div style="display:flex; gap:8px; margin-bottom:12px;">
                                    <div style="width:60px;height:20px;border-radius:20px;background:rgba(255,255,255,0.1);"></div>
                                    <div style="width:50px;height:20px;border-radius:20px;background:rgba(255,255,255,0.07);"></div>
                                </div>
                                <div style="width:70%;height:22px;border-radius:4px;background:rgba(255,255,255,0.1);margin-bottom:10px;"></div>
                                <div style="width:100%;height:14px;border-radius:4px;background:rgba(255,255,255,0.07);margin-bottom:8px;"></div>
                                <div style="width:80%;height:14px;border-radius:4px;background:rgba(255,255,255,0.05);"></div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>

                <div class="row mt-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-12 text-center">
                        <a href="projects.php" class="btn btn-outline-light btn-lg rounded-pill px-5">
                            See All Projects <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tech Stack -->
        <?php
        require_once '../../models/tech_stack_model.php';
        $techStacks = getAllTechStack();
        ?>
        <section id="tech-stack" class="section-padding bg-black border-top border-bottom border-secondary"
            style="--bs-border-opacity: .2;">
            <div class="container text-center">
                <p class="text-white mb-5 text-uppercase letter-spacing-2">Powered by Modern Technologies</p>
                <?php if (!empty($techStacks)): ?>
                <div class="marquee-container opacity-75 grayscale-hover-color transition-all">
                    <div class="marquee-track">
                        <!-- Duplicate content for seamless infinite scroll -->
                        <?php for ($i = 0; $i < 3; $i++): // 3 sets for smooth scrolling buffer ?>
                            <!-- Set <?= $i + 1 ?> -->
                            <?php foreach ($techStacks as $ts): ?>
                            <div class="tech-item" title="<?= htmlspecialchars($ts['name']) ?>">
                                <i class="<?= htmlspecialchars($ts['icon']) ?> fa-3x text-white"></i>
                            </div>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="text-muted small italic">No technologies listed specifically yet.</div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Process Section -->
        <section id="process" class="section-padding">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="section-subtitle">How We Work</span>
                    <h2 class="section-title">Our Development Process</h2>
                </div>

                <div class="row position-relative">
                    <!-- Connecting Line -->
                    <div class="d-none d-lg-block w-100 position-absolute top-50 start-0 translate-middle-y border-top border-secondary opacity-25"
                        style="z-index:-1;"></div>

                    <div class="col-lg col-md-6 mb-4 mb-lg-0 text-center" data-aos="fade-up" data-aos-delay="100">
                        <div class="process-step bg-dark mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle border border-secondary"
                            style="width:80px; height:80px;">
                            <span class="h4 mb-0 text-primary">01</span>
                        </div>
                        <h5 class="mb-2">Discover</h5>
                        <p class="text-white small px-2">Understanding your goals and requirements.</p>
                    </div>

                    <div class="col-lg col-md-6 mb-4 mb-lg-0 text-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="process-step bg-dark mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle border border-secondary"
                            style="width:80px; height:80px;">
                            <span class="h4 mb-0 text-primary">02</span>
                        </div>
                        <h5 class="mb-2">Design</h5>
                        <p class="text-white small px-2">Prototyping intuitive interfaces and architecture.</p>
                    </div>

                    <div class="col-lg col-md-6 mb-4 mb-lg-0 text-center" data-aos="fade-up" data-aos-delay="300">
                        <div class="process-step bg-dark mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle border border-secondary"
                            style="width:80px; height:80px;">
                            <span class="h4 mb-0 text-primary">03</span>
                        </div>
                        <h5 class="mb-2">Build</h5>
                        <p class="text-white small px-2">Agile development with clean, efficient code.</p>
                    </div>

                    <div class="col-lg col-md-6 mb-4 mb-lg-0 text-center" data-aos="fade-up" data-aos-delay="400">
                        <div class="process-step bg-dark mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle border border-secondary"
                            style="width:80px; height:80px;">
                            <span class="h4 mb-0 text-primary">04</span>
                        </div>
                        <h5 class="mb-2">Deploy</h5>
                        <p class="text-white small px-2">Seamless launch and environment configuration.</p>
                    </div>

                    <div class="col-lg col-md-6 mb-4 mb-lg-0 text-center" data-aos="fade-up" data-aos-delay="500">
                        <div class="process-step bg-dark mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle border border-secondary"
                            style="width:80px; height:80px;">
                            <span class="h4 mb-0 text-primary">05</span>
                        </div>
                        <h5 class="mb-2">Scale</h5>
                        <p class="text-white small px-2">Continuous improvement and feature expansion.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Social Proof (Testimonials) -->
        <section class="section-padding bg-dark" id="testimonials">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="section-subtitle">Success Stories</span>
                    <h2 class="section-title">Trusted by Industry Leaders</h2>
                </div>

                <?php
                require_once '../../models/success_stories_model.php';
                $stories = getAllSuccessStories();
                ?>

                <?php if (empty($stories)): ?>
                    <div class="text-center text-muted italic my-5">More success stories coming soon.</div>
                <?php else: ?>
                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-aos="fade-up">
                        <div class="carousel-inner">
                            <?php foreach ($stories as $index => $story): ?>
                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                    <div class="d-flex flex-column align-items-center text-center">
                                        <?php if (!empty($story['image'])): ?>
                                            <div class="mb-4 rounded-circle overflow-hidden shadow-sm" style="width: 100px; height: 100px; border: 3px solid rgba(0,212,255,0.3);">
                                                <img src="../../<?= htmlspecialchars($story['image']) ?>" alt="<?= htmlspecialchars($story['title']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        <?php else: ?>
                                            <div class="mb-4 text-warning">
                                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <h4 class="text-info mb-3">"<?= htmlspecialchars($story['title']) ?>"</h4>
                                        <p class="lead fst-italic mb-4 w-75 mx-auto text-light">
                                            <?= htmlspecialchars($story['excerpt']) ?>
                                        </p>
                                        
                                        <div>
                                            <h6 class="mb-0 text-white">
                                                <?= !empty($story['author_name']) ? htmlspecialchars($story['author_name']) : htmlspecialchars($story['category']) ?>
                                            </h6>
                                            <small class="text-primary text-uppercase letter-spacing-1">
                                                <?= !empty($story['author_position']) ? htmlspecialchars($story['author_position']) . ' &bull; ' : '' ?> 
                                                <?= date('F j, Y', strtotime($story['story_date'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($stories) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- CTA Section -->
        <section id="contact" class="section-padding text-center position-relative overflow-hidden">
            <div class="hero-bg-glow" style="bottom:-200px; left:50%; transform:translateX(-50%); top:auto;"></div>
            <div class="container position-relative z-1">
                <div class="col-lg-8 mx-auto" data-aos="zoom-in">
                    <h2 class="display-4 fw-bold mb-4 text-primary">Ready to Build the Future?</h2>
                    <p class="lead text-white mb-5">Let's discuss how we can help you achieve your digital goals with a
                        free consultation.</p>
                    <a href="login.php" class="btn btn-primary btn-lg rounded-pill px-5 py-3">
                        Start Your Project <i class="fas fa-paper-plane ms-2"></i>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <?php include 'templates/footer.php'; ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        <?php
        require_once __DIR__ . '/../../models/setting_model.php';
        $siteCurrency = getSystemSetting('currency', '$');
        ?>
        const SITE_CURRENCY = '<?= htmlspecialchars($siteCurrency) ?>';

        $(document).ready(function() {
            let servicesData = [];
            loadServices();

            function loadServices() {
                $.ajax({
                    url: 'actions/get_services.php',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            servicesData = response.services;
                            renderServices(response.services.slice(0, 6));
                        } else {
                            $('#services-container').html('<div class="col-12 text-center text-danger">Failed to load services.</div>');
                        }
                    },
                    error: function() {
                        $('#services-container').html('<div class="col-12 text-center text-danger">Error connecting to server.</div>');
                    }
                });
            }

            function renderServices(services) {
                const container = $('#services-container');
                container.empty();

                if (services.length === 0) {
                    container.html('<div class="col-12 text-center">No services available at the moment.</div>');
                    return;
                }

                services.forEach((service, index) => {
                    const delay = (index % 3 + 1) * 100;
                    const iconClass = service.icon || 'fas fa-cog';
                    
                    const name = service.name;
                    const description = service.description || '';

                    const card = `
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="${delay}">
                            <div class="service-card">
                                <div class="mb-4">
                                    <i class="${iconClass} service-icon"></i>
                                </div>
                                <h4>${name}</h4>
                                <p class="line-clamp-3">${description}</p>
                                <a href="javascript:void(0)" onclick="viewService(${service.id})" class="service-link">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    `;
                    container.append(card);
                });

                // Re-initialize AOS
                AOS.refresh();
            }

            // Global function for onclick
            window.viewService = function(id) {
                const s = servicesData.find(item => item.id == id);
                if (!s) return;

                $('#modalServiceName').text(s.name);
                $('#modalServiceTitle').text(s.name);
                $('#modalServiceCategory').text(s.category || 'Service');
                $('#modalServiceDescription').text(s.description || 'No description available.');
                $('#modalServicePrice').text(s.price ? SITE_CURRENCY + parseFloat(s.price).toLocaleString() : 'Custom Quote');
                $('#modalServiceDuration').text(s.duration || 'TBD');
                
                // Image
                if (s.image) {
                    $('#modalServiceImage').attr('src', '../../' + s.image).show();
                } else {
                    $('#modalServiceImage').hide();
                }

                // Features
                let featuresHtml = '';
                if (s.features) {
                    try {
                        const features = JSON.parse(s.features);
                        if (Array.isArray(features)) {
                            features.forEach(f => {
                                featuresHtml += `<li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>${f}</li>`;
                            });
                        }
                    } catch (e) {
                        featuresHtml = '<li>' + s.features + '</li>';
                    }
                }
                $('#modalServiceFeatures').html(featuresHtml || '<li class="text-white-50 italic">Contact us for more details.</li>');

                const modal = new bootstrap.Modal(document.getElementById('serviceDetailModal'));
                modal.show();
            };

            // Existing Typewriter effect (if any) or other JS
            const typewriter = document.getElementById('typewriter-output');
            if (typewriter) {
                const text = "We transform your vision into reality...";
                let i = 0;
                function type() {
                    if (i < text.length) {
                        typewriter.innerHTML += text.charAt(i);
                        i++;
                        setTimeout(type, 50);
                    }
                }
                type();
            }
        });

        // ── Load Home Projects ─────────────────────────────────────────
        $.ajax({
            url: 'actions/get_projects.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                const container = $('#home-projects-container');
                container.empty();

                if (!response.success || !response.projects || response.projects.length === 0) {
                    container.html('<div class="col-12 text-center text-white-50 py-5"><i class="fas fa-folder-open fa-2x mb-3 d-block opacity-50"></i>No projects to show yet.</div>');
                    return;
                }

                const projects = response.projects.slice(0, 6); // show max 6 on homepage

                projects.forEach((project, index) => {
                    const delay = (index % 3 + 1) * 100;

                    // Build tags
                    let tagsHtml = '';
                    const tags = project.tags || [];
                    tags.slice(0, 3).forEach(tag => { tagsHtml += `<span class="tech-tag">${tag}</span>`; });
                    if (!tags.length && project.tech_stacks && project.tech_stacks.length) {
                        project.tech_stacks.slice(0, 3).forEach(ts => { tagsHtml += `<span class="tech-tag">${ts.name}</span>`; });
                    }
                    if (!tagsHtml) tagsHtml = '<span class="tech-tag">Project</span>';

                    // Image or placeholder
                    let imgHtml = project.image
                        ? `<img src="../../${project.image}" alt="${project.name}" class="project-img">`
                        : `<div style="height:100%;background:rgba(112,0,255,0.1);display:flex;align-items:center;justify-content:center;"><i class="fas fa-laptop-code fa-3x text-primary opacity-50"></i></div>`;

                    const description = project.description ? project.description.substring(0, 120) + (project.description.length > 120 ? '...' : '') : '';

                    const card = `
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="${delay}">
                            <div class="project-card">
                                <div class="project-img-container">
                                    ${imgHtml}
                                    <div class="project-overlay">
                                        <a href="projects.php" class="btn btn-primary rounded-pill mb-3">View Details</a>
                                    </div>
                                </div>
                                <div class="project-content">
                                    <div class="mb-3">${tagsHtml}</div>
                                    <h4>${project.name}</h4>
                                    <p>${description}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(card);
                });

                AOS.refresh();
            },
            error: function() {
                $('#home-projects-container').html('<div class="col-12 text-center text-danger py-4"><i class="fas fa-exclamation-triangle me-2"></i>Failed to load projects.</div>');
            }
        });
    </script>
</body>

</html>