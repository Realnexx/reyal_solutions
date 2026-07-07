<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/services_model.php';

// Fetch real services
$services = getAllServices();

// Ensure the user has permission to view this page
if (!hasPermission('services.view')) {
  header("Location: restricted.php");
  exit;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Services</title>
  <?php include('components/links.php'); ?>
  <style>
    /* ---- Service Card Grid ---- */
    .service-card {
      border: 1px solid rgba(14, 165, 233, 0.1);
      border-radius: 16px;
      background: #ffffff;
      transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
      position: relative;
    }

    .service-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 32px rgba(14, 165, 233, 0.13) !important;
      border-color: rgba(14, 165, 233, 0.25);
    }

    .service-card-banner {
      height: 130px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
      position: relative;
    }

    .service-card-banner img {
      width: 100%;
      height: 130px;
      object-fit: cover;
    }

    .service-card-banner .icon-wrap {
      width: 60px;
      height: 60px;
      border-radius: 16px;
      background: linear-gradient(135deg, #0ea5e9, #0d9488);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 18px rgba(14, 165, 233, 0.3);
      color: #fff;
      font-size: 1.6rem;
    }

    .service-card-body {
      padding: 18px 20px 14px;
    }

    .service-card-name {
      font-size: 15px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 6px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .service-card-desc {
      font-size: 12.5px;
      color: #64748b;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 36px;
      margin-bottom: 12px;
    }

    .service-card-meta {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }

    .service-card-footer {
      border-top: 1px solid rgba(14, 165, 233, 0.07);
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #fafcff;
    }

    .service-card-price {
      font-size: 13px;
      font-weight: 700;
      color: #0369a1;
    }

    .service-card-duration {
      font-size: 11.5px;
      color: #94a3b8;
    }

    .service-card-actions .btn-action {
      width: 32px;
      height: 32px;
      border-radius: 8px;
    }

    /* Search bar */
    .services-search-wrap {
      max-width: 320px;
    }

    .services-search-wrap .form-control {
      border-radius: 10px;
      border: 1px solid rgba(14, 165, 233, 0.2);
      background: #f8fbff;
      font-size: 13.5px;
      padding-left: 36px;
    }

    .services-search-wrap .form-control:focus {
      border-color: #0ea5e9;
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }

    .search-icon-pos {
      position: absolute;
      left: 11px;
      top: 50%;
      transform: translateY(-50%);
      color: #94b8cc;
      pointer-events: none;
    }

    .service-img-preview {
      width: 100%;
      height: 150px;
      object-fit: contain;
      background: #f8f9fa;
      border-radius: 8px;
      border: 1px solid #eee;
    }
  </style>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <?php include 'components/sidebar.php'; ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <?php include 'components/header.php'; ?>
      <!--  Header End -->
      <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
          <div class="col-12">
            <div class="card bg-light-primary shadow-none position-relative overflow-hidden mb-4">
              <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                  <div class="col-9">
                    <h4 class="fw-semibold mb-8">Services Management</h4>
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted" href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Services</li>
                      </ol>
                    </nav>
                  </div>
                  <div class="col-3 text-end d-flex justify-content-end gap-2">
                    <?php if (hasPermission('services.print')): ?>
                      <a href="print_services.php" target="_blank"
                        class="btn btn-outline-primary d-flex align-items-center">
                        <i class="ti ti-printer me-1 fs-5"></i> Print
                      </a>
                    <?php endif; ?>

                    <?php if (hasPermission('services.create')): ?>
                      <button class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal"
                        data-bs-target="#serviceModal" onclick="prepareAddModal()">
                        <i class="ti ti-plus me-1 fs-5"></i> Add Service
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Services Card Grid -->
        <div class="row mt-0">
          <div class="col-12">

            <!-- Toolbar: count + search + filter -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
              <div>
                <span class="fw-semibold text-muted" id="servicesCount">
                  <?= count($services) ?> service<?= count($services) !== 1 ? 's' : '' ?> total
                </span>
              </div>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Search -->
                <div class="services-search-wrap position-relative">
                  <i class="ti ti-search search-icon-pos fs-5"></i>
                  <input type="text" class="form-control" id="serviceSearch" placeholder="Search services...">
                </div>
                <!-- Category filter -->
                <select class="form-select" id="categoryFilter"
                  style="width:auto;border-radius:10px;border:1px solid rgba(14,165,233,0.2);font-size:13.5px;">
                  <option value="">All Categories</option>
                  <option>Web Development</option>
                  <option>Mobile Apps</option>
                  <option>Design</option>
                  <option>Consulting</option>
                  <option>Marketing</option>
                </select>
                <!-- Status filter -->
                <select class="form-select" id="statusFilter"
                  style="width:auto;border-radius:10px;border:1px solid rgba(14,165,233,0.2);font-size:13.5px;">
                  <option value="">All Status</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                  <option value="pending">Pending</option>
                </select>
              </div>
            </div>

            <!-- Card Grid -->
            <div class="row g-4" id="servicesGrid">

              <?php if (empty($services)): ?>
                <div class="col-12 text-center py-5">
                  <i class="ti ti-server-off" style="font-size:3rem;color:#cbd5e1;"></i>
                  <p class="mt-3 text-muted fw-semibold">No services found. Add your first service!</p>
                </div>
              <?php else: ?>

                <?php foreach ($services as $service):
                  $status = strtolower($service['status']);
                  $badgeCls = 'bg-success';
                  $dotColor = '#22c55e';
                  if ($status === 'inactive') {
                    $badgeCls = 'bg-danger';
                    $dotColor = '#ef4444';
                  }
                  if ($status === 'pending') {
                    $badgeCls = 'bg-warning';
                    $dotColor = '#f59e0b';
                  }
                  ?>
                  <div class="col-xl-3 col-lg-4 col-md-6 service-card-wrap"
                    data-name="<?= strtolower(htmlspecialchars($service['name'])) ?>"
                    data-category="<?= htmlspecialchars($service['category']) ?>" data-status="<?= $status ?>">
                    <div class="service-card shadow-sm h-100">

                      <!-- Card Banner -->
                      <div class="service-card-banner">
                        <?php if ($service['image']): ?>
                          <img src="../<?= htmlspecialchars($service['image']) ?>"
                            alt="<?= htmlspecialchars($service['name']) ?>">
                        <?php else: ?>
                          <div class="icon-wrap">
                            <i class="<?= htmlspecialchars($service['icon'] ?: 'fas fa-cog') ?>"></i>
                          </div>
                        <?php endif; ?>
                        <!-- Status dot top-right -->
                        <span class="position-absolute top-0 end-0 m-2 badge <?= $badgeCls ?> rounded-pill px-2 py-1"
                          style="font-size:10px;">
                          <?= ucfirst(htmlspecialchars($service['status'])) ?>
                        </span>
                      </div>

                      <!-- Card Body -->
                      <div class="service-card-body">
                        <div class="service-card-name" title="<?= htmlspecialchars($service['name']) ?>">
                          <?= htmlspecialchars($service['name']) ?>
                        </div>
                        <div class="service-card-desc">
                          <?= htmlspecialchars($service['description'] ?: 'No description provided.') ?>
                        </div>
                        <div class="service-card-meta">
                          <span class="badge rounded-pill px-3 py-1"
                            style="background:#e0f2fe;color:#0369a1;font-size:11px;">
                            <i class="ti ti-category me-1"></i><?= htmlspecialchars($service['category']) ?>
                          </span>
                        </div>
                      </div>

                      <!-- Card Footer -->
                      <div class="service-card-footer">
                        <div>
                          <div class="service-card-price"><?= htmlspecialchars($service['price'] ?: '—') ?></div>
                          <div class="service-card-duration"><i
                              class="ti ti-clock me-1"></i><?= htmlspecialchars($service['duration'] ?: '—') ?></div>
                        </div>
                        <div class="service-card-actions d-flex gap-1">
                          <?php if (hasPermission('services.edit')): ?>
                            <button class="btn btn-action" title="Edit" onclick="editService(<?= $service['id'] ?>)">
                              <i class="ti ti-edit fs-5"></i>
                            </button>
                          <?php endif; ?>
                          <?php if (hasPermission('services.delete')): ?>
                            <button class="btn btn-action" title="Delete"
                              style="background:linear-gradient(135deg,#f43f5e,#ef4444);"
                              onclick="deleteServiceConfirm(<?= $service['id'] ?>, '<?= addslashes($service['name']) ?>')">
                              <i class="ti ti-trash fs-5"></i>
                            </button>
                          <?php endif; ?>
                        </div>
                      </div>

                    </div>
                  </div>
                <?php endforeach; ?>

                <!-- Empty state shown by JS when no results match filter -->
                <div class="col-12 text-center py-5 d-none" id="noResultsMsg">
                  <i class="ti ti-search-off" style="font-size:3rem;color:#cbd5e1;"></i>
                  <p class="mt-3 text-muted fw-semibold">No services match your search.</p>
                </div>

              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>

      <!-- Service Modal (Add/Edit) — Enhanced Compact Layout -->
      <div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
          <div class="modal-content border-0 overflow-hidden"
            style="border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">

            <!-- Gradient Modal Header -->
            <div class="modal-header border-0 px-4 py-3"
              style="background:linear-gradient(135deg,#0ea5e9 0%,#0d9488 100%);">
              <div class="d-flex align-items-center gap-3">
                <div
                  style="width:38px;height:38px;background:rgba(255,255,255,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                  <i class="ti ti-settings-2 text-white fs-5"></i>
                </div>
                <div>
                  <h5 class="modal-title fw-bold text-white mb-0" id="serviceModalLabel">Create New Service</h5>
                  <small class="text-white opacity-75">Fill in the details below to manage your service</small>
                </div>
              </div>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
              <form id="serviceForm" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="create_service">
                <input type="hidden" name="id" id="serviceId" value="">

                <!-- ═══ BODY: Form Fields ═══ -->
                <div class="p-4">
                  <div class="row g-4">

                    <!-- LEFT COLUMN: core info -->
                    <div class="col-lg-7">

                      <!-- Section: Basic Info -->
                      <div class="mb-1">
                        <p class="text-uppercase fw-bold mb-3" style="font-size:10px;letter-spacing:2px;color:#94b8cc;">
                          <i class="ti ti-info-circle me-1"></i>Basic Information
                        </p>
                        <div class="mb-3">
                          <label class="form-label fw-semibold small text-dark mb-1">Service Name <span
                              class="text-danger">*</span></label>
                          <input type="text" class="form-control" name="name" id="serviceName" required
                            placeholder="e.g. Web Design & Development"
                            style="border-radius:10px;border:1px solid rgba(14,165,233,0.2);padding:9px 12px;font-size:13.5px;">
                        </div>
                        <div class="mb-3">
                          <label class="form-label fw-semibold small text-dark mb-1">Description</label>
                          <textarea class="form-control" name="description" id="serviceDescription" rows="2"
                            placeholder="Briefly describe what this service offers..."
                            style="border-radius:10px;border:1px solid rgba(14,165,233,0.2);padding:9px 12px;resize:none;font-size:13.5px;"></textarea>
                        </div>
                        <div class="mb-3">
                          <label class="form-label fw-semibold small text-dark mb-1">Features</label>
                          <div class="input-group mb-2"
                            style="border-radius:10px; overflow:hidden; border:1px solid rgba(14,165,233,0.2);">
                            <input type="text" class="form-control border-0" id="featureInput"
                              placeholder="Add a feature (e.g. 1-Year Support)"
                              style="outline:none; box-shadow:none; padding:8px 12px; font-size:13px;">
                            <button class="btn border-0" type="button" id="addFeatureBtn"
                              style="background:#e0f2fe; color:#0369a1; font-weight:600; padding:8px 14px; font-size:13px;">
                              <i class="ti ti-plus"></i> Add
                            </button>
                          </div>
                          <!-- Interactive tag badges list -->
                          <div id="featuresContainer" class="d-flex flex-wrap gap-2 p-2 rounded-3 align-items-center"
                            style="background:#f8fbff; min-height:45px; border:1px dashed rgba(14,165,233,0.15);"></div>
                          <!-- Hidden textarea that stores the newline separated value so backend is unaffected -->
                          <textarea class="d-none" name="features" id="serviceFeatures"></textarea>
                        </div>
                      </div>

                      <!-- Section: Icon Picker -->
                      <div class="mt-3">
                        <p class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#94b8cc;">
                          <i class="ti ti-wand me-1"></i>Service Icon
                        </p>
                        <input type="hidden" name="icon" id="serviceIcon" value="fas fa-cog">
                        <div class="d-flex align-items-center gap-3 mb-2">
                          <div id="iconPreviewWrap"
                            style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#0ea5e9,#0d9488);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(14,165,233,0.2);flex-shrink:0;">
                            <i id="iconPreview" class="fas fa-cog text-white" style="font-size:1.1rem;"></i>
                          </div>
                          <div>
                            <button type="button" class="btn btn-sm px-3 fw-semibold"
                              style="background:#e0f2fe;color:#0369a1;border-radius:8px;font-size:12px;padding:6px 12px;"
                              data-bs-toggle="collapse" data-bs-target="#iconPickerCollapse">
                              <i class="ti ti-grid me-1"></i>Browse Icons
                            </button>
                          </div>
                        </div>
                        <div class="collapse" id="iconPickerCollapse">
                          <div class="p-2 rounded-3" style="background:#f8fbff;border:1px solid rgba(14,165,233,0.12);">
                            <div class="row g-2 overflow-y-auto" style="max-height:110px;">
                              <?php
                              $commonIcons = [
                                'fas fa-globe',
                                'fas fa-mobile-screen',
                                'fas fa-palette',
                                'fas fa-bullhorn',
                                'fas fa-chart-pie',
                                'fas fa-database',
                                'fas fa-shield-halved',
                                'fas fa-cloud',
                                'fas fa-code',
                                'fas fa-paintbrush',
                                'fas fa-magnifying-glass',
                                'fas fa-chart-line',
                                'fas fa-envelope',
                                'fas fa-comments',
                                'fas fa-gears',
                                'fas fa-cart-shopping',
                                'fas fa-camera',
                                'fas fa-video',
                                'fas fa-microchip',
                                'fas fa-network-wired',
                                'fas fa-laptop-code',
                                'fas fa-server',
                                'fas fa-rocket',
                                'fas fa-brain',
                                'fas fa-calculator',
                                'fas fa-user-tie'
                              ];
                              foreach ($commonIcons as $icon): ?>
                                <div class="col-2 col-sm-1" style="min-width:38px;">
                                  <div class="icon-option p-1 text-center rounded-2"
                                    onclick="selectServiceIcon('<?= $icon ?>')" title="<?= $icon ?>"
                                    style="cursor:pointer;transition:all .15s;border:1px solid transparent;">
                                    <i class="<?= $icon ?> fs-5"></i>
                                  </div>
                                </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>

                    </div><!-- /col-lg-7 -->

                    <!-- RIGHT COLUMN: settings & image preview -->
                    <div class="col-lg-5">
                      <div class="p-3 rounded-3" style="background:#f8fbff;border:1px solid rgba(14,165,233,0.1);">
                        <p class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#94b8cc;">
                          <i class="ti ti-adjustments-horizontal me-1"></i>Settings & Media
                        </p>

                        <div class="row g-2">
                          <div class="col-md-6 mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Category</label>
                            <select class="form-select py-1 px-2" name="category" id="serviceCategory"
                              style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                              <option value="Web Development">Web Development</option>
                              <option value="Mobile Apps">Mobile Apps</option>
                              <option value="Design">Design</option>
                              <option value="Consulting">Consulting</option>
                              <option value="Marketing">Marketing</option>
                            </select>
                          </div>
                          <div class="col-md-6 mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Status</label>
                            <select class="form-select py-1 px-2" name="status" id="serviceStatus"
                              style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                              <option value="active">Active</option>
                              <option value="inactive">Inactive</option>
                              <option value="pending">Pending</option>
                            </select>
                          </div>
                        </div>

                        <div class="row g-2">
                          <div class="col-md-12 mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Pricing Type</label>
                            <select class="form-select py-1 px-2" name="pricing_type" id="servicePricing"
                              style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                              <option value="fixed">Fixed Price</option>
                              <option value="hourly">Hourly Rate</option>
                              <option value="package">Package</option>
                              <option value="custom">Custom Quote</option>
                            </select>
                          </div>
                        </div>

                        <div class="row g-2">
                          <div class="col-md-6 mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Price / Range</label>
                            <div class="input-group"
                              style="border-radius:8px;overflow:hidden;border:1px solid rgba(14,165,233,0.2);height:31px;">
                              <span class="input-group-text py-1 px-2"
                                style="background:#e0f2fe;border:none;color:#0369a1;font-weight:700;font-size:13px;">$</span>
                              <input type="text" class="form-control border-0 py-1 px-2" name="price" id="servicePrice"
                                placeholder="e.g. 2,500" style="outline:none;box-shadow:none;font-size:13px;">
                            </div>
                          </div>
                          <div class="col-md-6 mb-2">
                            <label class="form-label fw-semibold small text-dark mb-1">Duration</label>
                            <div class="input-group"
                              style="border-radius:8px;overflow:hidden;border:1px solid rgba(14,165,233,0.2);height:31px;">
                              <span class="input-group-text py-1 px-2"
                                style="background:#e0f2fe;border:none;color:#0369a1;font-size:13px;">
                                <i class="ti ti-clock"></i>
                              </span>
                              <input type="text" class="form-control border-0 py-1 px-2" name="duration"
                                id="serviceDuration" placeholder="e.g. 4-8 weeks"
                                style="outline:none;box-shadow:none;font-size:13px;">
                            </div>
                          </div>
                          <!-- Service Image upload + compact normal-sized preview inside settings block -->
                          <div class="mt-3 p-2 bg-white rounded-3 border"
                            style="border-color:rgba(14,165,233,0.12) !important;">
                            <label class="form-label fw-semibold small text-dark mb-1">Service Image</label>

                            <!-- Normal image preview (much bigger) -->
                            <div id="imagePreviewContainer" class="d-none text-center mb-2 position-relative">
                              <img src="" id="servicePreviewImg"
                                style="max-height: 180px; max-width: 100%; object-fit: contain; border-radius: 8px; border: 1px solid rgba(14,165,233,0.15); padding: 4px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                              <div class="mt-2 d-flex justify-content-center gap-2">
                                <label for="serviceImage"
                                  class="btn btn-sm btn-light fw-semibold text-primary py-1 px-3"
                                  style="font-size:12px; cursor:pointer; border:1px solid #ccc; border-radius:6px; background:#fff;">
                                  <i class="ti ti-photo-edit me-1"></i>Change Image
                                </label>
                                <button type="button" class="btn btn-sm btn-light fw-semibold text-danger py-1 px-3"
                                  style="font-size:12px; border:1px solid #ccc; border-radius:6px; background:#fff;"
                                  onclick="removeServiceImage()">
                                  <i class="ti ti-trash me-1"></i>Remove
                                </button>
                              </div>
                            </div>

                            <!-- Upload Dropzone (compact) -->
                            <div id="uploadPlaceholder">
                              <label for="serviceImage"
                                class="d-flex flex-column align-items-center justify-content-center gap-1 py-2 text-center"
                                style="border:1px dashed rgba(14,165,233,0.3);border-radius:8px;cursor:pointer;background:#fafcff;transition:border-color .2s;min-height:75px;"
                                onmouseover="this.style.borderColor='rgba(14,165,233,0.6)'"
                                onmouseout="this.style.borderColor='rgba(14,165,233,0.3)'">
                                <i class="ti ti-photo text-info fs-5"></i>
                                <span style="color:#0369a1;font-size:12px;font-weight:600;">Click to upload image</span>
                              </label>
                              <input type="file" class="d-none" name="image" id="serviceImage" accept="image/*"
                                onchange="previewServiceImage(this)">
                            </div>

                            <input type="file" class="d-none" name="image" id="serviceImageAlt" accept="image/*"
                              onchange="previewServiceImage(this)">
                          </div>

                        </div>
                      </div><!-- /col-lg-5 -->

                    </div><!-- /row -->
                  </div><!-- /body -->

                  <!-- ═══ FOOTER: Submit ═══ -->
                  <div class="px-4 pb-4 border-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light fw-semibold px-4" data-bs-dismiss="modal"
                      style="border-radius:10px;border:1px solid rgba(14,165,233,0.15);color:#64748b;padding:8px 20px;font-size:13.5px;">
                      Cancel
                    </button>
                    <button type="submit" class="btn fw-bold py-2 px-4" id="submitBtn"
                      style="border-radius:10px;background:linear-gradient(135deg,#0ea5e9,#0d9488);color:#fff;border:none;box-shadow:0 4px 14px rgba(14,165,233,0.25);font-size:13.5px;min-width:160px;">
                      <i class="ti ti-device-floppy me-2"></i>Create Service
                    </button>
                  </div>

              </form>
            </div><!-- /modal-body -->
          </div>
        </div>
      </div>

    </div>
    <?php include('components/footer.php'); ?>
  </div>

  <?php include('components/scripts.php'); ?>

  <script>
    function previewServiceImage(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
          // Show banner image, hide upload placeholder
          $('#imagePreviewContainer').removeClass('d-none');
          $('#uploadPlaceholder').addClass('d-none');
          $('#servicePreviewImg').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
      }
    }

    function removeServiceImage() {
      $('#imagePreviewContainer').addClass('d-none');
      $('#uploadPlaceholder').removeClass('d-none');
      $('#servicePreviewImg').attr('src', '');
      $('#serviceImage').val('');
      $('#serviceImageAlt').val('');
    }

    // Dynamic Features Tag Input Logic
    let serviceFeaturesList = [];

    function renderFeatures() {
      const container = $('#featuresContainer');
      container.empty();
      if (serviceFeaturesList.length === 0) {
        container.html('<span class="text-muted small my-auto">No features added yet.</span>');
        $('#serviceFeatures').val('');
        return;
      }

      serviceFeaturesList.forEach((feat, index) => {
        const tag = $('<div>')
          .addClass('badge d-flex align-items-center gap-2 px-3 py-2 text-primary')
          .css({
            'background': '#e0f2fe',
            'border': '1px solid rgba(14,165,233,0.15)',
            'border-radius': '8px',
            'font-size': '12.5px',
            'font-weight': '500',
            'color': '#0369a1'
          })
          .text(feat);

        const closeBtn = $('<span>')
          .addClass('ms-1 text-danger cursor-pointer')
          .html('<i class="ti ti-x" style="font-size: 12px; font-weight: bold;"></i>')
          .css({ 'cursor': 'pointer' })
          .on('click', function () {
            removeFeature(index);
          });

        tag.append(closeBtn);
        container.append(tag);
      });

      // Sync to the hidden textarea that backend expects
      $('#serviceFeatures').val(serviceFeaturesList.join('\n'));
    }

    function addFeature() {
      const val = $('#featureInput').val().trim();
      if (val) {
        if (!serviceFeaturesList.includes(val)) {
          serviceFeaturesList.push(val);
          renderFeatures();
        }
        $('#featureInput').val('').focus();
      }
    }

    function removeFeature(index) {
      serviceFeaturesList.splice(index, 1);
      renderFeatures();
    }

    function prepareAddModal() {
      $('#serviceModalLabel').text('Create New Service');
      $('#formAction').val('create_service');
      $('#serviceId').val('');
      $('#serviceForm')[0].reset();
      $('#serviceIcon').val('fas fa-cog');
      $('#iconPreview').attr('class', 'fas fa-cog text-white').css('font-size', '1.2rem');

      // Clear features list
      serviceFeaturesList = [];
      renderFeatures();

      // Reset image banner to upload placeholder
      $('#imagePreviewContainer').addClass('d-none');
      $('#uploadPlaceholder').removeClass('d-none');
      $('#servicePreviewImg').attr('src', '');
      $('#submitBtn').html('<i class="ti ti-device-floppy me-2"></i>Create Service');
    }

    function selectServiceIcon(iconClass) {
      $('#serviceIcon').val(iconClass);
      // Update the teal gradient preview bubble
      $('#iconPreview').attr('class', iconClass + ' text-white').css('font-size', '1.2rem');
      // Highlight selected
      $('.icon-option').css({ 'border-color': 'transparent', 'background': '' });
      $(`.icon-option[title="${iconClass}"]`).css({ 'border-color': '#0ea5e9', 'background': '#e0f2fe' });
      $('#iconPickerCollapse').collapse('hide');
    }

    function editService(id) {
      Swal.fire({ title: 'Loading...', didOpen: () => { Swal.showLoading(); } });

      $.post('actions/admin_actions.php', { action: 'get_service', id: id }, function (response) {
        Swal.close();
        if (response.success) {
          const s = response.service;
          $('#serviceModalLabel').text('Edit Service');
          $('#formAction').val('update_service');
          $('#serviceId').val(s.id);
          $('#serviceName').val(s.name);

          // Handle Icon Selection
          const iconClass = s.icon || 'fas fa-cog';
          $('#serviceIcon').val(iconClass);
          $('#iconPreview').attr('class', iconClass + ' text-white').css('font-size', '1.2rem');
          $('.icon-option').css({ 'border-color': 'transparent', 'background': '' });
          $(`.icon-option[title="${iconClass}"]`).css({ 'border-color': '#0ea5e9', 'background': '#e0f2fe' });

          $('#serviceDescription').val(s.description);

          // Load Features list
          serviceFeaturesList = [];
          if (s.features) {
            try {
              const featuresArray = JSON.parse(s.features);
              if (Array.isArray(featuresArray)) {
                serviceFeaturesList = featuresArray;
              } else {
                serviceFeaturesList = s.features.split('\n').map(x => x.trim()).filter(Boolean);
              }
            } catch (e) {
              serviceFeaturesList = s.features.split('\n').map(x => x.trim()).filter(Boolean);
            }
          }
          renderFeatures();

          $('#serviceCategory').val(s.category);
          $('#pricing_type').val(s.pricing_type ? s.pricing_type.toLowerCase() : 'fixed');
          $('#servicePrice').val(s.price);
          $('#serviceDuration').val(s.duration);
          $('#serviceStatus').val(s.status ? s.status.toLowerCase() : 'active');

          // Show image in banner zone or reset to upload placeholder
          if (s.image) {
            $('#servicePreviewImg').attr('src', '../' + s.image);
            $('#imagePreviewContainer').removeClass('d-none');
            $('#uploadPlaceholder').addClass('d-none');
          } else {
            $('#imagePreviewContainer').addClass('d-none');
            $('#uploadPlaceholder').removeClass('d-none');
            $('#servicePreviewImg').attr('src', '');
          }

          $('#submitBtn').html('<i class="ti ti-device-floppy me-2"></i>Update Service');
          $('#serviceModal').modal('show');
        } else {
          Swal.fire('Error', response.message, 'error');
        }
      }, 'json');
    }

    function deleteServiceConfirm(id, name) {
      Swal.fire({
        title: 'Delete Service?',
        text: `Are you sure you want to delete "${name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('actions/admin_actions.php', { action: 'delete_service', id: id }, function (response) {
            if (response.success) {
              Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false })
                .then(() => location.reload());
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          }, 'json');
        }
      });
    }

    $(document).ready(function () {
      // ---- Card Search & Filter ----
      function filterCards() {
        const q = $('#serviceSearch').val().toLowerCase().trim();
        const cat = $('#categoryFilter').val();
        const status = $('#statusFilter').val();
        let visible = 0;

        $('.service-card-wrap').each(function () {
          const name = $(this).data('name');
          const cardCat = $(this).data('category');
          const cardSt = $(this).data('status');

          const matchQ = !q || name.includes(q);
          const matchCat = !cat || cardCat === cat;
          const matchSt = !status || cardSt === status;

          if (matchQ && matchCat && matchSt) {
            $(this).removeClass('d-none');
            visible++;
          } else {
            $(this).addClass('d-none');
          }
        });

        $('#noResultsMsg').toggleClass('d-none', visible > 0);
        $('#servicesCount').text(visible + ' service' + (visible !== 1 ? 's' : '') + (q || cat || status ? ' found' : ' total'));
      }

      $('#serviceSearch').on('input', filterCards);
      $('#categoryFilter, #statusFilter').on('change', filterCards);

      // Features list button & enter key handlers
      $('#addFeatureBtn').on('click', addFeature);
      $('#featureInput').on('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          addFeature();
        }
      });

      $('#serviceForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        $('#submitBtn').prop('disabled', true).text('Processing...');

        $.ajax({
          url: 'actions/admin_actions.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false })
                .then(() => location.reload());
            } else {
              Swal.fire('Error', response.message, 'error');
              $('#submitBtn').prop('disabled', false).text($('#formAction').val() === 'create_service' ? 'Create Service' : 'Update Service');
            }
          },
          error: function () {
            Swal.fire('Error', 'Server communication error.', 'error');
            $('#submitBtn').prop('disabled', false).text('Try Again');
          }
        });
      });
    });
  </script>
</body>

</html>