<?php
require_once 'components/auth_check.php';

if (!hasPermission('milestones.view')) {
    header('Location: index.php');
    exit;
}

$can_create = hasPermission('milestones.create');
$can_complete = hasPermission('milestones.complete');
$can_delete = hasPermission('milestones.delete');
$can_edit = hasPermission('milestones.edit');
$can_print = hasPermission('milestones.print');

// No PHP data fetching here, strictly AJAX/jQuery driven.
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Milestones</title>
<?php include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css">
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
  <style>
    .table th {
      font-weight: 600;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      padding: 0.5em 1em;
    }
    .dataTables_wrapper .dataTables_length, 
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: #666;
    }
    .milestone-status-badge {
      font-size: 0.75rem;
    }
    .milestone-progress {
      height: 8px;
    }
    
    /* Card Grid Styles */
    #milestonesTable {
        display: none !important;
    }
    .milestone-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: 1px solid rgba(0,0,0,0.04);
        border-radius: 1rem;
        background: #fff;
    }
    .milestone-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
        border-color: rgba(0,0,0,0.08);
    }
    .milestone-card .card-title-link {
        color: #2A3547;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .milestone-card:hover .card-title-link {
        color: #5D87FF;
    }
    .status-accent {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .btn-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        background: #f6f9fc;
        color: #5A6A85;
    }
    .btn-icon:hover {
        background: #e2e8f0;
        color: #2A3547;
    }
    .owner-avatar {
        width: 38px;
        height: 38px;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .owner-initials {
        width: 38px;
        height: 38px;
        font-size: 14px;
        font-weight: 700;
        background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
        color: #5D87FF;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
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
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="card-title mb-0">Milestones Management</h3>
                    <p class="text-muted mb-0">Track project milestones and key deliverables</p>
                  </div>
                  <div>
                    <?php if ($can_create): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#milestoneModal" onclick="openAddModal()">
                      <i class="ti ti-plus me-1"></i> Add New Milestone
                    </button>
                    <?php endif; ?>
                    <?php if ($can_print): ?>
                    <button class="btn btn-outline-primary ms-2" onclick="window.print()">
                      <i class="ti ti-printer me-1"></i> Print
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Milestone Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="planned">Planned</option>
                      <option value="in-progress">In Progress</option>
                      <option value="completed">Completed</option>
                      <option value="overdue">Overdue</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Project</label>
                    <select class="form-select" id="projectFilter">
                      <option value="">All Projects</option>
                      <!-- Populated via AJAX -->
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" id="priorityFilter">
                      <option value="">All Priorities</option>
                      <option value="high">High</option>
                      <option value="medium">Medium</option>
                      <option value="low">Low</option>
                    </select>
                  </div>
                  <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-secondary me-2" id="resetFilter">Reset</button>
                    <button class="btn btn-primary" id="applyFilter">Apply</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Milestones Data Table / Grid -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive overflow-hidden">
                  <table id="milestonesTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Milestone Name</th>
                        <th>Project</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Populated via DataTables AJAX -->
                    </tbody>
                  </table>
                  
                  <!-- Custom Grid View Container -->
                  <div id="milestonesGrid" class="row g-4 mt-1"></div>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
        
      </div>
      
      <!-- Create/Edit Milestone Modal -->
      <div class="modal fade" id="milestoneModal" tabindex="-1" aria-labelledby="milestoneModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="milestoneModalLabel">Add New Milestone</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="milestoneForm">
                <input type="hidden" id="milestoneId" name="id">
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="milestoneName" class="form-label">Milestone Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="milestoneName" placeholder="Enter milestone name" required>
                      </div>
                      <div class="mb-3">
                        <label for="milestoneProject" class="form-label">Project <span class="text-danger">*</span></label>
                        <select class="form-select select2-icons" name="project_id" id="milestoneProject" required style="width: 100%;">
                          <option value="">Select completed project</option>
                          <!-- Populated via AJAX -->
                        </select>
                      </div>
                      <div class="mb-3">
                        <label for="milestoneStatus" class="form-label">Status</label>
                        <select class="form-select select2-icons" name="status" id="milestoneStatus" style="width: 100%;">
                          <option value="planned" data-icon="ti ti-calendar-event text-primary" selected>Planned</option>
                          <option value="in-progress" data-icon="ti ti-clock text-warning">In Progress</option>
                          <option value="completed" data-icon="ti ti-check text-success">Completed</option>
                          <option value="overdue" data-icon="ti ti-alert-triangle text-danger">Overdue</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label for="milestonePriority" class="form-label">Priority</label>
                        <select class="form-select select2-icons" name="priority" id="milestonePriority" style="width: 100%;">
                          <option value="high" data-icon="ti ti-arrow-up text-danger">High</option>
                          <option value="medium" data-icon="ti ti-minus text-warning" selected>Medium</option>
                          <option value="low" data-icon="ti ti-arrow-down text-success">Low</option>
                        </select>
                      </div>
                      <div class="mb-3">
                        <label for="milestoneDueDate" class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="due_date" id="milestoneDueDate">
                      </div>
                      <div class="mb-3">
                        <label for="milestoneOwner" class="form-label">Owner</label>
                        <select class="form-select" name="owner_id" id="milestoneOwner">
                          <option value="">Select owner</option>
                          <!-- Populated via AJAX -->
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="milestoneDescription" class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="milestoneDescription" rows="3" placeholder="Enter milestone description"></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary" id="btnSaveMilestone">Save Milestone</button>
                </div>
            </form>
          </div>
        </div>
      </div>
      
      <!-- View Milestone Modal -->
      <div class="modal fade" id="viewMilestoneModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title fw-bold">Milestone Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewMilestoneContent">
                <!-- Content injected via JS -->
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

     <?php include('components/footer.php'); ?>
      </div>
    </div>
  </div>
 <?php include('components/scripts.php'); ?>
 <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 <script>
   const PERMISSIONS = {
       create: <?= $can_create ? 'true' : 'false' ?>,
       complete: <?= $can_complete ? 'true' : 'false' ?>,
       delete: <?= $can_delete ? 'true' : 'false' ?>,
       edit: <?= $can_edit ? 'true' : 'false' ?>,
       print: <?= $can_print ? 'true' : 'false' ?>
   };

   function escapeHtml(unsafe) {
       if(!unsafe) return '';
       return unsafe
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
   }
   
   function ucwords(str) {
       return (str + '').replace(/^([a-z])|\s+([a-z])/g, function ($1) {
           return $1.toUpperCase();
       });
   }

   var dt;
   
   $(document).ready(function() {
     
     // Select2 custom template for icons
     function formatIconTemplate(state) {
        if (!state.id) return state.text;
        var icon = $(state.element).data('icon');
        if (!icon) return state.text;
        return $('<span><i class="' + icon + ' me-2 fs-5"></i>' + escapeHtml(state.text) + '</span>');
     }

     function initSelect2() {
         $('.select2-icons').select2({
             theme: 'bootstrap-5',
             dropdownParent: $('#milestoneModal'),
             templateResult: formatIconTemplate,
             templateSelection: formatIconTemplate,
             minimumResultsForSearch: 10
         });
     }

     // Load Options
     $.post('actions/admin_actions.php', { action: 'get_milestone_options' }, function(res) {
        if(res.success) {
            let projectOpts = '<option value="">Select completed project</option>';
            let filterOpts = '<option value="">All Projects</option>';
            
            res.projects.forEach(p => {
                let status = p.status ? p.status.toLowerCase() : 'active';
                let statusIcon = 'ti ti-circle';
                let statusClass = 'text-secondary';
                if(status === 'completed') { statusIcon = 'ti ti-check'; statusClass = 'text-success'; }
                else if(status === 'active') { statusIcon = 'ti ti-player-play'; statusClass = 'text-primary'; }
                else if(status === 'on hold') { statusIcon = 'ti ti-player-pause'; statusClass = 'text-warning'; }
                else if(status === 'cancelled') { statusIcon = 'ti ti-x'; statusClass = 'text-danger'; }
                
                let label = escapeHtml(p.name);
                let iconData = `${statusIcon} ${statusClass}`;
                
                // Add to filter dropdown (shows all projects)
                filterOpts += `<option value="${escapeHtml(p.name)}" data-icon="${iconData}">${label}</option>`;
                
                // Add to add/edit modal dropdown (ONLY completed projects)
                if (status === 'completed') {
                    projectOpts += `<option value="${p.id}" data-icon="${iconData}">${label}</option>`;
                }
            });
            $('#milestoneProject').html(projectOpts);
            $('#projectFilter').html(filterOpts);
            
            let userOpts = '<option value="">Select owner</option>';
            res.users.forEach(u => {
                userOpts += `<option value="${u.id}">${escapeHtml(u.first_name + ' ' + u.last_name)} (${escapeHtml(u.role_name)})</option>`;
            });
            $('#milestoneOwner').html(userOpts);

            // Initialize Select2 after options are populated
            initSelect2();
        }
     }, 'json');

     // Initialize DataTable via AJAX
     dt = $('#milestonesTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[3, "desc"]], // Sort by due date
       "ajax": {
           "url": "actions/admin_actions.php",
           "type": "POST",
           "data": { action: "get_all_milestones" }
       },
       "columns": [
           { 
               "data": "id",
               "orderable": false,
               "render": function(data, type, row) {
                   return `<div class="form-check"><input class="form-check-input milestone-checkbox" type="checkbox" value="${data}"></div>`;
               }
           },
           { 
               "data": "name",
               "render": function(data, type, row) {
                   let avatar = row.owner_image ? "../" + escapeHtml(row.owner_image) : "assets/images/profile/user-1.jpg";
                   let ownerHtml = '';
                   if(row.owner_id) {
                       ownerHtml = `<img src="${avatar}" alt="user" class="rounded-circle me-2" width="32" height="32" title="${escapeHtml(row.owner_name)}">`;
                   } else {
                       ownerHtml = `<div class="rounded-circle me-2 bg-light d-flex align-items-center justify-content-center text-muted" style="width:32px; height:32px; font-size:12px;">U</div>`;
                   }
                   
                   let ownerText = row.owner_name ? `<small class="text-muted">Owner: ${escapeHtml(row.owner_name)}</small>` : '';
                   
                   return `<div class="d-flex align-items-center">
                            ${ownerHtml}
                            <div>
                              <h6 class="mb-0">${escapeHtml(data)}</h6>
                              ${ownerText}
                            </div>
                          </div>`;
               }
           },
           { "data": "project_name", "render": $.fn.dataTable.render.text() },
           { 
               "data": "due_date",
               "render": function(data) {
                   return data ? data : '—';
               }
           },
           { 
               "data": "status",
               "render": function(data) {
                    let statusClass = 'light-secondary';
                    let statusText = 'text-secondary';
                    switch(data.toLowerCase()) {
                        case 'planned': statusClass = 'light-primary'; statusText = 'text-primary'; break;
                        case 'in-progress': statusClass = 'light-warning'; statusText = 'text-warning'; break;
                        case 'completed': statusClass = 'light-success'; statusText = 'text-success'; break;
                        case 'overdue': statusClass = 'light-danger'; statusText = 'text-danger'; break;
                    }
                    return `<span class="badge bg-${statusClass} ${statusText} milestone-status-badge text-capitalize">${escapeHtml(data)}</span>`;
               }
           },
           { 
               "data": "priority",
               "visible": false, // Hidden but searchable
               "render": function(data) {
                   return escapeHtml(data);
               }
           },
           { 
               "data": null,
               "orderable": false,
               "render": function(data, type, row) {
                    let completeAction = '';
                    if(row.status.toLowerCase() !== 'completed') {
                        completeAction = `<li><a class="dropdown-item" href="javascript:void(0)" onclick="updateStatus(${row.id}, 'completed')"><i class="ti ti-check me-2 text-success"></i>Mark Complete</a></li>`;
                    }
                    
                    return `
                      <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                          Actions
                        </button>
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" href="javascript:void(0)" onclick="viewMilestone(${row.id})"><i class="ti ti-eye me-2 text-info"></i>View</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0)" onclick="editMilestone(${row.id})"><i class="ti ti-edit me-2 text-primary"></i>Edit</a></li>
                          ${completeAction}
                          <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteMilestone(${row.id}, '${escapeHtml(row.name).replace(/'/g, "\\'")}')"><i class="ti ti-trash me-2"></i>Delete</a></li>
                        </ul>
                      </div>
                    `;
               }
           }
       ],
       "language": {
         "search": "Search milestones:",
         "emptyTable": "No milestones found."
       },
       "drawCallback": function(settings) {
           var api = this.api();
           var data = api.rows({page: 'current'}).data();
           var $grid = $('#milestonesGrid');
           $grid.empty();
           
           if(data.length === 0) {
               $grid.html('<div class="col-12 text-center py-5 text-muted">No milestones found.</div>');
               return;
           }

           data.each(function(row) {
                let statusClass = 'light-secondary';
                let statusText = 'text-secondary';
                let statusIcon = '⚪';
                switch(row.status.toLowerCase()) {
                    case 'planned': statusClass = 'light-primary'; statusText = 'text-primary'; statusIcon = '🗓️'; break;
                    case 'in-progress': statusClass = 'light-warning'; statusText = 'text-warning'; statusIcon = '⏳'; break;
                    case 'completed': statusClass = 'light-success'; statusText = 'text-success'; statusIcon = '✅'; break;
                    case 'overdue': statusClass = 'light-danger'; statusText = 'text-danger'; statusIcon = '⚠️'; break;
                }

                let priorityClass = 'light-secondary';
                let priorityText = 'text-secondary';
                let priorityIcon = '⚪';
                switch(row.priority.toLowerCase()) {
                    case 'low': priorityClass = 'light-success'; priorityText = 'text-success'; priorityIcon = '🟢'; break;
                    case 'medium': priorityClass = 'light-warning'; priorityText = 'text-warning'; priorityIcon = '🟡'; break;
                    case 'high': priorityClass = 'light-danger'; priorityText = 'text-danger'; priorityIcon = '🔴'; break;
                }

                let completeAction = '';
                if(row.status.toLowerCase() !== 'completed' && PERMISSIONS.complete) {
                    completeAction = `<li><a class="dropdown-item py-2" href="javascript:void(0)" onclick="updateStatus(${row.id}, 'completed')"><i class="ti ti-check me-2 text-success fs-5"></i> Mark Complete</a></li>`;
                }
                
                let editAction = PERMISSIONS.edit ? `<li><a class="dropdown-item py-2" href="javascript:void(0)" onclick="editMilestone(${row.id})"><i class="ti ti-edit me-2 text-primary fs-5"></i> Edit</a></li>` : '';
                let deleteAction = PERMISSIONS.delete ? `<li><hr class="dropdown-divider"></li><li><a class="dropdown-item py-2 text-danger" href="javascript:void(0)" onclick="deleteMilestone(${row.id}, '${escapeHtml(row.name).replace(/'/g, "\\'")}')"><i class="ti ti-trash me-2 fs-5"></i> Delete</a></li>` : '';

                let avatar = row.owner_image ? "../" + escapeHtml(row.owner_image) : null;
                let ownerHtml = avatar 
                    ? `<img src="${avatar}" alt="user" class="rounded-circle owner-avatar" title="${escapeHtml(row.owner_name)}">`
                    : `<div class="owner-initials" title="${row.owner_name ? escapeHtml(row.owner_name) : 'Unassigned'}">${row.owner_name ? escapeHtml(row.owner_name).charAt(0).toUpperCase() : 'U'}</div>`;

                let statusHex = '#eaeff4'; // secondary
                if(statusClass === 'light-primary') statusHex = '#5D87FF';
                else if(statusClass === 'light-success') statusHex = '#13DEB9';
                else if(statusClass === 'light-warning') statusHex = '#FFAE1F';
                else if(statusClass === 'light-danger') statusHex = '#FA896B';

                let cardHtml = `
                <div class="col-md-6 col-lg-4">
                  <div class="card h-100 milestone-card position-relative overflow-hidden">
                    <div class="status-accent" style="background-color: ${statusHex}"></div>
                    <div class="card-body p-4 pt-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-${statusClass} ${statusText} fw-bold rounded-pill px-3 py-2 text-capitalize" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                ${statusIcon} ${escapeHtml(row.status)}
                            </span>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon rounded-circle" type="button" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical fs-5"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                                    <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick="viewMilestone(${row.id})"><i class="ti ti-eye me-2 text-info fs-5"></i> View</a></li>
                                    ${editAction}
                                    ${completeAction}
                                    ${deleteAction}
                                </ul>
                            </div>
                        </div>
                        
                        <a href="javascript:void(0)" onclick="viewMilestone(${row.id})" class="card-title-link">
                            <h5 class="fw-bold mb-2" style="line-height:1.4; font-size: 1.15rem;">${escapeHtml(row.name)}</h5>
                        </a>
                        <p class="text-muted small mb-3 fw-medium"><i class="ti ti-layout-board me-1 text-primary"></i>${escapeHtml(row.project_name)}</p>
                        
                        <p class="text-muted small text-truncate-2 mb-4" style="min-height: 40px; line-height:1.6; color: #5A6A85;">
                            ${escapeHtml(row.description) || 'No additional description provided for this milestone.'}
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center">
                                ${ownerHtml}
                                <div class="ms-2">
                                    <p class="mb-0 small fw-bold text-dark" style="font-size:13px;">${row.owner_name ? escapeHtml(row.owner_name) : 'Unassigned'}</p>
                                    <p class="mb-0 text-muted" style="font-size:11px;">Milestone Owner</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="mb-1 small text-dark fw-semibold"><i class="ti ti-calendar-event me-1 text-muted"></i>${row.due_date ? escapeHtml(row.due_date) : 'No Date'}</p>
                                <span class="badge bg-${priorityClass} ${priorityText} px-2 py-1 text-capitalize fw-bold rounded-pill" style="font-size: 10px;">${priorityIcon} ${escapeHtml(row.priority)}</span>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
                `;
                $grid.append(cardHtml);
           });
       }
     });

     // Custom filtering
     $.fn.dataTable.ext.search.push(function(settings, data) {
         if (settings.nTable.id !== 'milestonesTable') return true;
         const status = $('#statusFilter').val().toLowerCase();
         const project = $('#projectFilter').val().toLowerCase();
         const priority = $('#priorityFilter').val().toLowerCase();
         
         const rowStatus = data[4].toLowerCase();
         const rowProject = data[2].toLowerCase();
         const rowPriority = data[5].toLowerCase(); // Priority text in hidden col
         
         if (status && !rowStatus.includes(status)) return false;
         if (project && !rowProject.includes(project)) return false;
         if (priority && !rowPriority.includes(priority)) return false;
         return true;
     });

     $('#applyFilter').click(function() {
         dt.draw();
     });

     $('#resetFilter').click(function() {
         $('#statusFilter').val('');
         $('#projectFilter').val('');
         $('#priorityFilter').val('');
         dt.draw();
     });
     
     // Select all checkboxes
     $('#selectAll').click(function() {
       var checked = $(this).prop('checked');
       $('.milestone-checkbox').prop('checked', checked);
     });
     
     // Individual checkbox click
     $(document).on('click', '.milestone-checkbox', function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Form Submit
     $('#milestoneForm').submit(function(e) {
         e.preventDefault();
         const id = $('#milestoneId').val();
         const action = id ? 'update_milestone' : 'create_milestone';
         
         $.ajax({
             url: 'actions/admin_actions.php',
             type: 'POST',
             data: $(this).serialize() + '&action=' + action,
             dataType: 'json',
             success: function(res) {
                 if (res.success) {
                     Swal.fire({icon: 'success', title: 'Success!', text: res.message, timer: 1500, showConfirmButton: false})
                     .then(() => {
                         $('#milestoneModal').modal('hide');
                         dt.ajax.reload();
                     });
                 } else {
                     Swal.fire('Error', res.message, 'error');
                 }
             },
             error: function() {
                 Swal.fire('Error', 'Request failed. Please try again.', 'error');
             }
         });
     });
   });

   function openAddModal() {
       $('#milestoneForm')[0].reset();
       $('#milestoneId').val('');
       $('#milestoneProject').val('').trigger('change');
       $('#milestoneStatus').val('planned').trigger('change');
       $('#milestonePriority').val('medium').trigger('change');
       $('#milestoneOwner').val('');
       $('#milestoneModalLabel').text('Add New Milestone');
       $('#btnSaveMilestone').text('Save Milestone');
   }

   function editMilestone(id) {
       $.post('actions/admin_actions.php', { action: 'get_milestone', id: id }, function(res) {
           if(res.success) {
               const m = res.milestone;
               $('#milestoneId').val(m.id);
               $('#milestoneName').val(m.name);
               $('#milestoneProject').val(m.project_id).trigger('change');
               $('#milestoneStatus').val(m.status).trigger('change');
               $('#milestonePriority').val(m.priority).trigger('change');
               $('#milestoneDueDate').val(m.due_date);
               $('#milestoneOwner').val(m.owner_id);
               $('#milestoneDescription').val(m.description);

               $('#milestoneModalLabel').text('Edit Milestone');
               $('#btnSaveMilestone').text('Update Milestone');
               
               const modal = new bootstrap.Modal(document.getElementById('milestoneModal'));
               modal.show();
           } else {
               Swal.fire('Error', res.message, 'error');
           }
       }, 'json');
   }

   function viewMilestone(id) {
       $.post('actions/admin_actions.php', { action: 'get_milestone', id: id }, function(res) {
           if(res.success) {
               const m = res.milestone;
               let statusColor = 'secondary';
               if(m.status === 'completed') statusColor = 'success';
               else if(m.status === 'in-progress') statusColor = 'warning';
               else if(m.status === 'planned') statusColor = 'primary';
               else if(m.status === 'overdue') statusColor = 'danger';

               let priorityColor = 'secondary';
               if(m.priority === 'high') priorityColor = 'danger';
               else if(m.priority === 'medium') priorityColor = 'warning';
               else if(m.priority === 'low') priorityColor = 'success';

               const html = `
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="mb-3 fw-bold">${escapeHtml(m.name)}</h4>
                        <div class="mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Description</h6>
                            <p>${escapeHtml(m.description) || 'No description provided.'}</p>
                        </div>
                    </div>
                    <div class="col-md-4 border-start">
                        <div class="mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Project</h6>
                            <p class="fw-semibold">${escapeHtml(m.project_name) || 'N/A'}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Owner</h6>
                            <p class="fw-semibold">${escapeHtml(m.owner_name) || 'Unassigned'}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Status</h6>
                            <span class="badge bg-light-${statusColor} text-${statusColor} text-capitalize">${escapeHtml(m.status)}</span>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Priority</h6>
                            <span class="badge bg-light-${priorityColor} text-${priorityColor} text-capitalize">${escapeHtml(m.priority)} Priority</span>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Due Date</h6>
                            <p class="fw-semibold">${escapeHtml(m.due_date) || 'N/A'}</p>
                        </div>
                    </div>
                </div>
               `;
               $('#viewMilestoneContent').html(html);
               const modal = new bootstrap.Modal(document.getElementById('viewMilestoneModal'));
               modal.show();
           } else {
               Swal.fire('Error', res.message, 'error');
           }
       }, 'json');
   }

   function updateStatus(id, status) {
        Swal.fire({
            title: 'Mark as ' + status + '?',
            text: "This will update the milestone status.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, update it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('actions/admin_actions.php', { action: 'update_milestone_status', id: id, status: status }, function(res) {
                    if (res.success) {
                        Swal.fire({icon: 'success', title: 'Updated!', text: res.message, timer: 1500, showConfirmButton: false})
                        .then(() => dt.ajax.reload(null, false));
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                }, 'json');
            }
        });
   }

   function deleteMilestone(id, name) {
        Swal.fire({
            title: 'Delete Milestone?',
            text: `Are you sure you want to delete "${name}"? This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('actions/admin_actions.php', { action: 'delete_milestone', id: id }, function(res) {
                    if (res.success) {
                        Swal.fire({icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false})
                        .then(() => dt.ajax.reload(null, false));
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