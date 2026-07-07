<?php
$pricingPlans = [
    [
        'name' => 'Basic Plan',
        'price' => '$49',
        'period' => '/month',
        'icon' => 'fas fa-paper-plane',
        'description' => 'Perfect for small businesses and startups looking to establish a digital presence.',
        'features' => [
            'Basic Web & Mobile App Starter',
            'Shared Hosting Included',
            'IT Consulting (1hr/mo)',
            'Group Tutoring Access',
            'Basic Tech Support'
        ],
        'buttonText' => 'Get Started',
        'link' => 'login.php',
        'featured' => false
    ],
    [
        'name' => 'Pro Plan',
        'price' => '$149',
        'period' => '/month',
        'icon' => 'fas fa-rocket',
        'description' => 'Ideal for growing companies needing advanced features and dedicated support.',
        'features' => [
            'Premium Web & Mobile Apps',
            'VPS Hosting & Deployment',
            'Hardware & Software Support',
            'Cloud Solutions Setup',
            'Priority 24/7 IT Consulting'
        ],
        'buttonText' => 'Choose Pro',
        'link' => 'login.php',
        'featured' => true
    ],
    [
        'name' => 'Enterprise',
        'price' => 'Custom',
        'period' => '',
        'icon' => 'fas fa-building',
        'description' => 'Tailored solutions for large organizations with complex scalable requirements.',
        'features' => [
            'Custom Software Development',
            'Full AI Integration',
            'Cyber Security Audits',
            'Dedicated Cloud Infrastructure',
            'Enterprise Hardware Maintenance'
        ],
        'buttonText' => 'Contact Us',
        'link' => 'contact.php',
        'featured' => false
    ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing Plans | Reyal Solutions</title>
    <?php include 'templates/links.php'; ?>
</head>

<body class="bg-dark text-white">

    <?php include 'templates/navbar.php'; ?>

    <!-- Main Content -->
    <main>
       
        <!-- Pricing Grid -->
        <section class="section-padding bg-dark" id="pricing">
            <div class="container">
                <div class="container hero-content text-center mb-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-8" data-aos="fade-up">
                            <span class="section-subtitle">Flexible Plans</span>
                            <h1 class="hero-title mb-4">Transparent <span class="text-primary">Pricing</span></h1>
                            <p class="hero-subtitle mx-auto">
                                Choose the perfect plan that aligns with your business goals and scales as you grow.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4 justify-content-center align-items-center">
                    <?php foreach ($pricingPlans as $index => $plan): ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                            <div class="pricing-card <?php echo $plan['featured'] ? 'featured-plan' : ''; ?>">
                                <?php if ($plan['featured']): ?>
                                    <div class="popular-badge">Most Popular</div>
                                <?php endif; ?>
                                <i class="<?php echo $plan['icon']; ?> pricing-icon"></i>
                                <h4><?php echo $plan['name']; ?></h4>
                                <h2 class="display-4 fw-bold text-white mb-0">
                                    <?php echo $plan['price']; ?><span class="fs-5 text-primary fw-normal"><?php echo $plan['period']; ?></span>
                                </h2>
                                <p class="mt-3"><?php echo $plan['description']; ?></p>
                                
                                <ul class="list-unstyled pricing-features mt-4 mb-5">
                                    <?php foreach ($plan['features'] as $feature): ?>
                                        <li><i class="fas fa-check-circle text-primary me-2"></i> <?php echo $feature; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <a href="<?php echo $plan['link']; ?>" class="btn <?php echo $plan['featured'] ? 'btn-primary cta-glow text-white border-0' : 'btn-outline-light'; ?> w-100 rounded-pill py-2 fw-semibold btn-icon-transition">
                                    <?php echo $plan['buttonText']; ?> <i class="fas fa-arrow-right ms-2 btn-icon-transition"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section id="contact" class="section-padding text-center position-relative overflow-hidden">
            <div class="hero-bg-glow" style="bottom:-200px; left:50%; transform:translateX(-50%); top:auto;"></div>
            <div class="container position-relative z-1">
                <div class="col-lg-8 mx-auto" data-aos="zoom-in">
                    <h2 class="display-4 fw-bold mb-4 text-primary">Need a Custom Quote?</h2>
                    <p class="lead text-white mb-5">Our team is ready to discuss your unique project requirements and provide a tailored proposal.</p>
                    <a href="login.php" class="btn btn-primary btn-lg rounded-pill px-5 py-3 cta-glow text-white border-0">
                        Contact Sales <i class="fas fa-paper-plane ms-2"></i>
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
</body>

</html>
