<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../core/helpers/functions.php';
require_once __DIR__ . '/../models/services_model.php';

$siteName = getSystemSetting('site_name', 'Reyal Solutions');

// Fetch all active services
$services = [];
try {
    $allServices = getAllServices();
    if (!empty($allServices)) {
        foreach ($allServices as $s) {
            if (isset($s['status']) && strtolower($s['status']) === 'active') {
                $services[] = $s;
            }
        }
    }
} catch (Exception $e) {
    // Fallback if query fails
}

// Fallback services if none are loaded from database
if (empty($services)) {
    $services = [
        ['id' => 1, 'name' => 'Software Development', 'icon' => 'fa-solid fa-code', 'description' => 'Custom software, web applications, SaaS platforms and more.'],
        ['id' => 2, 'name' => 'Mobile App Development', 'icon' => 'fa-solid fa-mobile-screen-button', 'description' => 'iOS, Android or cross-platform mobile applications.'],
        ['id' => 3, 'name' => 'Cloud Solutions', 'icon' => 'fa-solid fa-cloud', 'description' => 'Cloud migration, deployment, management and DevOps services.'],
        ['id' => 4, 'name' => 'Hosting & Deployment', 'icon' => 'fa-solid fa-server', 'description' => 'Website hosting, server setup, deployment and maintenance.'],
        ['id' => 5, 'name' => 'IT Consulting', 'icon' => 'fa-solid fa-lightbulb', 'description' => 'IT strategy, digital transformation, technology consulting and more.'],
        ['id' => 6, 'name' => 'Other', 'icon' => 'fa-solid fa-gears', 'description' => 'Have something else in mind? Tell us more about your needs.']
    ];
}

// Append "Other" service option if not present, to ensure completeness
$hasOther = false;
foreach ($services as $serv) {
    if (strtolower($serv['name']) === 'other' || stripos($serv['name'], 'other') !== false) {
        $hasOther = true;
        break;
    }
}
if (!$hasOther) {
    $services[] = [
        'id' => 'other-option',
        'name' => 'Other',
        'icon' => 'fa-solid fa-gears',
        'description' => 'Have something else in mind? Tell us more about your needs.'
    ];
}

// Fetch Founder & CEO dynamically for the trust block
$ceoName = '';
$ceoPosition = '';
try {
    $conn = getDBConnection();
    $resCeo = $conn->query("SELECT name, position FROM team_members WHERE category = 'founder' AND (position = 'CEO' OR position LIKE '%CEO%') LIMIT 1");
    if ($resCeo && $resCeo->num_rows > 0) {
        $ceoRow = $resCeo->fetch_assoc();
        $ceoName = $ceoRow['name'];
        $ceoPosition = $ceoRow['position'];
    }
    $conn->close();
} catch (Exception $e) {
    // Fallback
}
if (empty($ceoName)) {
    $ceoName = 'Alvin Real Golosino';
    $ceoPosition = 'CEO';
}

// Fetch all active features from DB
$featuresList = [];
try {
    $conn = getDBConnection();
    $resFeat = $conn->query("SELECT id, name FROM features WHERE is_active = 1 ORDER BY id ASC");
    if ($resFeat && $resFeat->num_rows > 0) {
        while ($row = $resFeat->fetch_assoc()) {
            $featuresList[] = $row;
        }
    }
    $conn->close();
} catch (Exception $e) {
    // Fallback if query fails
}

if (empty($featuresList)) {
    $fallbackFeats = [
        "User Authentication & Roles",
        "Database Integration",
        "Payment Gateway",
        "API Integrations",
        "Admin Panel Dashboard",
        "Reporting & Analytics",
        "E-commerce & Shopping Cart",
        "Real-time Notifications & Chat",
        "File Storage & Document Management",
        "Multilingual Support",
        "Search & Filter System",
        "Security & Compliance"
    ];
    foreach ($fallbackFeats as $fIndex => $fName) {
        $featuresList[] = ['id' => $fIndex + 1, 'name' => $fName];
    }
}

