<?php
$founder_stories = [
    ['name' => 'John', 'title' => 'Before the team met — we were each already building our own empires.', 'desc' => 'John was scaling a tech consultancy from a small studio to enterprise clients.', 'img' => 'https://i.pravatar.cc/400?u=john'],
    ['name' => 'Sarah', 'title' => 'Founder story 2', 'desc' => 'Sarah led product teams at global startups before joining forces.', 'img' => 'https://i.pravatar.cc/400?u=sarah'],
    ['name' => 'Michael', 'title' => 'Founder story 3', 'desc' => 'Michael built and sold two SaaS companies before co-founding Reyal.', 'img' => 'https://i.pravatar.cc/400?u=michael'],
    ['name' => 'Alex', 'title' => 'Founder story 4', 'desc' => 'Alex brought deep expertise in AI and automation from research labs.', 'img' => 'https://i.pravatar.cc/400?u=alex'],
    ['name' => 'Jordan', 'title' => 'Founder story 5', 'desc' => 'Jordan connected the dots and brought the vision to life.', 'img' => 'https://i.pravatar.cc/400?u=jordan'],
];

$founders_team = [
    ['name' => 'John Reyal', 'role' => 'CEO & Co-Founder', 'img' => 'https://i.pravatar.cc/300?u=john'],
    ['name' => 'Sarah Smith', 'role' => 'CTO & Co-Founder', 'img' => 'https://i.pravatar.cc/300?u=sarah'],
    ['name' => 'Michael Chen', 'role' => 'CMO & Co-Founder', 'img' => 'https://i.pravatar.cc/300?u=michael'],
    ['name' => 'Alex Rivera', 'role' => 'Head Developer & Co-Founder', 'img' => 'https://i.pravatar.cc/300?u=alex'],
];

$creative_team = [
    ['name' => 'Elena Rodriguez', 'role' => 'Lead UI/UX Designer', 'img' => 'https://i.pravatar.cc/300?u=elena'],
    ['name' => 'David Wilson', 'role' => 'Senior Developer', 'img' => 'https://i.pravatar.cc/300?u=david'],
    ['name' => 'Jessica Lee', 'role' => 'Content Strategist', 'img' => 'https://i.pravatar.cc/300?u=jessica'],
];

