<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/setting_model.php';
require_once '../models/core_values_model.php';

// Fetch vision/mission from settings
$vision  = getSystemSetting('company_vision',  'To be the leading provider of innovative digital solutions.');
$mission = getSystemSetting('company_mission', 'Empowering businesses through cutting-edge technology and creative excellence.');

// Fetch all core values
$coreValues = getAllCoreValues();

// Ensure the user has permission to view this page
if (!hasPermission('vision_mission.view')) {
    header("Location: restricted.php");
    exit;
}

$availableIcons = ['ti-bulb', 'ti-shield-check', 'ti-users', 'ti-target', 'ti-award', 'ti-rocket', 'ti-heart', 'ti-star', 'ti-pennant'];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Vision & Mission</title>
<?php include('components/links.php'); ?>
  <style>
    .vision-card {
      border: none;
      background: linear-gradient(135deg, rgba(93, 135, 255, 0.1) 0%, rgba(93, 135, 255, 0.02) 100%);
      border-radius: 20px;
      height: 100%;
    }
    .vision-icon {
      font-size: 3.5rem;
      opacity: 0.2;
      position: absolute;
      right: 20px;
      bottom: 10px;
    }
    .value-card {
        transition: all 0.3s ease;
    }
    .value-card:hover {
        transform: translateY(-5px);
        border-color: #5d87ff !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .icon-option {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #eee;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .icon-option:hover {
        background: #f8f9fa;
        border-color: #5d87ff;
    }
    .icon-option.active {
        background: #5d87ff;
        color: white;
        border-color: #5d87ff;
    }
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <?php include 'components/sidebar.php'; ?>
    <div class="body-wrapper">
     <?php include 'components/header.php'; ?>
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card bg-light-warning shadow-none position-relative overflow-hidden mb-4">
              <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                  <div class="col-9">
                    <h4 class="fw-semibold mb-8">Vision & Mission</h4>
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted" href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Vision & Mission</li>
                      </ol>
                    </nav>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card vision-card shadow-none position-relative overflow-hidden">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary mb-3">Our Vision</h5>
                        <p class="fs-4 text-dark mb-4" id="visionText"><?= htmlspecialchars($vision) ?></p>
                        <i class="ti ti-eye vision-icon text-primary"></i>
                        <?php if (hasPermission('vision_mission.edit')): ?>
                        <button class="btn btn-sm btn-primary px-3 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#editVisionModal">
                            <i class="ti ti-edit me-1"></i> Edit Vision
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card vision-card shadow-none position-relative overflow-hidden">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary mb-3">Our Mission</h5>
                        <p class="fs-4 text-dark mb-4" id="missionText"><?= htmlspecialchars($mission) ?></p>
                        <i class="ti ti-target vision-icon text-primary"></i>
                        <?php if (hasPermission('vision_mission.edit')): ?>
                        <button class="btn btn-sm btn-primary px-3 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#editMissionModal">
                            <i class="ti ti-edit me-1"></i> Edit Mission
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Values Section -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-transparent border-bottom p-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Core Values</h5>
                        <?php if (hasPermission('vision_mission.edit')): ?>
                        <button class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addValueModal">
                            <i class="ti ti-plus me-1"></i> Add Value
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4" id="valuesContainer">
                            <?php if (empty($coreValues)): ?>
                                <div class="col-12 text-center py-4">
                                    <p class="text-muted">No core values defined yet.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($coreValues as $value): ?>
                                    <div class="col-md-4" id="value-<?= $value['id'] ?>">
                                        <div class="p-4 border rounded-4 text-center value-card h-100 position-relative">
                                            <?php if (hasPermission('vision_mission.edit')): ?>
                                            <button class="btn btn-sm text-danger position-absolute top-0 end-0 p-2" onclick="deleteValue(<?= $value['id'] ?>)">
                                                <i class="ti ti-trash fs-5"></i>
                                            </button>
                                            <?php endif; ?>
                                            <i class="ti <?= htmlspecialchars($value['icon']) ?> fs-9 text-primary mb-3 d-block mx-auto"></i>
                                            <h6 class="fw-bold fs-5 mb-2"><?= htmlspecialchars($value['title']) ?></h6>
                                            <p class="text-muted mb-0"><?= htmlspecialchars($value['description']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <?php include('components/footer.php'); ?>
    </div>
  </div>

  <!-- Edit Vision Modal -->
  <div class="modal fade" id="editVisionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Company Vision</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editVisionForm">
            <input type="hidden" name="action" value="update_vision">
            <div class="mb-3">
              <label class="form-label fw-bold">Vision Statement</label>
              <textarea class="form-control" name="vision" rows="6" required><?= htmlspecialchars($vision) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="visionSubmitBtn">Save Changes</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Mission Modal -->
  <div class="modal fade" id="editMissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Company Mission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editMissionForm">
            <input type="hidden" name="action" value="update_mission">
            <div class="mb-3">
              <label class="form-label fw-bold">Mission Statement</label>
              <textarea class="form-control" name="mission" rows="6" required><?= htmlspecialchars($mission) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="missionSubmitBtn">Save Changes</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Value Modal -->
  <div class="modal fade" id="addValueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Core Value</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addValueForm">
            <input type="hidden" name="action" value="create_core_value">
            <div class="mb-3">
              <label class="form-label fw-bold">Value Title</label>
              <input type="text" class="form-control" name="title" required placeholder="e.g. Innovation">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Description</label>
              <textarea class="form-control" name="description" rows="3" required placeholder="Describe this value..."></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold d-block">Select Icon</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($availableIcons as $icon): ?>
                        <div class="icon-option <?= $icon === 'ti-bulb' ? 'active' : '' ?>" data-icon="<?= $icon ?>" onclick="selectValueIcon('<?= $icon ?>')">
                            <i class="ti <?= $icon ?> fs-6"></i>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="icon" id="valueIcon" value="ti-bulb">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="valueSubmitBtn">Add Value</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <script>
      function selectValueIcon(icon) {
          $('.icon-option').removeClass('active');
          $(`.icon-option[data-icon="${icon}"]`).addClass('active');
          $('#valueIcon').val(icon);
      }

      function deleteValue(id) {
          Swal.fire({
              title: 'Remove Core Value?',
              text: "Are you sure you want to delete this value?",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
              if (result.isConfirmed) {
                  $.post('actions/admin_actions.php', { action: 'delete_core_value', id: id }, function(response) {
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

      $(document).ready(function() {
          // ─── Vision Update ────────────────────────────────────────────────
          $('#editVisionForm').on('submit', function(e) {
              e.preventDefault();
              const btn = $('#visionSubmitBtn');
              const payload = $(this).serialize();

              console.group('%c[Vision Update]', 'color: #3b82f6; font-weight: bold;');
              console.log('Endpoint :', 'actions/admin_actions.php');
              console.log('Payload  :', payload);
              console.time('vision-request');

              btn.prop('disabled', true).text('Updating...');

              $.ajax({
                  url: 'actions/admin_actions.php',
                  method: 'POST',
                  data: payload,
                  dataType: 'json',
                  success: function(r) {
                      console.timeEnd('vision-request');
                      console.log('Response :', r);
                      if (r.success) {
                          console.log('%c✔ Vision updated successfully', 'color: green');
                          console.groupEnd();
                          Swal.fire({ icon: 'success', title: 'Updated!', timer: 1500, showConfirmButton: false })
                              .then(() => location.reload());
                      } else {
                          console.warn('%c✘ Server returned failure:', 'color: orange', r.message);
                          console.groupEnd();
                          Swal.fire('Error', r.message, 'error');
                          btn.prop('disabled', false).text('Save Changes');
                      }
                  },
                  error: function(xhr, status, err) {
                      console.timeEnd('vision-request');
                      console.error('%c✘ AJAX error', 'color: red', { status, err });
                      console.error('HTTP Status :', xhr.status);
                      console.error('Raw Response:', xhr.responseText);
                      console.groupEnd();
                      Swal.fire('Error', 'Request failed (' + xhr.status + '): ' + err, 'error');
                      btn.prop('disabled', false).text('Save Changes');
                  }
              });
          });

          // ─── Mission Update ───────────────────────────────────────────────
          $('#editMissionForm').on('submit', function(e) {
              e.preventDefault();
              const btn = $('#missionSubmitBtn');
              const payload = $(this).serialize();

              console.group('%c[Mission Update]', 'color: #8b5cf6; font-weight: bold;');
              console.log('Endpoint :', 'actions/admin_actions.php');
              console.log('Payload  :', payload);
              console.time('mission-request');

              btn.prop('disabled', true).text('Updating...');

              $.ajax({
                  url: 'actions/admin_actions.php',
                  method: 'POST',
                  data: payload,
                  dataType: 'json',
                  success: function(r) {
                      console.timeEnd('mission-request');
                      console.log('Response :', r);
                      if (r.success) {
                          console.log('%c✔ Mission updated successfully', 'color: green');
                          console.groupEnd();
                          Swal.fire({ icon: 'success', title: 'Updated!', timer: 1500, showConfirmButton: false })
                              .then(() => location.reload());
                      } else {
                          console.warn('%c✘ Server returned failure:', 'color: orange', r.message);
                          console.groupEnd();
                          Swal.fire('Error', r.message, 'error');
                          btn.prop('disabled', false).text('Save Changes');
                      }
                  },
                  error: function(xhr, status, err) {
                      console.timeEnd('mission-request');
                      console.error('%c✘ AJAX error', 'color: red', { status, err });
                      console.error('HTTP Status :', xhr.status);
                      console.error('Raw Response:', xhr.responseText);
                      console.groupEnd();
                      Swal.fire('Error', 'Request failed (' + xhr.status + '): ' + err, 'error');
                      btn.prop('disabled', false).text('Save Changes');
                  }
              });
          });

          // ─── Add Core Value ───────────────────────────────────────────────
          $('#addValueForm').on('submit', function(e) {
              e.preventDefault();
              const btn = $('#valueSubmitBtn');
              btn.prop('disabled', true).text('Adding...');
              $.post('actions/admin_actions.php', $(this).serialize(), function(r) {
                  if (r.success) Swal.fire({ icon: 'success', title: 'Added!', timer: 1500, showConfirmButton: false }).then(() => location.reload());
                  else { Swal.fire('Error', r.message, 'error'); btn.prop('disabled', false).text('Add Value'); }
              }, 'json');
          });
      });
  </script>
</body>
</html>