$preselectedService = isset($_GET['service']) ? trim($_GET['service']) : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Request a free customized quote for your IT development project from Reyal Solutions.">
    <title>Get Started | <?= htmlspecialchars($siteName) ?></title>

    <!-- Preload / Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome & SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light-wizard">

    <!-- Header Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Main Wizard Wrapper -->
    <main class="wizard-container-main">
        <div class="container">

            <!-- Page Title Block -->
            <div class="text-center mb-5 mt-4">
                <span class="text-primary-uppercase tracking-wider small fw-bold text-uppercase d-block mb-1">Get a
                    Quote</span>
                <h1 class="wizard-page-title fw-bold text-dark">Tell Us About Your Project</h1>
                <p class="text-muted small fs-6">Answer a few simple questions and we'll provide you with a customized
                    quote.</p>
            </div>

            <!-- Stepper Indicators -->
            <div class="wizard-stepper-row mb-5">
                <div class="stepper-connecting-line">
                    <div class="stepper-progress-fill" id="progressFill"></div>
                </div>

                <div class="stepper-step active" data-step="1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Project Type</div>
                </div>
                <div class="stepper-step" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Project Details</div>
                </div>
                <div class="stepper-step" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Features & Requirements</div>
                </div>
                <div class="stepper-step" data-step="4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Timeline & Budget</div>
                </div>
                <div class="stepper-step" data-step="5">
                    <div class="step-circle">5</div>
                    <div class="step-label">Contact Information</div>
                </div>
                <div class="stepper-step" data-step="6">
                    <div class="step-circle">6</div>
                    <div class="step-label">Review & Submit</div>
                </div>
            </div>

            <!-- Content Split Layout -->
            <div class="row g-4 justify-content-center">

                <!-- Left Main Content Card -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 p-md-5 wizard-card">

                        <form id="wizardForm">

                            <!-- Step 1: Project Type -->
                            <div class="wizard-step-section active" data-step-content="1">
                                <div class="step-header-block d-flex align-items-center gap-2 mb-3">
                                    <div class="step-header-icon-wrapper" style="padding: 8px;">
                                        <i class="fa-regular fa-folder-open text-primary"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0">Select Project Type</h5>
                                        <p class="text-muted mb-0" style="font-size: 0.82rem;">Choose the service that best fits your needs.</p>
                                    </div>
                                </div>

                                <!-- Service Select Grid -->
                                <div class="row g-2" id="serviceCardGrid">
                                    <?php foreach ($services as $service):
                                        $isSelected = (strtolower($service['name']) === strtolower($preselectedService) || stripos($service['name'], $preselectedService) !== false && !empty($preselectedService));

                                        // Pick matching icon classes
                                        $iconClass = isset($service['icon']) ? $service['icon'] : 'fa-solid fa-gears';
                                        if (stripos($service['name'], 'software') !== false)
                                            $iconClass = 'fa-solid fa-code text-primary';
                                        else if (stripos($service['name'], 'mobile') !== false || stripos($service['name'], 'app') !== false)
                                            $iconClass = 'fa-solid fa-mobile-screen-button text-success';
                                        else if (stripos($service['name'], 'cloud') !== false)
                                            $iconClass = 'fa-solid fa-cloud text-info';
                                        else if (stripos($service['name'], 'hosting') !== false || stripos($service['name'], 'deploy') !== false)
                                            $iconClass = 'fa-solid fa-server text-warning';
                                        else if (stripos($service['name'], 'consulting') !== false)
                                            $iconClass = 'fa-solid fa-lightbulb text-danger';
                                        else if (stripos($service['name'], 'security') !== false || stripos($service['name'], 'cyber') !== false)
                                            $iconClass = 'fa-solid fa-shield-halved text-dark';
                                        ?>
                                        <div class="col-12">
                                            <div class="wizard-service-option-card <?= $isSelected ? 'selected' : '' ?>"
                                                data-service-name="<?= htmlspecialchars($service['name']) ?>">
                                                <div class="option-check-indicator"><i class="fa-solid fa-circle-check"></i></div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="option-icon-box" style="width:34px;height:34px;flex-shrink:0;">
                                                        <i class="<?= htmlspecialchars($iconClass) ?>"></i>
                                                    </div>
                                                    <span class="fw-semibold text-dark" style="font-size:0.88rem;line-height:1.2;"><?= htmlspecialchars($service['name']) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" name="project_type" id="selectedProjectType"
                                    value="<?= htmlspecialchars($preselectedService) ?>" required>
                            </div>

                            <!-- Step 2: Project Details -->
                            <div class="wizard-step-section" data-step-content="2">
                                <div class="step-header-block d-flex align-items-start gap-3 mb-4">
                                    <div class="step-header-icon-wrapper">
                                        <i class="fa-regular fa-message text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-dark mb-1">Tell Us About Your Project</h4>
                                        <p class="text-muted small mb-0">Describe your project goals, scope, and
                                            specific needs to help us analyze requirements.</p>
                                    </div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="projectDetailsText" class="fw-bold text-dark small mb-2">Project
                                        Specifications & Objectives</label>
                                    <textarea class="form-control p-3 border-light-subtle" id="projectDetailsText"
                                        rows="6"
                                        placeholder="Describe what you want to build, any target systems, integrations, or challenges..."
                                        style="border-radius: 12px; font-size: 0.92rem; min-height: 160px;"
                                        required></textarea>
                                </div>
                            </div>

                            <!-- Step 3: Features & Requirements -->
                            <div class="wizard-step-section" data-step-content="3">
                                <div class="step-header-block d-flex align-items-start gap-3 mb-4">
                                    <div class="step-header-icon-wrapper">
                                        <i class="fa-solid fa-list-check text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-dark mb-1">Select Features & Requirements</h4>
                                        <p class="text-muted small mb-0">Choose the functions and core tech features
                                            your system will require.</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <?php foreach ($featuresList as $index => $feat):
                                        $safeId = 'feat_' . $feat['id'];
                                        ?>
                                        <div class="col-md-6">
                                            <div class="feature-checkbox-card">
                                                <input class="form-check-input me-3" type="checkbox"
                                                    value="<?= htmlspecialchars($feat['name']) ?>"
                                                    id="<?= htmlspecialchars($safeId) ?>">
                                                <label class="form-check-label fw-bold text-dark"
                                                    for="<?= htmlspecialchars($safeId) ?>">
                                                    <?= htmlspecialchars($feat['name']) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <!-- Other Option -->
                                    <div class="col-md-6">
                                        <div class="feature-checkbox-card" id="featOtherCard">
                                            <input class="form-check-input me-3" type="checkbox" value="Other"
                                                id="featOther">
                                            <label class="form-check-label fw-bold text-dark" for="featOther">Other /
                                                Custom Requirement</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Custom Feature Specification Input -->
                                <div class="mt-3 d-none" id="customFeatureWrapper">
                                    <label for="customFeatureInput" class="fw-bold text-dark small mb-2">Specify Custom
                                        Feature</label>
                                    <div class="consult-input-inner">
                                        <input type="text" class="consult-input-field light-input"
                                            id="customFeatureInput" name="custom_feature"
                                            placeholder="e.g. AI-powered matching system, Multi-vendor marketplace support">
                                        <i class="fa-solid fa-wand-magic-sparkles consult-input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback-inline mt-1 text-danger small d-none"
                                        id="err-customFeatureInput">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> Please specify your custom
                                        feature.
                                    </div>
                                </div>
                            </div>

                            <!-- Step 4: Timeline & Budget -->
                            <div class="wizard-step-section" data-step-content="4">
                                <div class="step-header-block d-flex align-items-start gap-3 mb-4">
                                    <div class="step-header-icon-wrapper">
                                        <i class="fa-regular fa-clock text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-dark mb-1">Timeline & Budget Scope</h4>
                                        <p class="text-muted small mb-0">Outline your target delivery schedule and
                                            financial expectations.</p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="fw-bold text-dark small mb-3">Project Budget Range</label>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="budgetRange" id="bud1"
                                                value="Under ₱50,000" checked>
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="bud1">Under
                                                ₱50,000</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="budgetRange" id="bud2"
                                                value="₱50,000 - ₱150,000">
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="bud2">₱50,000 -
                                                ₱150,000</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="budgetRange" id="bud3"
                                                value="₱150,000 - ₱500,000">
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="bud3">₱150,000 -
                                                ₱500,000</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="budgetRange" id="bud4"
                                                value="₱500,000+">
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;"
                                                for="bud4">₱500,000+</label>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="fw-bold text-dark small mb-3">Expected Project Timeline</label>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="timelineFrame" id="time1"
                                                value="Urgently (Less than 1 Month)" checked>
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="time1">Urgently
                                                (Less than 1 Month)</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="timelineFrame" id="time2"
                                                value="1 - 3 Months">
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="time2">1 - 3
                                                Months</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="timelineFrame" id="time3"
                                                value="3 - 6 Months">
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="time3">3 - 6
                                                Months</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="timelineFrame" id="time4"
                                                value="Flexible (No rush)">
                                            <label class="btn btn-outline-primary w-100 py-3 text-start px-4"
                                                style="border-radius: 12px; font-size: 0.9rem;" for="time4">Flexible (No
                                                rush)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 5: Contact Information -->
                            <div class="wizard-step-section" data-step-content="5">
                                <div class="step-header-block d-flex align-items-start gap-3 mb-4">
                                    <div class="step-header-icon-wrapper">
                                        <i class="fa-regular fa-user text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-dark mb-1">Contact Information</h4>
                                        <p class="text-muted small mb-0">Fill out your profile details. This will
                                            establish your customer account dashboard.</p>
                                    </div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="wizardFirstName">First Name</label>
                                    <div class="consult-input-inner">
                                        <input type="text" class="consult-input-field light-input" id="wizardFirstName"
                                            required placeholder="e.g. John">
                                        <i class="fa-solid fa-user consult-input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback-inline mt-1 text-danger small d-none"
                                        id="err-wizardFirstName">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> First Name is required.
                                    </div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="wizardMiddleName">Middle Name</label>
                                    <div class="consult-input-inner">
                                        <input type="text" class="consult-input-field light-input" id="wizardMiddleName"
                                            placeholder="e.g. Fitzgerald">
                                        <i class="fa-solid fa-user consult-input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback-inline mt-1 text-danger small d-none"
                                        id="err-wizardMiddleName"></div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="wizardLastName">Last Name</label>
                                    <div class="consult-input-inner">
                                        <input type="text" class="consult-input-field light-input" id="wizardLastName"
                                            required placeholder="e.g. Doe">
                                        <i class="fa-solid fa-user consult-input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback-inline mt-1 text-danger small d-none"
                                        id="err-wizardLastName">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> Last Name is required.
                                    </div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="wizardEmail">Email Address</label>
                                    <div class="consult-input-inner">
                                        <input type="email" class="consult-input-field light-input" id="wizardEmail"
                                            required placeholder="name@company.com">
                                        <i class="fa-solid fa-envelope consult-input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback-inline mt-1 text-danger small d-none"
                                        id="err-wizardEmail">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> A valid email address is
                                        required.
                                    </div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="wizardPhone">Phone Number</label>
                                    <div class="consult-input-inner">
                                        <input type="text" class="consult-input-field light-input" id="wizardPhone"
                                            placeholder="e.g. 09367613275">
                                        <i class="fa-solid fa-phone consult-input-icon"></i>
                                    </div>
                                    <div class="invalid-feedback-inline mt-1 text-danger small d-none"
                                        id="err-wizardPhone">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> Phone number must be exactly
                                        11 digits (numbers only).
                                    </div>
                                </div>

                                <div class="consult-input-wrapper">
                                    <label for="wizardCompany">Company Name</label>
                                    <div class="consult-input-inner">
                                        <input type="text" class="consult-input-field light-input" id="wizardCompany"
                                            placeholder="e.g. Apex Logistics">
                                        <i class="fa-solid fa-building consult-input-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 6: Review & Submit -->
                            <div class="wizard-step-section" data-step-content="6">
                                <div class="step-header-block d-flex align-items-start gap-3 mb-4">
                                    <div class="step-header-icon-wrapper">
                                        <i class="fa-regular fa-circle-check text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-dark mb-1">Review & Submit</h4>
                                        <p class="text-muted small mb-0">Verify your target project parameters below
                                            before requesting the quote.</p>
                                    </div>
                                </div>

                                <div class="p-3 bg-light rounded border border-light-subtle text-secondary mb-4"
                                    style="line-height: 1.8; font-size: 0.88rem;">
                                    <div class="row g-2">
                                        <div class="col-sm-4 fw-bold">Project Type:</div>
                                        <div class="col-sm-8" id="revProjectType">Not selected</div>

                                        <div class="col-sm-4 fw-bold">Budget range:</div>
                                        <div class="col-sm-8" id="revBudget">Not selected</div>

                                        <div class="col-sm-4 fw-bold">Timeline frame:</div>
                                        <div class="col-sm-8" id="revTimeline">Not selected</div>

                                        <div class="col-sm-4 fw-bold">Features list:</div>
                                        <div class="col-sm-8" id="revFeatures">None</div>

                                        <div class="col-sm-4 fw-bold">Contact Name:</div>
                                        <div class="col-sm-8" id="revName">Not filled</div>

                                        <div class="col-sm-4 fw-bold">Email / Phone:</div>
                                        <div class="col-sm-8" id="revEmailPhone">Not filled</div>
                                    </div>
                                </div>

                                <div class="alert alert-info border-0 d-flex gap-2 align-items-start p-3"
                                    style="border-radius: 12px; background-color: rgba(15, 98, 254, 0.05); color: #0f62fe;">
                                    <i class="fa-solid fa-circle-info fs-5 mt-1"></i>
                                    <span class="small">By submitting this request, a dynamic secure login password will
                                        be generated for you. Use it to check project progress, submit support tickets,
                                        and update billing in the portal.</span>
                                </div>
                            </div>

                            <!-- Wizard Navigation Buttons -->
                            <div
                                class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top border-light-subtle">
                                <button type="button" class="btn btn-light px-4 py-2 fw-semibold" id="prevBtn"
                                    style="border-radius: 8px; border: 1px solid #dee2e6; display: none;">Back</button>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-primary px-4 py-2 fw-semibold" id="nextBtn"
                                        style="border-radius: 8px;">Continue <i
                                            class="fa-solid fa-arrow-right ms-1"></i></button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Right Helper Sidebar Column -->
                <div class="col-lg-4">

                    <!-- Need Help Card -->
                    <div class="card border-0 shadow-sm p-4 text-center mb-4 help-sidebar-card">
                        <!-- Custom vector SVG Illustration of Support Agent -->
                        <svg width="100" height="100" viewBox="0 0 100 100" fill="none"
                            xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-3">
                            <circle cx="50" cy="50" r="45" fill="#f0f7ff" />
                            <!-- Laptop profile -->
                            <rect x="35" y="70" width="30" height="4" rx="2" fill="#0f62fe" />
                            <rect x="32" y="74" width="36" height="2" fill="#2563eb" />
                            <!-- Torso -->
                            <path d="M35 80C35 68 40 60 50 60C60 60 65 68 65 80" fill="#2563eb" />
                            <!-- Face -->
                            <circle cx="50" cy="48" r="14" fill="#ffedd5" />
                            <!-- Hair -->
                            <path d="M36 44C36 38 42 34 50 34C58 34 64 38 64 44L60 38H40L36 44Z" fill="#1e293b" />
                            <!-- Headset arc -->
                            <path d="M39 42C39 37 44 32 50 32C56 32 61 37 61 42" stroke="#1e293b" stroke-width="2.5"
                                stroke-linecap="round" />
                            <!-- Headphone cups -->
                            <rect x="37" y="42" width="4" height="8" rx="2" fill="#1e293b" />
                            <rect x="59" y="42" width="4" height="8" rx="2" fill="#1e293b" />
                            <!-- Mic tip -->
                            <path d="M41 48H45" stroke="#1e293b" stroke-width="1.5" stroke-linecap="round" />
                            <!-- Chat Bubbles -->
                            <path
                                d="M72 32C72 29 75 27 78 27H83C84 27 85 28 85 29V32C85 33 84 34 83 34H78L75 37V34C73.5 34 72 33 72 32Z"
                                fill="#3b82f6" opacity="0.6" />
                            <path
                                d="M28 26C28 24.5 26.5 23 25 23H20C19 23 18 24 18 25V28C18 29 19 30 20 30H24L26 32V30C27 30 28 29 28 26Z"
                                fill="#3b82f6" opacity="0.4" />
                        </svg>
                        <h5 class="fw-bold text-dark mb-2">Need help?</h5>
                        <p class="text-muted small mb-0">Our experts are ready to understand your needs and provide the
                            best solution for your business.</p>
                    </div>

                    <!-- Trust Badges List Card -->
                    <div class="card border-0 shadow-sm p-4 trust-sidebar-card">

                        <div class="trust-list-item d-flex gap-3 align-items-start mb-4">
                            <div class="trust-icon-box bg-blue-light text-primary">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">100% Secure</h6>
                                <p class="text-muted small mb-0">Your information is safe with us under professional NDA
                                    protocols.</p>
                            </div>
                        </div>

                        <div class="trust-list-item d-flex gap-3 align-items-start mb-4">
                            <div class="trust-icon-box bg-blue-light text-primary">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">Quick Response</h6>
                                <p class="text-muted small mb-0">We review and follow up on requests in under 24
                                    business hours.</p>
                            </div>
                        </div>

                        <div class="trust-list-item d-flex gap-3 align-items-start">
                            <div class="trust-icon-box bg-blue-light text-primary">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">No Obligation</h6>
                                <p class="text-muted small mb-0">Requesting a customized quote is completely free and
                                    risk-free.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Bottom Security Footer Bar -->
            <div
                class="wizard-footer-bar text-center mt-5 p-3 rounded border border-light-subtle bg-white shadow-sm mb-5">
                <p class="mb-0 text-muted small">
                    <i class="fa-solid fa-lock text-success me-2"></i> Your information is secure and will never be
                    shared with third parties. Reviewed by <strong><?= htmlspecialchars($ceoName) ?></strong>
                    (<?= htmlspecialchars($ceoPosition) ?>).
                </p>
            </div>

        </div>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Wizard JS -->
    <script src="assets/js/get-started.js"></script>
</body>

</html>