$vision_cards = [
    ['title' => 'Intelligent Systems at Scale', 'desc' => 'From startups needing clean architecture to enterprises ready to scale — we build software that grows with you.', 'icon' => 'fas fa-layer-group'],
    ['title' => 'The Tech Backbone of Tomorrow', 'desc' => 'We deliver the scalable software and AI integration that lets ambitious teams ship fast and stay secure.', 'icon' => 'fas fa-rocket'],
    ['title' => 'Future-Proof Digital Strategies', 'desc' => 'Empowering teams with the tools, systems, and clarity to run their digital operations with confidence.', 'icon' => 'fas fa-user-tie'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Reyal Solutions</title>
    <?php include 'templates/links.php'; ?>
</head>
<body class="bg-dark text-white">
    <?php include 'templates/navbar.php'; ?>

    <main class="page-about">
        <!-- 1. What is Reyal Solutions? -->
        <section class="section-padding bg-dark about-intro" id="about">
            <div class="container text-center" data-aos="fade-up">
                <span class="section-subtitle">Who We Are</span>
                <h1 class="about-hero-title fw-bold mb-4">What is <span class="text-primary">Reyal Solutions</span>?</h1>
                <p class="lead text-white-50 mx-auto mb-5 about-intro-lead">
                    We are a collective of innovators, engineers, and creatives dedicated to bridging the gap between complex technology and meaningful human experiences.
                </p>
                <div class="row justify-content-center g-3 g-md-4">
                    <div class="col-12 col-lg-10">
                        <div class="video-frame shadow-lg position-relative">
                            <div class="ratio ratio-16x9">
                                <div class="bg-black d-flex align-items-center justify-content-center text-primary video-placeholder" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1510511459019-5dee997ddfdf?auto=format&fit=crop&w=1200') center/cover;">
                                    <button type="button" class="btn btn-link text-primary p-0 border-0 video-play-btn" aria-label="Play video">
                                        <i class="fas fa-play-circle display-1 mb-3" style="font-size: 4rem;"></i>
                                        <h3 class="text-white mt-2">Play Video</h3>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. How Reyal Solutions Was Born (Founder stories carousel) -->
        <section class="section-padding position-relative overflow-hidden about-milestones" id="how-born">
            <div class="hero-bg-glow-2" style="top: 20%; left: -10%;"></div>
            <div class="container">
                <div class="row justify-content-center text-center mb-4 mb-md-5" data-aos="fade-up">
                    <div class="col-12 col-lg-8">
                        <span class="section-subtitle">Our History</span>
                        <h2 class="section-title mb-3 mb-md-4">How Reyal Solutions Was Born</h2>
                        <p class="text-white-50 lead">The journey from a vision to a global reality.</p>
                    </div>
                </div>
            </div>
            <div class="container-fluid about-carousel-wrap px-0" data-aos="fade-up" data-aos-delay="200">
                <div id="founderStoriesCarousel" class="carousel slide peek-carousel milestone-carousel founder-stories-carousel" data-bs-interval="false">
                    <div class="carousel-inner">
                        <?php foreach ($founder_stories as $i => $story): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <div class="milestone-item">
                                <div class="milestone-img-box founder-story-photo mx-auto mb-4">
                                    <img src="<?= htmlspecialchars($story['img']) ?>" alt="<?= htmlspecialchars($story['name']) ?>" class="img-fluid">
                                </div>
                                <div class="milestone-content text-center">
                                    <h3 class="text-primary mb-3"><?= htmlspecialchars($story['name']) ?></h3>
                                    <p class="milestone-desc mx-auto fw-semibold text-white"><?= htmlspecialchars($story['title']) ?></p>
                                    <p class="milestone-desc mx-auto text-white-50"><?= htmlspecialchars($story['desc']) ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#founderStoriesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#founderStoriesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    <div class="carousel-indicators">
                        <?php foreach ($founder_stories as $i => $s): ?>
                        <button type="button" data-bs-target="#founderStoriesCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Founder's Story Line (headline) -->
        <section class="section-padding bg-black border-top border-bottom border-secondary border-opacity-10 about-founder">
            <div class="container text-center">
                <div class="row justify-content-center" data-aos="zoom-in">
                    <div class="col-12 col-lg-10">
                        <p class="section-subtitle mb-2">A Vision from the Top</p>
                        <h2 class="founder-title mb-4 mb-md-5">
                            "We don't just write code — we build the digital foundation for the next generation."
                        </h2>
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="text-start">
                                <h4 class="mb-0 text-white">Reyal S.</h4>
                                <small class="text-primary">Founder & Visionary</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. And from there, we launched Reyal Solutions -->
        <section class="section-padding py-4 py-md-5" id="about">
            <div class="container text-center">
                <h2 class="section-title mb-0" data-aos="fade-up">And from there, we launched <span class="text-primary">Reyal Solutions</span></h2>
            </div>
        </section>

        <!-- 5. Meet Our Team -->
        <section class="section-padding about-team" id="about">
            <div class="container">
                <div class="text-center mb-4 mb-md-5" data-aos="fade-up">
                    <span class="section-subtitle">The Brains</span>
                    <h2 class="section-title">Meet Our Team</h2>
                    <p class="text-white-50 lead mx-auto mt-3" style="max-width: 640px;">
                        Engineers, growth hackers, designers, strategists — built by operators, not just coders. Get to know the people behind the build.
                    </p>
                </div>
                <ul class="nav nav-pills justify-content-center flex-wrap gap-2 mb-4 mb-md-5 about-tabs" id="teamTabs" role="tablist" data-aos="fade-up">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="founders-tab" data-bs-toggle="pill" data-bs-target="#founders" type="button" role="tab">The Founders</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="creative-tab" data-bs-toggle="pill" data-bs-target="#creative" type="button" role="tab">Creative Team</button>
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="teamTabsContent" data-aos="fade-up">
                <div class="tab-pane fade show active" id="founders" role="tabpanel">
                    <div class="container-fluid px-0">
                        <div id="foundersCarousel" class="carousel slide peek-carousel founders-carousel" data-bs-interval="false">
                            <div class="carousel-inner">
                                <?php foreach ($founders_team as $i => $member): ?>
                                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                    <div class="team-carousel-item">
                                        <div class="team-card mx-auto">
                                            <div class="team-img-box">
                                                <img src="<?= htmlspecialchars($member['img']) ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                                            </div>
                                            <div class="team-info text-center">
                                                <h3 class="text-white mb-2"><?= htmlspecialchars($member['name']) ?></h3>
                                                <p class="text-primary fw-bold mb-3"><?= htmlspecialchars($member['role']) ?></p>
                                                <p class="text-white-50 small px-2">Leading with vision and innovation to drive digital transformation.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#foundersCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#foundersCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="creative" role="tabpanel">
                    <div class="container-fluid px-0">
                        <div id="creativeCarousel" class="carousel slide peek-carousel creative-carousel" data-bs-interval="false">
                            <div class="carousel-inner">
                                <?php foreach ($creative_team as $i => $member): ?>
                                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                    <div class="team-carousel-item">
                                        <div class="team-card mx-auto">
                                            <div class="team-img-box">
                                                <img src="<?= htmlspecialchars($member['img']) ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                                            </div>
                                            <div class="team-info text-center">
                                                <h3 class="text-white mb-2"><?= htmlspecialchars($member['name']) ?></h3>
                                                <p class="text-primary fw-bold mb-3"><?= htmlspecialchars($member['role']) ?></p>
                                                <p class="text-white-50 small px-2">Bringing ideas to life through world-class design and engineering.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#creativeCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#creativeCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. The Vision -->
        <section class="section-padding position-relative overflow-hidden about-strategy" id="vision">
            <div class="hero-bg-glow" style="top: 50%; left: -10%; opacity: 0.3;"></div>
            <div class="container">
                <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
                    <div class="col-lg-10">
                        <span class="section-subtitle">Our North Star</span>
                        <h2 class="section-title mb-4">The Vision</h2>
                        <p class="text-white-50 lead">
                            From startups building their first product… to established teams ready to scale with intelligent software and AI…
                        </p>
                    </div>
                </div>
                <div class="row g-3 g-md-4">
                    <?php foreach ($vision_cards as $i => $card): ?>
                    <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="<?= ($i + 1) * 100 ?>">
                        <div class="strategy-card vision-card">
                            <div class="strategy-icon-box">
                                <i class="<?= htmlspecialchars($card['icon']) ?>"></i>
                            </div>
                            <h4><?= htmlspecialchars($card['title']) ?></h4>
                            <p class="text-white-50"><?= htmlspecialchars($card['desc']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 7. What Makes Us Different -->
        <section class="section-padding position-relative overflow-hidden about-different">
            <div class="hero-bg-glow" style="bottom: -10%; right: -5%;"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6 order-2 order-lg-1" data-aos="fade-right">
                        <h2 class="section-title mb-3 mb-md-4">What Makes Us Different?</h2>
                        <p class="text-white-50 mb-4">
                            We don't just sell services; we sell results. Our approach is defined by:
                        </p>
                        <div class="d-flex flex-column flex-sm-row flex-sm-nowrap gap-3 gap-sm-0 mb-4 about-feature-row">
                            <div class="feature-icon-box flex-shrink-0 me-0 me-sm-3"><i class="fas fa-check"></i></div>
                            <div class="flex-grow-1">
                                <h5>Hyper-Personalization</h5>
                                <p class="small text-white-50 mb-0">Every line of code is tailored to your specific business DNA.</p>
                            </div>
                        </div>
                        <div class="d-flex flex-column flex-sm-row flex-sm-nowrap gap-3 gap-sm-0 about-feature-row">
                            <div class="feature-icon-box flex-shrink-0 me-0 me-sm-3"><i class="fas fa-infinity"></i></div>
                            <div class="flex-grow-1">
                                <h5>Infinite Scalability</h5>
                                <p class="small text-white-50 mb-0">We build systems that don't just work today, but evolve with your future.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 mt-4 mt-lg-0 order-1 order-lg-2 mb-4 mb-lg-0" data-aos="fade-left">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800" alt="Team collaboration" class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-20 about-different-img">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'templates/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
