<?php
// PHP services array removed - fetching dynamically via AJAX
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Reyal Solutions</title>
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
            mb: 25px;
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
    </style>
</head>

<body class="bg-dark text-white">

    <?php include 'templates/navbar.php'; ?>

    <!-- Main Content -->
    <main>
       
        <!-- Services Grid -->
        <section class="section-padding bg-dark" id="services">
            <div class="container">
                 <div class="container hero-content text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8" data-aos="fade-up">
                        <span class="section-subtitle">Our Expertise</span>
                        <h1 class="hero-title mb-4">World-Class <span class="text-primary">Digital</span> Services</h1>
                        <p class="hero-subtitle mx-auto">
                            Transforming businesses through innovative technology, expert guidance, and scalable solutions.
                        </p>
                    </div>
                </div>
            </div>
                <div class="row g-4" id="services-container">
                    <!-- Skeleton Loader -->
                    <?php for($i=0; $i<6; $i++): ?>
                    <div class="col-md-6 col-lg-4 skeleton-item">
                        <div class="skeleton-card">
                            <div class="skeleton-icon mb-4"></div>
                            <div class="skeleton-title"></div>
                            <div class="skeleton-text"></div>
                            <div class="skeleton-text" style="width: 85%;"></div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <!-- Service Modal -->
        <div class="modal fade" id="serviceDetailModal" tabindex="-1" aria-hidden="true">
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

        <!-- CTA Section -->
        <section id="contact" class="section-padding text-center position-relative overflow-hidden">
            <div class="hero-bg-glow" style="bottom:-200px; left:50%; transform:translateX(-50%); top:auto;"></div>
            <div class="container position-relative z-1">
                <div class="col-lg-8 mx-auto" data-aos="zoom-in">
                    <h2 class="display-4 fw-bold mb-4 text-primary">Need a Custom Solution?</h2>
                    <p class="lead text-white mb-5">Our experts are ready to help you navigate your digital transformation journey.</p>
                    <a href="login.php" class="btn btn-primary btn-lg rounded-pill px-5 py-3">
                        Book a Consultation <i class="fas fa-paper-plane ms-2"></i>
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
                            renderServices(response.services);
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
        });
    </script>
</body>

</html>
