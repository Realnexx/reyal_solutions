<?php require_once '../../core/config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Projects | Reyal Solutions</title>
    <?php include 'templates/links.php'; ?>
    <style>
        /* ── Skeleton loader ─────────────────────────── */
        .skeleton-card {
            background: rgba(15, 20, 35, 0.75);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(0, 212, 255, 0.12);
            position: relative;
        }
        .skeleton-img { width: 100%; height: 220px; background: rgba(255,255,255,0.06); }
        .skeleton-body { padding: 20px; }
        .skeleton-tag { width: 60px; height: 20px; border-radius: 20px; background: rgba(255,255,255,0.1); display: inline-block; margin-right: 6px; }
        .skeleton-title { width: 70%; height: 22px; border-radius: 4px; background: rgba(255,255,255,0.1); margin: 12px 0 10px; }
        .skeleton-text { width: 100%; height: 14px; border-radius: 4px; background: rgba(255,255,255,0.07); margin-bottom: 8px; }
        .skeleton-card::after {
            content: ""; position: absolute; top: 0; right: 0; bottom: 0; left: 0;
            transform: translateX(-100%);
            background-image: linear-gradient(90deg, transparent 0, rgba(255,255,255,0.07) 30%, rgba(255,255,255,0.14) 60%, transparent);
            animation: shimmer 1.8s infinite;
        }
        @keyframes shimmer { 100% { transform: translateX(100%); } }

        /* ── Project cards (overrides) ───────────────── */
        .project-card {
            background: rgba(13, 18, 30, 0.85) !important;
            border-color: rgba(0, 212, 255, 0.12) !important;
        }
        .project-card h4 { color: #ffffff !important; font-weight: 700; }
        .project-card p   { color: #c8d6e5 !important; font-size: 0.95rem; line-height: 1.65; }
        .project-img {
            object-fit: contain !important;
            background-color: rgba(112, 0, 255, 0.05);
            padding: 10px;
        }

        /* ── Status / priority badges ────────────────── */
        .project-status-badge {
            font-size: 0.68rem; padding: 0.3em 0.85em;
            border-radius: 20px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        /* ── Tech tags in modal ──────────────────────── */
        .tech-tag-sm {
            display: inline-block;
            background: rgba(112, 0, 255, 0.22);
            border: 1px solid rgba(112, 0, 255, 0.45);
            color: #c9b3ff;
            border-radius: 20px; padding: 4px 12px;
            font-size: 0.74rem; font-weight: 600; margin: 3px;
        }

        /* ── Progress bar ────────────────────────────── */
        .progress-bar-custom { height: 6px; border-radius: 3px; background: linear-gradient(90deg, #7000ff, #00d4ff); }
        .progress-track { background: rgba(255,255,255,0.12); border-radius: 3px; height: 6px; }

        /* ── No-image placeholder ────────────────────── */
        .project-placeholder { background: rgba(112,0,255,0.1); display:flex; align-items:center; justify-content:center; height:220px; }

        /* ── Modal ───────────────────────────────────── */
        #projectDetailModal .modal-content {
            background: #0d1220 !important;
            border: 1px solid rgba(0, 212, 255, 0.2) !important;
        }
        #projectDetailModal .modal-header { background: rgba(0,0,0,0.3); }
        #projectDetailModal .modal-title { color: #ffffff; font-weight: 700; }
        #projectDetailModal p { color: #c8d6e5 !important; line-height: 1.7; }
        .modal-meta-label { font-size: 0.63rem; letter-spacing: 1px; font-weight: 700; text-transform: uppercase; color: #7a96b0; margin-bottom: 4px; }
        .modal-meta-value { color: #e2eaf2; font-weight: 500; }

        /* ── Line clamp ──────────────────────────────── */
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

        /* ── Filter tabs ─────────────────────────────── */
        .filter-btn { font-weight: 600; font-size: 0.88rem; transition: all 0.25s; }
        .filter-btn:not(.active) { color: #c8d6e5 !important; border-color: rgba(255,255,255,0.2) !important; }
    </style>
</head>

<body class="bg-dark text-white">

    <?php include 'templates/navbar.php'; ?>

    <main>
        <!-- Projects Grid -->
        <section id="projects" class="section-padding bg-dark">
            <div class="container">
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8" data-aos="fade-up">
                        <span class="section-subtitle">Case Studies</span>
                        <h1 class="hero-title mb-4">Building <span class="text-primary">Impactful</span> Digital Products</h1>
                        <p class="hero-subtitle mx-auto">
                            A showcase of our technical excellence and creative problem-solving across various industries.
                        </p>
                    </div>
                </div>

                <!-- Filter Tabs -->
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" id="filter-tabs" data-aos="fade-up">
                    <button class="btn btn-primary rounded-pill px-4 filter-btn active" data-filter="all">All Projects</button>
                </div>

                <div class="row g-4" id="projects-container">
                    <!-- Skeleton loaders -->
                    <?php for($i=0; $i<6; $i++): ?>
                    <div class="col-lg-4 col-md-6 skeleton-item">
                        <div class="skeleton-card position-relative">
                            <div class="skeleton-img"></div>
                            <div class="skeleton-body">
                                <div><span class="skeleton-tag"></span><span class="skeleton-tag"></span></div>
                                <div class="skeleton-title"></div>
                                <div class="skeleton-text"></div>
                                <div class="skeleton-text" style="width:80%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>

                <div class="row mt-5 d-none" id="no-projects-msg">
                    <div class="col-12 text-center text-white-50">
                        <i class="fas fa-folder-open fs-1 mb-3 d-block opacity-50"></i>
                        No projects found.
                    </div>
                </div>
            </div>
        </section>

        <!-- Project Detail Modal -->
        <div class="modal fade" id="projectDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content text-white">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalProjectName">Project Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="row g-0">
                            <div class="col-lg-5">
                                <img src="" id="modalProjectImage" class="img-fluid w-100 object-fit-cover" style="min-height: 300px; max-height: 420px; background: rgba(112,0,255,0.1);">
                            </div>
                            <div class="col-lg-7 p-4">
                                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                                    <span id="modalProjectStatus" class="project-status-badge bg-success text-white">Active</span>
                                    <span id="modalProjectPriority" class="project-status-badge bg-warning text-dark">Medium</span>
                                    <span style="color:#a0b9cc; font-size:0.85rem;" id="modalProjectService"></span>
                                </div>

                                <h3 class="fw-bold mb-2" id="modalProjectTitle">Project Name</h3>
                                <p class="mb-4" id="modalProjectDescription"></p>

                                <div class="mb-4">
                                    <h6 class="text-uppercase small fw-bold mb-2" style="color:#00d4ff; letter-spacing:1px;">Technologies</h6>
                                    <div id="modalProjectTechStack"></div>
                                </div>

                                <div class="mb-4">
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span style="color:#a0b9cc;">Progress</span>
                                        <span id="modalProjectProgressLabel" class="fw-bold" style="color:#00d4ff;">0%</span>
                                    </div>
                                    <div class="progress-track">
                                        <div class="progress-bar-custom" id="modalProjectProgress" style="width:0%;"></div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="modal-meta-label">Client</div>
                                        <div class="modal-meta-value" id="modalProjectClient">—</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="modal-meta-label">Budget</div>
                                        <div class="modal-meta-value" id="modalProjectBudget">—</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="modal-meta-label">Start Date</div>
                                        <div class="modal-meta-value" id="modalProjectStart">—</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="modal-meta-label">End Date</div>
                                        <div class="modal-meta-value" id="modalProjectEnd">—</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-color: rgba(0,212,255,0.15);">
                        <a href="login.php" class="btn btn-primary rounded-pill px-4">Start a Similar Project <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <section id="contact" class="section-padding text-center position-relative overflow-hidden">
            <div class="hero-bg-glow" style="bottom:-200px; left:50%; transform:translateX(-50%); top:auto;"></div>
            <div class="container position-relative z-1">
                <div class="col-lg-8 mx-auto" data-aos="zoom-in">
                    <h2 class="display-4 fw-bold mb-4 text-primary">Have a Vision in Mind?</h2>
                    <p class="lead text-white mb-5">Let's turn your idea into a successful digital product together.</p>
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
    $(document).ready(function() {
        let allProjects = [];
        let activeFilter = 'all';

        loadProjects();

        function loadProjects() {
            $.ajax({
                url: 'actions/get_projects.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        allProjects = response.projects;
                        buildFilterTabs(response.projects);
                        renderProjects(response.projects);
                    } else {
                        showError();
                    }
                },
                error: function() { showError(); }
            });
        }

        function buildFilterTabs(projects) {
            const statuses = [...new Set(projects.map(p => p.status ? p.status.charAt(0).toUpperCase() + p.status.slice(1) : ''))].filter(Boolean);
            const tabsContainer = $('#filter-tabs');
            statuses.forEach(status => {
                tabsContainer.append(`<button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="${status.toLowerCase()}">${status}</button>`);
            });

            $(document).on('click', '.filter-btn', function() {
                $('.filter-btn').removeClass('active').removeClass('btn-primary').addClass('btn-outline-light');
                $(this).addClass('active btn-primary').removeClass('btn-outline-light');
                activeFilter = $(this).data('filter');
                const filtered = activeFilter === 'all' ? allProjects : allProjects.filter(p => p.status && p.status.toLowerCase() === activeFilter);
                renderProjects(filtered);
            });
        }

        function renderProjects(projects) {
            const container = $('#projects-container');
            container.empty();

            if (!projects || projects.length === 0) {
                $('#no-projects-msg').removeClass('d-none');
                return;
            }
            $('#no-projects-msg').addClass('d-none');

            projects.forEach((project, index) => {
                const delay = (index % 3 + 1) * 100;

                // Build tags HTML
                let tagsHtml = '';
                const tags = project.tags || [];
                tags.forEach(tag => { tagsHtml += `<span class="tech-tag">${tag}</span>`; });

                // If no tags but has tech_stacks, use those
                if (!tags.length && project.tech_stacks && project.tech_stacks.length) {
                    project.tech_stacks.slice(0, 3).forEach(ts => {
                        tagsHtml += `<span class="tech-tag">${ts.name}</span>`;
                    });
                }

                // Image
                let imgHtml = project.image
                    ? `<img src="../../${project.image}" alt="${project.name}" class="project-img">`
                    : `<div class="project-placeholder"><i class="fas fa-laptop-code fa-3x text-primary opacity-50"></i></div>`;

                // Status color
                const statusColors = { 'active': 'success', 'completed': 'primary', 'on-hold': 'warning', 'pending': 'secondary', 'cancelled': 'danger' };
                const statusColor = statusColors[(project.status || '').toLowerCase()] || 'secondary';

                const card = `
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="${delay}" data-status="${(project.status||'').toLowerCase()}">
                        <div class="project-card">
                            <div class="project-img-container">
                                ${imgHtml}
                                <div class="project-overlay">
                                    <button onclick="viewProject(${project.id})" class="btn btn-primary rounded-pill mb-3">View Details</button>
                                </div>
                            </div>
                            <div class="project-content">
                                <div class="mb-3 d-flex flex-wrap align-items-center gap-1">
                                    ${tagsHtml || '<span class="tech-tag">Project</span>'}
                                    <span class="ms-auto badge bg-${statusColor}-subtle text-${statusColor}" style="font-size:0.65rem;">${project.status || 'Active'}</span>
                                </div>
                                <h4>${project.name}</h4>
                                <p class="line-clamp-3">${project.description || ''}</p>
                            </div>
                        </div>
                    </div>
                `;
                container.append(card);
            });

            AOS.refresh();
        }

        window.viewProject = function(id) {
            const p = allProjects.find(proj => proj.id == id);
            if (!p) return;

            $('#modalProjectName').text(p.name);
            $('#modalProjectTitle').text(p.name);
            $('#modalProjectDescription').text(p.description || 'No description available.');
            $('#modalProjectService').text(p.service_name ? `Service: ${p.service_name}` : '');

            // Status badge
            const statusColors = { 'active': 'success', 'completed': 'primary', 'on-hold': 'warning', 'pending': 'secondary', 'cancelled': 'danger' };
            const sc = statusColors[(p.status || '').toLowerCase()] || 'secondary';
            $('#modalProjectStatus').attr('class', `project-status-badge bg-${sc} text-white`).text(p.status || 'Active');

            // Priority
            const prioColors = { 'high': 'danger', 'medium': 'warning', 'low': 'info' };
            const pc = prioColors[(p.priority || '').toLowerCase()] || 'secondary';
            const prioText = p.priority ? p.priority.charAt(0).toUpperCase() + p.priority.slice(1) : 'Normal';
            $('#modalProjectPriority').attr('class', `project-status-badge bg-${pc} text-${pc === 'warning' ? 'dark' : 'white'}`).text(prioText + ' Priority');

            // Image
            if (p.image) {
                $('#modalProjectImage').attr('src', '../../' + p.image).show();
            } else {
                $('#modalProjectImage').hide();
            }

            // Tech stacks
            let techHtml = '';
            if (p.tech_stacks && p.tech_stacks.length) {
                p.tech_stacks.forEach(ts => {
                    const icon = ts.icon ? `<i class="ti ${ts.icon} me-1"></i>` : '';
                    techHtml += `<span class="tech-tag-sm">${icon}${ts.name}</span>`;
                });
            } else if (p.tags && p.tags.length) {
                p.tags.forEach(tag => { techHtml += `<span class="tech-tag-sm">${tag}</span>`; });
            } else {
                techHtml = '<span class="text-white-50 small">Not specified</span>';
            }
            $('#modalProjectTechStack').html(techHtml);

            // Progress
            const progress = parseFloat(p.progress_percentage) || 0;
            $('#modalProjectProgressLabel').text(progress + '%');
            $('#modalProjectProgress').css('width', progress + '%');

            // Meta
            $('#modalProjectClient').text(p.client_name || '—');
            $('#modalProjectBudget').text(p.budget ? '$' + parseFloat(p.budget).toLocaleString() : '—');
            $('#modalProjectStart').text(p.start_date || '—');
            $('#modalProjectEnd').text(p.end_date || '—');

            const modal = new bootstrap.Modal(document.getElementById('projectDetailModal'));
            modal.show();
        };

        function showError() {
            $('#projects-container').html('<div class="col-12 text-center text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Failed to load projects.</div>');
        }
    });
    </script>
</body>

</html>
