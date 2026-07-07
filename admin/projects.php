<?php
require_once 'components/auth_check.php';
require_once '../models/project_model.php';
require_once '../models/services_model.php';
require_once '../models/tech_stack_model.php';
require_once '../models/setting_model.php';

$settings       = getAllSystemSettings();
$currencySymbol = $settings['currency'] ?? 'USD';


$projects       = getAllProjects();
$clients        = getAllClients();
$managers       = getAllManagers();
$services       = getAllServices();
$allTechStacks  = getAllTechStack();

// Ensure the user has permission to view this page
if (!hasPermission('projects.view')) {
    header("Location: restricted.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Projects</title>
  <?php include('components/links.php'); ?>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    .progress { border-radius: 50px; }
    .progress-bar { border-radius: 50px; }
    .project-avatar {
      width: 36px; height: 36px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: 14px; color: #fff; flex-shrink: 0;
    }
    .stat-card { border-left: 4px solid; }
    .stat-card.active  { border-color: #13DEB9; }
    .stat-card.completed { border-color: #5D87FF; }
    .stat-card.on-hold { border-color: #FFAE1F; }
    .stat-card.total   { border-color: #FA896B; }
    .badge-priority-high   { background: rgba(250,137,107,.15); color: #FA896B; }
    .badge-priority-medium { background: rgba(255,174,31,.15);  color: #FFAE1F; }
    .badge-priority-low    { background: rgba(19,222,185,.15);  color: #13DEB9; }
    #projectsTable td { vertical-align: middle; }
    
  </style>
</head>
<body>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

  <?php include 'components/sidebar.php'; ?>

  <div class="body-wrapper">
    <?php include 'components/header.php'; ?>
    <div class="container-fluid">

      <!-- Page Header -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body py-3">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <h4 class="card-title mb-0 fw-bold"><i class="ti ti-layout-board me-2 text-primary"></i>Projects</h4>
                  <p class="text-muted mb-0 small">Manage all client projects</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <?php if (hasPermission('projects.print')): ?>
                  <a href="print_projects.php" target="_blank" class="btn btn-outline-primary d-flex align-items-center">
                    <i class="ti ti-printer me-1"></i> Print
                  </a>
                  <?php endif; ?>
                  
                  <?php if (hasPermission('projects.create')): ?>
                  <button class="btn btn-primary d-flex align-items-center" id="addProjectBtn">
                    <i class="ti ti-plus me-1"></i> Add New Project
                  </button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Stats -->
      <?php
        $total     = count($projects);
        $active    = count(array_filter($projects, fn($p) => $p['status'] === 'active'));
        $completed = count(array_filter($projects, fn($p) => $p['status'] === 'completed'));
        $onHold    = count(array_filter($projects, fn($p) => $p['status'] === 'on hold'));
      ?>
      <div class="row mt-4">
        <div class="col-md-3 col-6 mb-3">
          <div class="card stat-card total h-100">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="rounded-circle bg-light-danger d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                <i class="ti ti-layout-board text-danger fs-4"></i>
              </div>
              <div>
                <div class="fs-4 fw-bold"><?= $total ?></div>
                <div class="text-muted small">Total Projects</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
          <div class="card stat-card active h-100">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="rounded-circle bg-light-success d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                <i class="ti ti-circle-check text-success fs-4"></i>
              </div>
              <div>
                <div class="fs-4 fw-bold"><?= $active ?></div>
                <div class="text-muted small">Active</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
          <div class="card stat-card completed h-100">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="rounded-circle bg-light-primary d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                <i class="ti ti-trophy text-primary fs-4"></i>
              </div>
              <div>
                <div class="fs-4 fw-bold"><?= $completed ?></div>
                <div class="text-muted small">Completed</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
          <div class="card stat-card on-hold h-100">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="rounded-circle bg-light-warning d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                <i class="ti ti-pause text-warning fs-4"></i>
              </div>
              <div>
                <div class="fs-4 fw-bold"><?= $onHold ?></div>
                <div class="text-muted small">On Hold</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body py-3">
              <div class="row g-2 align-items-end">
                <div class="col-md-3">
                  <label class="form-label small fw-semibold mb-1">Status</label>
                  <select class="form-select form-select-sm" id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="on hold">On Hold</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="pending">Pending</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-semibold mb-1">Priority</label>
                  <select class="form-select form-select-sm" id="priorityFilter">
                    <option value="">All Priorities</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                  </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                  <button class="btn btn-primary btn-sm" id="applyFilter"><i class="ti ti-filter me-1"></i>Apply</button>
                  <button class="btn btn-outline-secondary btn-sm" id="resetFilter"><i class="ti ti-x me-1"></i>Reset</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="row mt-2">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table id="projectsTable" class="table table-hover align-middle table-modern" style="width:100%">
                  <thead class="table-light">
                    <tr>
                      <th width="40">#</th>
                      <th>Project</th>
                      <th>Client</th>
                      <th>Manager</th>
                      <th>Progress</th>
                      <th>Priority</th>
                      <th>Status</th>
                      <th>Due Date</th>
                      <th width="90">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($projects as $i => $p): ?>
                    <?php
                      $colors = ['#5D87FF','#13DEB9','#FFAE1F','#FA896B','#7C3AED'];
                      $color  = $colors[$i % count($colors)];
                      $initials = strtoupper(substr($p['name'], 0, 2));

                      $statusMap = [
                        'active'    => ['bg-light-success','text-success'],
                        'completed' => ['bg-light-primary','text-primary'],
                        'on hold'   => ['bg-light-warning','text-warning'],
                        'cancelled' => ['bg-light-danger','text-danger'],
                        'pending'   => ['bg-light-secondary','text-secondary'],
                      ];
                      $sc = $statusMap[strtolower($p['status'])] ?? ['bg-light-secondary','text-secondary'];

                      $priorityMap = [
                        'high'   => 'badge-priority-high',
                        'medium' => 'badge-priority-medium',
                        'low'    => 'badge-priority-low',
                      ];
                      $pc = $priorityMap[strtolower($p['priority'])] ?? 'bg-light';

                      $progress = (float)$p['progress_percentage'];
                      $barColor = $progress >= 80 ? 'bg-success' : ($progress >= 40 ? 'bg-primary' : 'bg-warning');
                    ?>
                     <tr>
                       <td><span class="text-muted small"><?= $p['id'] ?></span></td>
                       <td>
                         <div class="d-flex align-items-center gap-2">
                           <div class="project-avatar" style="background:<?= $color ?>">
                             <?= $initials ?>
                           </div>
                           <div>
                             <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
                             <?php if ($p['service_name']): ?>
                             <small class="text-muted"><?= htmlspecialchars($p['service_name']) ?></small>
                             <?php endif; ?>
                           </div>
                         </div>
                       </td>
                       <td><div class="d-flex align-items-center"><i class="ti ti-user me-2 text-primary opacity-75"></i><?= htmlspecialchars($p['client_name'] ?? '—') ?></div></td>
                       <td><div class="d-flex align-items-center"><i class="ti ti-user-check me-2 text-success opacity-75"></i><?= htmlspecialchars($p['manager_name'] ?? '—') ?></div></td>
                       <td style="min-width:120px">
                         <div class="d-flex align-items-center gap-2">
                           <div class="progress flex-grow-1" style="height:7px">
                             <div class="progress-bar <?= $barColor ?> progress-bar-striped progress-bar-animated" style="width:<?= $progress ?>%"></div>
                           </div>
                           <span class="small fw-semibold"><?= $progress ?>%</span>
                         </div>
                       </td>
                       <td><span class="badge <?= $pc ?> rounded-pill text-capitalize"><?= htmlspecialchars($p['priority']) ?></span></td>
                       <td><span class="badge <?= $sc[0] ?> <?= $sc[1] ?> rounded-pill text-capitalize"><?= htmlspecialchars($p['status']) ?></span></td>
                        <td><div class="d-flex align-items-center small text-muted"><i class="ti ti-calendar me-1 text-danger opacity-75"></i><?= $p['end_date'] ? date('M d, Y', strtotime($p['end_date'])) : '—' ?></div></td>
                        <td>
                          <?php if (hasPermission('projects.view') || hasPermission('projects.edit') || hasPermission('projects.delete')): ?>
                           <div class="dropdown">
                             <button class="btn btn-action dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">
                               <i class="ti ti-settings fs-5"></i>
                             </button>
                             <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 modern-dropdown">
                              <?php if (hasPermission('projects.view')): ?>
                              <li><a class="dropdown-item" href="javascript:void(0)" onclick="viewProject(<?= $p['id'] ?>)">
                                <i class="ti ti-eye me-2 text-info"></i>View Details</a></li>
                              <?php endif; ?>
                              
                              <?php if (hasPermission('projects.edit')): ?>
                              <li><a class="dropdown-item" href="javascript:void(0)" onclick="editProject(<?= $p['id'] ?>)">
                                <i class="ti ti-edit me-2 text-primary"></i>Edit</a></li>
                              <?php endif; ?>
                              
                              <?php if (hasPermission('projects.delete')): ?>
                              <li><hr class="dropdown-divider"></li>
                              <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteProjectConfirm(<?= $p['id'] ?>, '<?= addslashes($p['name']) ?>')">
                                <i class="ti ti-trash me-2"></i>Delete</a></li>
                              <?php endif; ?>
                            </ul>
                          </div>
                          <?php else: ?>
                          <span class="text-danger small">No Access</span>
                          <?php endif; ?>
                       </td>
                     </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /container -->

    <!-- View Project Modal -->
    <div class="modal fade" id="viewProjectModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
          <div class="modal-header border-bottom">
            <h5 class="modal-title fw-bold">Project Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body p-0" id="viewProjectContent">
            <!-- Content loaded via Ajax -->
            <div class="text-center py-5">
              <div class="spinner-border text-primary" role="status"></div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ===== PROJECT MODAL (Add/Edit) ===== -->
    <div class="modal fade" id="projectModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="projectModalLabel">Add New Project</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <form id="projectForm" enctype="multipart/form-data">
            <input type="hidden" id="projectId" name="id">
            <div class="modal-body">
              <div class="row g-3">
                <!-- Left -->
                <div class="col-md-8">
                  <div class="mb-3 text-center">
                    <img id="projImagePreview" src="" alt="Image Preview" class="img-fluid rounded mb-2 d-none" style="max-height: 200px; object-fit: cover;">
                    <input type="file" class="form-control" name="image" id="projImage" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted">Upload project cover image (Recommend 800x600px)</small>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Project Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" id="projName" placeholder="E.g. E-Commerce Website" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" name="description" id="projDesc" rows="4" placeholder="Describe the project..."></textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea class="form-control" name="notes" id="projNotes" rows="3" placeholder="Internal notes..."></textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Tech Stack Used</label>
                    <div class="border rounded p-3 bg-light-subtle">
                      <div class="row g-2" id="techStackCheckboxes">
                        <?php foreach ($allTechStacks as $t): ?>
                        <div class="col-md-4 col-6">
                          <div class="form-check">
                            <input class="form-check-input tech-checkbox" type="checkbox" name="tech_stacks[]" value="<?= $t['id'] ?>" id="tech_<?= $t['id'] ?>">
                            <label class="form-check-label small" for="tech_<?= $t['id'] ?>">
                              <i class="ti <?= htmlspecialchars($t['icon']) ?> me-1 text-primary"></i> <?= htmlspecialchars($t['name']) ?>
                            </label>
                          </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($allTechStacks)): ?>
                        <div class="col-12 text-muted small italic">No tech stack items found. <a href="tech_stack.php" class="text-primary">Add some here</a>.</div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Start Date</label>
                      <input type="date" class="form-control" name="start_date" id="projStartDate">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">End Date</label>
                      <input type="date" class="form-control" name="end_date" id="projEndDate">
                    </div>
                  </div>
                </div>
                <!-- Right -->
                <div class="col-md-4">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Client <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="projClientSearch" list="clientList" placeholder="Type to search client..." required>
                    <input type="hidden" name="client_id" id="projClientId">
                    <datalist id="clientList">
                      <?php foreach ($clients as $c): ?>
                      <option value="<?= htmlspecialchars($c['name']) ?>" data-id="<?= $c['id'] ?>">
                      <?php endforeach; ?>
                    </datalist>
                    <small class="text-muted">Search for an existing user/client</small>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Service</label>
                    <select class="form-select" name="service_id" id="projServiceId">
                      <option value="">— None —</option>
                      <?php foreach ($services as $s): ?>
                      <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Assigned Manager</label>
                    <select class="form-select" name="assigned_manager_id" id="projManagerId">
                      <option value="">— None —</option>
                      <?php foreach ($managers as $m): ?>
                      <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select" name="status" id="projStatus">
                      <option value="pending">Pending</option>
                      <option value="active">Active</option>
                      <option value="on hold">On Hold</option>
                      <option value="completed">Completed</option>
                      <option value="cancelled">Cancelled</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Priority</label>
                    <select class="form-select" name="priority" id="projPriority">
                      <option value="low">Low</option>
                      <option value="medium" selected>Medium</option>
                      <option value="high">High</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Budget (<?= $currencySymbol ?>)</label>
                    <input type="number" class="form-control" name="budget" id="projBudget" min="0" step="0.01" placeholder="0.00">
                  </div>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <label class="form-label fw-semibold mb-0">Project Progress</label>
                      <span class="badge bg-primary-subtle text-primary" id="progressVal">0%</span>
                    </div>
                    <input type="range" class="form-range custom-range-progress" name="progress_percentage" id="projProgress" min="0" max="100" value="0"
                           oninput="updateProgress(this.value)">
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary" id="projSubmitBtn"><i class="ti ti-check me-1"></i>Save Project</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- ===== END MODAL ===== -->

    <?php include('components/footer.php'); ?>
  </div><!-- /body-wrapper -->
</div>

<?php include('components/scripts.php'); ?>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function() {
  const ACTION_URL = 'actions/admin_actions.php';
  let dt;

  // ─── DataTable ───────────────────────────────
  dt = $('#projectsTable').DataTable({
    pageLength: 10,
    order: [[0, 'desc']],
    columnDefs: [
      { orderable: false, targets: [4, 8] }, // Progress and Actions
      { visible: false, targets: [0, 3, 5, 7] } // Hide ID, Manager, Priority, Due Date visually
    ],
    language: { 
      search: 'Search projects:',
      emptyTable: 'No projects yet. Click "Add New Project" to get started.'
    }
  });

  // ─── Filter ──────────────────────────────────
  $.fn.dataTable.ext.search.push(function(settings, data) {
    if (settings.nTable.id !== 'projectsTable') return true;
    const status   = $('#statusFilter').val().toLowerCase();
    const priority = $('#priorityFilter').val().toLowerCase();
    // data[6] = status cell text, data[5] = priority cell text
    const rowStatus   = data[6].toLowerCase().trim();
    const rowPriority = data[5].toLowerCase().trim();
    if (status   && !rowStatus.includes(status))   return false;
    if (priority && !rowPriority.includes(priority)) return false;
    return true;
  });

  $('#applyFilter').click(() => dt.draw());
  $('#resetFilter').click(() => {
    $('#statusFilter, #priorityFilter').val('');
    dt.draw();
  });

  // ─── Client Datalist Sync (Dynamic) ────────
  let clientTimeout = null;

  function loadClients(query = '') {
    $.ajax({
      url: 'actions/admin_actions.php',
      type: 'POST',
      data: { action: 'search_clients', q: query },
      dataType: 'json',
      success: function(res) {
        if (res.success) {
          let html = '';
          res.clients.forEach(c => {
            const safeName = c.name.replace(/"/g, '&quot;');
            html += `<option value="${safeName}" data-id="${c.id}">`;
          });
          $('#clientList').html(html);
        }
      }
    });
  }

  $('#projClientSearch').on('focus', function() {
    if ($(this).val() === '') {
      loadClients();
    }
  });

  $('#projClientSearch').on('input', function() {
    const val = $(this).val();
    
    // Sync hidden ID if an exact match is found in the current list
    const opt = $('#clientList option').filter(function() {
      return $(this).val() === val;
    });
    if (opt.length) {
      $('#projClientId').val(opt.data('id'));
    } else {
      $('#projClientId').val('');
    }

    // Dynamic search as user types
    clearTimeout(clientTimeout);
    clientTimeout = setTimeout(() => {
      loadClients(val);
    }, 300);
  });

  // ─── Open Add Modal ──────────────────────────
  $('#addProjectBtn').click(function() {
    $('#projectForm')[0].reset();
    $('#projectId').val('');
    $('#projClientId').val(''); // Clear hidden ID
    $('#projClientSearch').val(''); // Clear search input
    $('.tech-checkbox').prop('checked', false); // Clear tech stack
    $('#projProgress').val(0);
    updateProgress(0);
    $('#projImage').val('');

    $('#projImagePreview').addClass('d-none').attr('src', '');
    $('#projectModalLabel').text('Add New Project');
    $('#projSubmitBtn').text('Save Project');
    const modal = new bootstrap.Modal(document.getElementById('projectModal'));
    document.body.appendChild(document.getElementById('projectModal'));
    modal.show();
  });

  // ─── Image Preview ────────────────────────────
  window.previewImage = function(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        $('#projImagePreview').attr('src', e.target.result).removeClass('d-none');
      }
      reader.readAsDataURL(input.files[0]);
    } else {
      $('#projImagePreview').addClass('d-none').attr('src', '');
    }
  };

  // ─── Submit Form ─────────────────────────────
  $('#projectForm').submit(function(e) {
    e.preventDefault();
    const id = $('#projectId').val();
    const action = id ? 'update_project' : 'create_project';
    
    // Use FormData for file uploads
    const formData = new FormData(this);
    formData.append('action', action);

    $('#projSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

    $.ajax({
      url: ACTION_URL,
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function(res) {
        if (res.success) {
          Swal.fire({ icon: 'success', title: 'Success!', text: res.message, timer: 1500, showConfirmButton: false })
            .then(() => location.reload());
        } else {
          Swal.fire('Error', res.message, 'error');
          $('#projSubmitBtn').prop('disabled', false).html('<i class="ti ti-check me-1"></i>Save Project');
        }
      },
      error: function() {
        Swal.fire('Error', 'Request failed. Please try again.', 'error');
        $('#projSubmitBtn').prop('disabled', false).html('<i class="ti ti-check me-1"></i>Save Project');
      }
    });
  });
});

function updateProgress(val) {
  $('#progressVal').text(val + '%');
  
  // Update slider background gradient to simulate progress bar
  const color = val >= 80 ? '#13DEB9' : (val >= 40 ? '#1f52fa' : '#FFAE1F');
  const gradient = `linear-gradient(to right, ${color} 0%, ${color} ${val}%, #e9ecef ${val}%, #e9ecef 100%)`;
  $('#projProgress').attr('style', function(i, s) {
    return (s || '') + `; background: ${gradient} !important;`;
  });
}


// ─── View ────────────────────────────────────

function viewProject(id) {
  const modal = new bootstrap.Modal(document.getElementById('viewProjectModal'));
  $('#viewProjectContent').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
  modal.show();

  $.post('actions/admin_actions.php', { action: 'get_project', id: id }, function(res) {
    if (res.success) {
      const p = res.project;
      const statusClass = p.status === 'completed' ? 'success' : (p.status === 'active' ? 'primary' : 'warning');
      const priorityClass = p.priority === 'high' ? 'danger' : (p.priority === 'medium' ? 'warning' : 'info');
      
      let imgHtml = '';
      if (p.image) {
        imgHtml = `<div class="mb-4 text-center bg-light rounded" style="padding: 10px;">
                     <img src="../${p.image}" alt="${p.name}" class="img-fluid rounded" style="max-height: 400px; object-fit: contain; width: 100%;">
                   </div>`;
      }

      let html = `
        <div class="p-4">
          <div class="row g-4">
            <div class="col-md-7">
              ${imgHtml}
              <h4 class="fw-bold mb-1 text-primary">${p.name}</h4>
              <p class="text-muted mb-4">${p.service_name || 'No Service Assigned'}</p>
              
              <div class="mb-4">
                <h6 class="fw-bold text-uppercase small text-muted mb-2">Description</h6>
                <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">${p.description || 'No description provided.'}</div>
              </div>

              <div class="mb-4">
                <h6 class="fw-bold text-uppercase small text-muted mb-2">Internal Notes</h6>
                <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">${p.notes || 'No internal notes.'}</div>
              </div>

              <div class="mb-4">
                <h6 class="fw-bold text-uppercase small text-muted mb-2">Technologies Used</h6>
                <div class="d-flex flex-wrap gap-2">
                  ${p.tech_stacks && p.tech_stacks.length > 0 
                    ? p.tech_stacks.map(t => `<span class="badge border text-dark fw-normal bg-white p-2">
                        <i class="ti ${t.icon} text-primary me-1"></i> ${t.name}
                      </span>`).join('') 
                    : '<span class="text-muted small italic">No technologies listed.</span>'}
                </div>
              </div>
            </div>
            
            <div class="col-md-5 border-start ps-md-4">
              <div class="mb-3">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Status</label>
                <span class="badge bg-light-${statusClass} text-${statusClass} rounded-pill px-3 text-capitalize">${p.status}</span>
              </div>
              <div class="mb-3">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Priority</label>
                <span class="badge bg-light-${priorityClass} text-${priorityClass} rounded-pill px-3 text-capitalize">${p.priority}</span>
              </div>
              <div class="mb-3">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Client</label>
                <div class="fw-semibold text-dark">${p.client_name || '—'}</div>
              </div>
              <div class="mb-3">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Manager</label>
                <div class="fw-semibold text-dark">${p.manager_name || '—'}</div>
              </div>
              <div class="mb-3">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Budget</label>
                <div class="fw-semibold text-primary">
                  <?php 
                    $symbol = $currencySymbol;
                    switch($currencySymbol) {
                      case 'USD': $symbol = '$'; break;
                      case 'EUR': $symbol = '€'; break;
                      case 'GBP': $symbol = '£'; break;
                      case 'PHP': $symbol = '₱'; break;
                      case 'JPY': $symbol = '¥'; break;
                      case 'SGD': $symbol = 'S$'; break;
                    }
                    echo $symbol;
                  ?>${parseFloat(p.budget).toLocaleString(undefined, {minimumFractionDigits: 2})}</div>
              </div>
              <div class="mb-3">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Progress</label>
                <div class="d-flex align-items-center gap-2 mt-1">
                  <div class="progress flex-grow-1" style="height: 6px;">
                    <div class="progress-bar" style="width: ${p.progress_percentage}%"></div>
                  </div>
                  <span class="fw-bold small">${parseInt(p.progress_percentage)}%</span>
                </div>
              </div>

              <hr class="my-3">

              <div class="mb-2">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Start Date</label>
                <div class="small fw-semibold text-dark">${p.start_date || 'Not set'}</div>
              </div>
              <div class="mb-2">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">End Date</label>
                <div class="small fw-semibold text-dark">${p.end_date || 'Not set'}</div>
              </div>
              <div class="mb-2">
                <label class="d-block small text-muted text-uppercase fw-bold mb-1">Created At</label>
                <div class="small text-muted">${p.created_at}</div>
              </div>
            </div>
          </div>
        </div>
      `;
      $('#viewProjectContent').html(html);
    } else {
      Swal.fire('Error', res.message, 'error');
      modal.hide();
    }
  }, 'json');
}

// ─── Edit ────────────────────────────────────
function editProject(id) {
  $.post('actions/admin_actions.php', { action: 'get_project', id: id }, function(res) {
    if (!res.success) { Swal.fire('Error', res.message, 'error'); return; }
    const p = res.project;
    $('#projectId').val(p.id);
    $('#projName').val(p.name);
    $('#projDesc').val(p.description);
    $('#projNotes').val(p.notes);
    $('#projClientId').val(p.client_id);
    // Find client name for the search input
    const clientOpt = $('#clientList option').filter(function() {
      return $(this).data('id') == p.client_id;
    });
    if (clientOpt.length) {
      $('#projClientSearch').val(clientOpt.val());
    } else {
      $('#projClientSearch').val(p.client_name || '');
    }

    $('#projServiceId').val(p.service_id);
    $('#projManagerId').val(p.assigned_manager_id);
    $('#projStatus').val(p.status);
    $('#projPriority').val(p.priority);
    $('#projBudget').val(p.budget);
    $('#projStartDate').val(p.start_date);
    $('#projEndDate').val(p.end_date);
    $('#projProgress').val(p.progress_percentage);
    updateProgress(p.progress_percentage);


    // Handle image preview
    $('#projImage').val(''); // Clear file input
    if (p.image) {
      $('#projImagePreview').attr('src', '../' + p.image).removeClass('d-none');
    } else {
      $('#projImagePreview').addClass('d-none').attr('src', '');
    }

    // Handle tech stack checkboxes
    $('.tech-checkbox').prop('checked', false);
    if (p.tech_stack_ids && Array.isArray(p.tech_stack_ids)) {
      p.tech_stack_ids.forEach(tid => {
        $(`#tech_${tid}`).prop('checked', true);
      });
    }

    $('#projectModalLabel').text('Edit Project');
    $('#projSubmitBtn').html('<i class="ti ti-check me-1"></i>Update Project');
    const modal = new bootstrap.Modal(document.getElementById('projectModal'));
    document.body.appendChild(document.getElementById('projectModal'));
    modal.show();
  }, 'json');
}

// ─── Delete ──────────────────────────────────
function deleteProjectConfirm(id, name) {
  Swal.fire({
    title: 'Delete Project?',
    text: `"${name}" will be permanently removed.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then(result => {
    if (result.isConfirmed) {
      $.post('actions/admin_actions.php', { action: 'delete_project', id: id }, function(res) {
        if (res.success) {
          Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false })
            .then(() => location.reload());
        } else {
          Swal.fire('Error', res.message, 'error');
        }
      }, 'json');
    }
  });
}
</script>
</body>
</html>
