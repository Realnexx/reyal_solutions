<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Users & Roles</title>
  <?php
  require_once '../core/auth/auth.php';
  requireLogin(); // This will redirect to login if not logged in
  include('components/links.php');
  require_once '../models/role_model.php';
  require_once '../models/department_model.php';
  ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    :root {
      --primary-color: #5d87ff;
      --secondary-color: #49beff;
      --bg-light: #f4f6f9;
      --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      --glass-bg: rgba(255, 255, 255, 0.9);
      --transition: all 0.3s ease;
    }

    body {
      background-color: var(--bg-light);
    }

    .card {
      border: none;
      border-radius: 20px;
      box-shadow: var(--card-shadow);
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      transition: var(--transition);
      margin-bottom: 24px;
    }

    .card:hover {
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }

    .page-header-card {
      background: linear-gradient(135deg, var(--primary-color), #4e62ff);
      color: white;
    }

    .page-header-card .text-muted {
      color: rgba(255, 255, 255, 0.8) !important;
    }

    /* Modern Tabs Styling */
    .nav-pills-custom {
      background: #eee;
      padding: 6px;
      border-radius: 14px;
      display: inline-flex;
    }

    .nav-pills-custom .nav-link {
      border-radius: 10px;
      padding: 10px 24px;
      color: #777;
      font-weight: 600;
      transition: var(--transition);
      border: none;
    }

    .nav-pills-custom .nav-link.active {
      background: white;
      color: var(--primary-color);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .nav-pills-custom .nav-link:hover:not(.active) {
      background: rgba(255, 255, 255, 0.5);
    }

    /* Filter Section */
    .filter-card .form-label {
      font-weight: 600;
      font-size: 0.85rem;
      color: #555;
      margin-bottom: 8px;
    }

    .filter-card .form-select,
    .filter-card .form-control {
      border-radius: 12px;
      border: 1px solid #e1e4e8;
      padding: 10px 15px;
      font-size: 0.9rem;
    }

    /* Table Styling */
    #usersTable,
    #rolesTable {
      border: none !important;
    }

    .table thead th {
      background: transparent;
      border-bottom: 1px solid #eee !important;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 1px;
      color: #888;
      padding: 15px;
    }

    .table tbody td {
      padding: 15px;
      vertical-align: middle;
      border-bottom: 1px solid #f8f9fa;
    }

    .table tr:hover td {
      background: rgba(93, 135, 255, 0.02);
    }

    .user-status-badge {
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 600;
    }

    .role-badge {
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 600;
    }

    .btn {
      border-radius: 12px;
      padding: 10px 20px;
      font-weight: 600;
      transition: var(--transition);
    }

    .btn-primary {
      box-shadow: 0 4px 12px rgba(93, 135, 255, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(93, 135, 255, 0.4);
    }

    .action-btn {
      background: linear-gradient(135deg, var(--primary-color), #2d6eff);
      color: white !important;
      border: none;
      box-shadow: 0 4px 12px rgba(93, 135, 255, 0.25);
      font-weight: 600;
      border-radius: 10px;
      padding: 8px 16px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn:hover, .action-btn:focus, .action-btn[aria-expanded="true"] {
      background: linear-gradient(135deg, #2d6eff, var(--primary-color));
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(93, 135, 255, 0.4);
      color: white !important;
    }

    .avatar-img {
      border-radius: 12px;
      object-fit: cover;
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .tab-pane {
      animation: fadeIn 0.4s ease-out;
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
                <div class="d-flex align-items-center justify-content-between p-2">
                  <div>
                    <h3 class="fw-bold mb-1">Users & Roles</h3>
                    <p class="text-muted mb-0">Manage system users, departments, and access permissions</p>
                  </div>
                  <div>
                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#createUserModal">
                      <i class="ti ti-user-plus me-1"></i> Add User
                    </button>
                    <button class="btn btn-outline-primary me-2" data-bs-toggle="modal"
                      data-bs-target="#createRoleModal">
                      <i class="ti ti-shield-plus me-1"></i> Add Role
                    </button>
                    <button class="btn btn-outline-secondary" id="manageSystemPermsBtn" data-bs-toggle="modal"
                      data-bs-target="#systemPermissionsModal">
                      <i class="ti ti-lock me-1"></i> Manage Permissions
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Filter Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card filter-card">
              <div class="card-body p-4">
                <div class="row align-items-end">
                  <div class="col-md-3">
                    <label class="form-label">Account Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive</option>
                      <option value="Pending">Pending</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">User Role</label>
                    <select class="form-select" id="roleFilter">
                      <option value="">All Roles</option>
                      <?php
                      $roles_list = getAllRolesWithCounts();
                      foreach ($roles_list as $role): ?>
                        <option value="<?php echo $role['id']; ?>"><?php echo $role['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select class="form-select" id="departmentFilter">
                      <option value="">All Departments</option>
                      <?php
                      $dept_list = getAllDepartments();
                      foreach ($dept_list as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <div class="d-flex gap-2">
                      <button class="btn btn-light w-50" id="resetFilter">
                        <i class="ti ti-refresh me-1"></i> Reset
                      </button>
                      <button class="btn btn-primary w-50" id="applyFilter">
                        <i class="ti ti-filter me-1"></i> Apply
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabs for Users and Roles -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-center mb-4">
                  <div class="nav-pills-custom" id="userRoleTab" role="tablist">
                    <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users"
                      type="button" role="tab">
                      <i class="ti ti-users me-2"></i> Users
                    </button>
                    <button class="nav-link" id="roles-tab" data-bs-toggle="tab" data-bs-target="#roles" type="button"
                      role="tab">
                      <i class="ti ti-shield-lock me-2"></i> Roles & Permissions
                    </button>
                  </div>
                </div>

                <div class="tab-content mt-3" id="userRoleTabContent">
                  <!-- Users Tab -->
                  <div class="tab-pane fade show active" id="users" role="tabpanel">
                    <div class="table-responsive">
                      <table id="usersTable" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                          <tr>
                            <th>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllUsers">
                              </div>
                            </th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody id="usersList">
                          <!-- Users will be loaded via AJAX -->
                        </tbody>
                      </table>
                    </div>


                  </div>

                  <!-- Roles Tab -->
                  <div class="tab-pane fade" id="roles" role="tabpanel">
                    <div class="table-responsive">
                      <table id="rolesTable" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                          <tr>
                            <th>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllRoles">
                              </div>
                            </th>
                            <th>Role Name</th>
                            <th>Description</th>
                            <th>Permissions</th>
                            <th>Users</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1">
                              </div>
                            </td>
                            <td><span class="badge bg-light-primary text-primary role-badge">Admin</span></td>
                            <td>Full system access with all permissions</td>
                            <td>12 permissions</td>
                            <td>2 users</td>
                            <td>
                              <div class="dropdown">
                                <button class="btn btn-sm action-btn dropdown-toggle" type="button" id="roleActions1"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                  Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="roleActions1">
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit Role</a>
                                  </li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-settings me-2"></i>Manage
                                      Permissions</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-toggle-right me-2"></i>Edit
                                      Status</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="2">
                              </div>
                            </td>
                            <td><span class="badge bg-light-info text-info role-badge">Manager</span></td>
                            <td>Access to manage projects and teams</td>
                            <td>8 permissions</td>
                            <td>3 users</td>
                            <td>
                              <div class="dropdown">
                                <button class="btn btn-sm action-btn dropdown-toggle" type="button" id="roleActions2"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                  Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="roleActions2">
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit Role</a>
                                  </li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-settings me-2"></i>Manage
                                      Permissions</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-toggle-right me-2"></i>Edit
                                      Status</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="3">
                              </div>
                            </td>
                            <td><span class="badge bg-light-warning text-warning role-badge">Editor</span></td>
                            <td>Access to create and edit content</td>
                            <td>5 permissions</td>
                            <td>4 users</td>
                            <td>
                              <div class="dropdown">
                                <button class="btn btn-sm action-btn dropdown-toggle" type="button" id="roleActions3"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                  Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="roleActions3">
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit Role</a>
                                  </li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-settings me-2"></i>Manage
                                      Permissions</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-toggle-right me-2"></i>Edit
                                      Status</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="4">
                              </div>
                            </td>
                            <td><span class="badge bg-light-secondary text-secondary role-badge">User</span></td>
                            <td>Basic access to view and limited actions</td>
                            <td>3 permissions</td>
                            <td>15 users</td>
                            <td>
                              <div class="dropdown">
                                <button class="btn btn-sm action-btn dropdown-toggle" type="button" id="roleActions4"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                  Actions
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="roleActions4">
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit Role</a>
                                  </li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-settings me-2"></i>Manage
                                      Permissions</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-toggle-right me-2"></i>Edit
                                      Status</a></li>
                                  <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <!-- Bulk Actions for Roles -->
                    <div class="row mt-3">
                      <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                          <div>
                            <select class="form-select d-inline-block w-auto me-2">
                              <option>Bulk Actions</option>
                              <option>Update Permissions</option>
                              <option>Delete Selected</option>
                            </select>
                            <button class="btn btn-primary">Apply</button>
                          </div>
                          <div>
                            <span class="text-muted">Showing 1 to 4 of 4 entries</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>







      <?php include('components/footer.php'); ?>
    </div>

    <!-- Role and User Modals -->
    <?php include('modals/role_modals.php'); ?>
    <?php include('modals/user_modals.php'); ?>

  </div>
  <?php include('components/scripts.php'); ?>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function () {
      // Initialize DataTables
      // Initialize DataTable for users with server-side processing
      var usersTable = $('#usersTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/user_datatable.php",
          "type": "POST",
          "data": function (d) {
            d.status = $('#statusFilter').val();
            d.role_id = $('#roleFilter').val();
            d.department_id = $('#departmentFilter').val();
          }
        },
        "columns": [
          { "data": 0, "orderable": false }, // Checkbox
          { "data": 1 }, // Name/Username
          { "data": 2 }, // Email
          { "data": 3 }, // Role
          { "data": 4 }, // Status
          { "data": 5, "orderable": false } // Actions
        ],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[1, "asc"]]
      });

      // Apply Filter
      $('#applyFilter').on('click', function () {
        usersTable.ajax.reload();
      });

      // Reset Filter
      $('#resetFilter').on('click', function () {
        $('#statusFilter').val('');
        $('#roleFilter').val('');
        $('#departmentFilter').val('');
        usersTable.ajax.reload();
      });

      // Initialize DataTable for roles with server-side processing
      var rolesTable = $('#rolesTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/role_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "orderable": false }, // Checkbox
          { "data": 1 }, // Role Name
          { "data": 2 }, // Description
          { "data": 3 }, // Permissions
          { "data": 4 }, // Users
          { "data": 5, "orderable": false } // Actions
        ],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[1, "asc"]]
      });

      // Save New Role
      $('#saveRole').on('click', function () {
        var roleName = $('#roleName').val();
        var roleDescription = $('#roleDescription').val();

        if (!roleName) {
          Swal.fire('Error', 'Role name is required', 'error');
          return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: {
            action: 'create_role',
            name: roleName,
            description: roleDescription
          },
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#createRoleModal').modal('hide');
              $('#addRoleForm')[0].reset();
              rolesTable.ajax.reload();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function () {
            Swal.fire('Error', 'An error occurred', 'error');
          },
          complete: function () {
            btn.prop('disabled', false).text('Add Role');
          }
        });
      });

      // Edit Role - Load Data
      $(document).on('click', '.edit-role', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: { action: 'get_role', id: id },
          success: function (response) {
            if (response.success) {
              $('#editRoleId').val(response.role.id);
              $('#editRoleName').val(response.role.name);
              $('#editRoleDescription').val(response.role.description);
              $('#editRoleModal').modal('show');
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          }
        });
      });

      // Update Role
      $('#updateRole').on('click', function () {
        var id = $('#editRoleId').val();
        var name = $('#editRoleName').val();
        var description = $('#editRoleDescription').val();

        if (!name) {
          Swal.fire('Error', 'Role name is required', 'error');
          return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');

        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: {
            action: 'update_role',
            id: id,
            name: name,
            description: description
          },
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#editRoleModal').modal('hide');
              rolesTable.ajax.reload();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function () {
            Swal.fire('Error', 'An error occurred', 'error');
          },
          complete: function () {
            btn.prop('disabled', false).text('Save Changes');
          }
        });
      });

      // Delete Role
      $(document).on('click', '.delete-role', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        Swal.fire({
          title: 'Are you sure?',
          text: "This will also remove permissions and user assignments!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/role_actions.php',
              type: 'POST',
              data: { action: 'delete_role', id: id },
              success: function (response) {
                if (response.success) {
                  Swal.fire('Deleted!', response.message, 'success');
                  rolesTable.ajax.reload();
                } else {
                  Swal.fire('Error', response.message, 'error');
                }
              }
            });
          }
        });
      });

      // Manage Permissions - Load Data
      $(document).on('click', '.manage-permissions', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: { action: 'get_role_permissions', id: id },
          success: function (response) {
            if (response.success) {
              $('#permissionRoleId').val(id);
              $('#searchRolePerms').val(''); // Clear search box

              // Find the role name from the table row
              var roleName = $(e.target).closest('tr').find('.role-badge').text();
              $('#permissionRoleName').text(roleName);

              renderRolePerms(response.all_permissions, response.role_permissions);
              $('#managePermissionsModal').modal('show');
            }
          }
        });
      });

      // Role Permissions Renderer (Accordion Style)
      function renderRolePerms(allPerms, rolePerms) {
        var accordion = $('#rolePermsAccordion');
        accordion.empty();

        if (!allPerms || allPerms.length === 0) {
          accordion.append('<div class="text-center py-5 text-muted">No permissions defined yet.</div>');
          return;
        }

        // Group by page_name
        var groups = {};
        $.each(allPerms, function (i, p) {
          var pg = p.page_name || 'System';
          if (!groups[pg]) groups[pg] = [];
          groups[pg].push(p);
        });

        var pageNames = Object.keys(groups).sort();

        $.each(pageNames, function (idx, pageName) {
          var safeName = pageName.replace(/[^a-z0-9]/gi, '_').toLowerCase();
          var collapseId = 'collapseRolePage_' + safeName + '_' + idx;
          var items = groups[pageName];

          var accordionItem = $('<div class="accordion-item border-0 mb-3 shadow-sm" style="border-radius: 12px; overflow: hidden;">');
          
          // Header
          var header = $('<h2 class="accordion-header">');
          var button = $('<button class="accordion-button collapsed py-3 px-4 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#' + collapseId + '" style="border-radius: 12px; box-shadow: none;">')
            .append('<div class="d-flex align-items-center w-100">' +
                      '<div class="bg-light-info text-info p-2 rounded-circle me-3"><i class="ti ti-settings fs-5"></i></div>' +
                      '<div>' +
                        '<span class="fw-bold text-dark fs-4">' + pageName + '</span>' +
                        '<div class="text-muted small">' + items.length + ' permissions available</div>' +
                      '</div>' +
                      '<div class="ms-auto me-3 text-info"><i class="ti ti-plus fs-5 accordion-icon"></i></div>' +
                    '</div>');
          
          header.append(button);
          accordionItem.append(header);

          // Body (Table)
          var collapse = $('<div id="' + collapseId + '" class="accordion-collapse collapse" data-bs-parent="#rolePermsAccordion">');
          var body = $('<div class="accordion-body bg-light-faint p-0">');
          
          var table = $('<table class="table table-hover align-middle mb-0">')
            .append('<thead class="table-light"><tr>' +
                      '<th class="ps-4 w-75">Permission</th>' +
                      '<th class="text-center w-25 pe-4">Allow Access<br>' +
                      '<a href="javascript:void(0)" class="small text-decoration-none text-primary select-all-group" data-target="#'+collapseId+'">All</a>' +
                      '<span class="mx-1 text-muted">|</span>' +
                      '<a href="javascript:void(0)" class="small text-decoration-none text-danger deselect-all-group" data-target="#'+collapseId+'">None</a>' +
                      '</th>' +
                    '</tr></thead>');
          
          var tbody = $('<tbody>');
          $.each(items, function (i, p) {
            var row = $('<tr>');
            row.append($('<td class="ps-4">').html('<div class="fw-bold">' + p.name + '</div><div class="text-muted small">' + (p.description || '') + '</div>'));

            var td = $('<td class="text-center">');
            var isChecked = rolePerms && rolePerms.indexOf(parseInt(p.id)) !== -1;

            var switchWrapper = $('<div class="form-check form-switch d-inline-block">');
            var input = $('<input>').addClass('form-check-input perm-checkbox').attr({
              type: 'checkbox',
              'data-permission-id': p.id,
              id: 'perm_' + p.id
            }).prop('checked', !!isChecked);
            
            switchWrapper.append(input);
            td.append(switchWrapper);
            row.append(td);
            tbody.append(row);
          });

          table.append(tbody);
          body.append(table);
          collapse.append(body);
          accordionItem.append(collapse);
          accordion.append(accordionItem);
        });
      }

      // Search functionality for Role Permissions
      $(document).on('keyup', '#searchRolePerms', function() {
        var query = $(this).val().toLowerCase().trim();
        
        if (query === '') {
          $('#rolePermsAccordion .accordion-item').show();
          $('#rolePermsAccordion tbody tr').show();
          $('#rolePermsAccordion .accordion-collapse').collapse('hide');
          return;
        }

        $('#rolePermsAccordion .accordion-item').each(function() {
          var accordionItem = $(this);
          var groupName = accordionItem.find('.accordion-header .fw-bold').text().toLowerCase();
          var hasMatchInRows = false;

          accordionItem.find('tbody tr').each(function() {
            var row = $(this);
            var text = row.text().toLowerCase();
            if (text.indexOf(query) > -1) {
              row.show();
              hasMatchInRows = true;
            } else {
              row.hide();
            }
          });

          if (groupName.indexOf(query) > -1 || hasMatchInRows) {
            accordionItem.show();
            var collapseElement = accordionItem.find('.accordion-collapse');
            if (!collapseElement.hasClass('show')) collapseElement.collapse('show');
          } else {
            accordionItem.hide();
          }
        });
      });

      // Save Permissions
      $('#savePermissions').on('click', function () {
        var id = $('#permissionRoleId').val();
        var permissions = [];

        $('#rolePermsAccordion input.perm-checkbox:checked').each(function () {
          permissions.push($(this).data('permission-id'));
        });

        var btn = $(this);

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: {
            action: 'update_role_permissions',
            id: id,
            permissions: permissions
          },
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#managePermissionsModal').modal('hide');
              rolesTable.ajax.reload();
              
              if (response.is_self) {
                  // Admin modified their own role! Update sidebar links dynamically without page loads
                  $('.sidebar-item[data-permission]').each(function() {
                      var slug = $(this).data('permission');
                      if (response.active_slugs.includes(slug)) {
                          $(this).removeClass('d-none');
                      } else {
                          $(this).addClass('d-none');
                      }
                  });
              }
              
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function () {
            Swal.fire('Error', 'An error occurred', 'error');
          },
          complete: function () {
            btn.prop('disabled', false).text('Save Permissions');
          }
        });
      });

      // Select/Deselect All Users
      $('#selectAllUsers').click(function () {
        $('#usersList input.user-checkbox').prop('checked', this.checked);
      });

      // Save New User
      $('#saveUser').on('click', function () {
        var formData = $('#addUserForm').serializeArray();
        formData.push({ name: 'action', value: 'create_user' });

        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
          url: 'actions/user_actions.php',
          type: 'POST',
          dataType: 'json',
          data: formData,
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#createUserModal').modal('hide');
              $('#addUserForm')[0].reset();
              usersTable.ajax.reload();
            } else {
              console.error("Create User Error:", response.message);
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function (xhr, status, error) {
            console.error("Create User Error:", status, error, xhr.responseText);
            Swal.fire('Error', 'AJAX Error: ' + xhr.responseText.substring(0, 200), 'error');
          },
          complete: function () {
            btn.prop('disabled', false).text('Create User');
          }
        });
      });

      // View User - Load Data
      $(document).on('click', '.view-user', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        $.ajax({
          url: 'actions/user_actions.php',
          type: 'POST',
          dataType: 'json',
          data: { action: 'get_user', id: id },
          success: function (response) {
            if (response.success) {
              var user = response.user;
              var fullName = user.first_name + ' ' + (user.middle_name ? user.middle_name + ' ' : '') + user.last_name;

              $('#viewUserFullName').text(fullName);
              $('#viewUserUsername').text('@' + user.username);
              $('#viewUserEmail').text(user.email);
              $('#viewUserPhone').text(user.phone || 'N/A');
              $('#viewUserRoleName').text(user.role_name || 'No Role');
              $('#viewUserDepartmentName').text(user.department_name || 'No Department');
              $('#viewUserType').text(user.user_type ? user.user_type.charAt(0).toUpperCase() + user.user_type.slice(1) : 'Admin');

              // Formatting dates
              $('#viewUserCreated').text(user.created_at || 'Unknown');
              $('#viewUserUpdated').text(user.updated_at || 'Unknown');
              $('#viewUserLastLogin').text(user.last_login_at || 'Never');

              // Status Badge
              var statusClass = 'bg-primary';
              var statusText = (user.status || 'active').charAt(0).toUpperCase() + (user.status || 'active').slice(1);
              if (user.status === 'inactive' || user.status === 'suspended') statusClass = 'bg-danger';
              else if (user.status === 'pending') statusClass = 'bg-warning';
              else if (user.status === 'archived') statusClass = 'bg-secondary';

              $('#viewUserStatus').removeClass().addClass('badge mt-2 ' + statusClass).text(statusText);

              // Avatar
              if (user.avatar_path) {
                $('#viewUserAvatar').attr('src', user.avatar_path);
              } else {
                $('#viewUserAvatar').attr('src', 'assets/images/profile/user-1.jpg');
              }

              $('#viewUserModal').modal('show');
            } else {
              Swal.fire('Error', response.message || 'Unknown error occurred', 'error');
            }
          },
          error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            Swal.fire('Error', 'Failed to load user data.', 'error');
          }
        });
      });

      // Edit User - Load Data
      $(document).on('click', '.edit-user', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        $.ajax({
          url: 'actions/user_actions.php',
          type: 'POST',
          dataType: 'json',
          data: { action: 'get_user', id: id },
          success: function (response) {
            if (response.success) {
              $('#editUserId').val(response.user.id);
              $('#editFirstName').val(response.user.first_name);
              $('#editMiddleName').val(response.user.middle_name);
              $('#editLastName').val(response.user.last_name);
              $('#editUserEmail').val(response.user.email);
              $('#editUserUsername').val(response.user.username);
              $('#editUserStatus').val(response.user.status);
              $('#editUserRole').val(response.user.role_id);
              if (response.user.department_id) {
                $('#editUserDepartment').val(response.user.department_id);
              } else {
                $('#editUserDepartment').val('');
              }

              $('#editUserModal').modal('show');
            } else {
              Swal.fire('Error', response.message || 'Unknown error occurred', 'error');
            }
          },
          error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            console.error("Response:", xhr.responseText);
            Swal.fire('Error', 'Failed to load user data. Error: ' + error + '. Response: ' + xhr.responseText.substring(0, 100), 'error');
          }
        });
      });

      // Update User
      $('#updateUser').on('click', function () {
        var formData = $('#editUserForm').serializeArray();
        formData.push({ name: 'action', value: 'update_user' });

        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');

        $.ajax({
          url: 'actions/user_actions.php',
          type: 'POST',
          data: formData,
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#editUserModal').modal('hide');
              usersTable.ajax.reload();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function () {
            Swal.fire('Error', 'An error occurred', 'error');
          },
          complete: function () {
            btn.prop('disabled', false).text('Update User');
          }
        });
      });

      // Change Password - Show Modal
      $(document).on('click', '.change-password', function (e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#passwordUserId').val(id);
        $('#changePasswordForm')[0].reset();
        $('#changePasswordModal').modal('show');
      });

      // Save New Password
      $('#saveNewPassword').on('click', function () {
        var id = $('#passwordUserId').val();
        var password = $('#newPassword').val();
        var confirm = $('#confirmPassword').val();

        if (!password) {
          Swal.fire('Error', 'Password is required', 'error');
          return;
        }

        if (password !== confirm) {
          Swal.fire('Error', 'Passwords do not match', 'error');
          return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
          url: 'actions/user_actions.php',
          type: 'POST',
          data: {
            action: 'change_password',
            id: id,
            password: password
          },
          success: function (response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#changePasswordModal').modal('hide');
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function () {
            Swal.fire('Error', 'An error occurred', 'error');
          },
          complete: function () {
            btn.prop('disabled', false).text('Save Changes');
          }
        });
      });

      // Delete User
      $(document).on('click', '.delete-user', function (e) {
        e.preventDefault();
        var id = $(this).data('id');

        Swal.fire({
          title: 'Are you sure?',
          text: "This user will be archived!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/user_actions.php',
              type: 'POST',
              data: { action: 'delete_user', id: id },
              success: function (response) {
                if (response.success) {
                  Swal.fire('Deleted!', response.message, 'success');
                  usersTable.ajax.reload();
                } else {
                  Swal.fire('Error', response.message, 'error');
                }
              }
            });
          }
        });
      });

      // Select/Deselect All Permissions (Global)
      $('#selectAllPermissions').click(function () {
        $('#rolePermsAccordion input[type="checkbox"]').prop('checked', true);
      });

      $('#deselectAllPermissions').click(function () {
        $('#rolePermsAccordion input[type="checkbox"]').prop('checked', false);
      });

      // Select/Deselect All Permissions (Per-Group)
      $(document).on('click', '.select-all-group', function(e) {
        e.preventDefault();
        var target = $(this).data('target');
        $(target).find('input[type="checkbox"]').prop('checked', true);
      });

      $(document).on('click', '.deselect-all-group', function(e) {
        e.preventDefault();
        var target = $(this).data('target');
        $(target).find('input[type="checkbox"]').prop('checked', false);
      });

      // Filter functionality (existing placeholders)
      $('#resetFilter').click(function () {
        $('#statusFilter, #roleFilter, #departmentFilter').val('');
      });

      // ─── System Permissions Modal ──────────────────────────────────────

      // Helper: render the permissions list table
      function loadActivePages(selectId, selectedId = null) {
        return $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: { action: 'get_active_pages' },
          dataType: 'json',
          success: function (r) {
            if (r.success) {
              var select = $('#' + selectId);
              select.empty().append('<option value="">Select Page...</option>');
              $.each(r.pages, function (i, p) {
                var selected = (selectedId && p.id == selectedId) ? 'selected' : '';
                select.append('<option value="' + p.id + '" ' + selected + '>' + $('<div/>').text(p.name).html() + '</option>');
              });
            }
          }
        });
      }

      function renderSystemPerms(pages) {
        var accordion = $('#systemPermsAccordion');
        accordion.empty();
        
        if (!pages || pages.length === 0) {
          accordion.append('<div class="text-center text-muted py-5"><i class="ti ti-lock-open d-block fs-7 mb-2"></i>No permissions defined yet.</div>');
          return;
        }

        // Group by page_name
        var groups = {};
        $.each(pages, function (i, p) {
          if (!groups[p.page_name]) groups[p.page_name] = [];
          groups[p.page_name].push(p);
        });

        // Sort page names
        var pageNames = Object.keys(groups).sort();

        $.each(pageNames, function (idx, pageName) {
          var items = groups[pageName];
          var activeCount = 0;
          var inactiveCount = 0;
          $.each(items, function(i, p) {
            if (p.status === 'active') activeCount++;
            else inactiveCount++;
          });

          var safeName = pageName.replace(/[^a-z0-9]/gi, '_').toLowerCase();
          var collapseId = 'collapsePage_' + safeName + '_' + idx;
          
          var accordionItem = $('<div class="accordion-item border-0 mb-3 shadow-sm" style="border-radius: 12px; overflow: hidden;">');
          
          // Header
          var header = $('<h2 class="accordion-header">');
          var button = $('<button class="accordion-button collapsed py-3 px-4 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#' + collapseId + '" style="border-radius: 12px; box-shadow: none;">')
            .append('<div class="d-flex align-items-center w-100">' +
                      '<div class="bg-light-primary text-primary p-2 rounded-circle me-3"><i class="ti ti-layout-sidebar-right fs-5"></i></div>' +
                      '<div>' +
                        '<span class="fw-bold text-dark fs-4">' + pageName + '</span>' +
                        '<div class="d-flex gap-2 mt-1">' +
                          '<span class="badge bg-light-success text-success" style="font-size: 0.65rem; padding: 2px 8px;">' + activeCount + ' Active</span>' +
                          '<span class="badge bg-light-warning text-warning" style="font-size: 0.65rem; padding: 2px 8px;">' + inactiveCount + ' Inactive</span>' +
                        '</div>' +
                      '</div>' +
                      '<div class="ms-auto me-3 text-primary"><i class="ti ti-plus fs-5 accordion-icon"></i></div>' +
                    '</div>');
          
          header.append(button);
          accordionItem.append(header);
          
          // Body
          var collapse = $('<div id="' + collapseId + '" class="accordion-collapse collapse" data-bs-parent="#systemPermsAccordion">');
          var body = $('<div class="accordion-body bg-light-faint p-0">');
          
          var table = $('<table class="table table-hover align-middle mb-0">')
            .append('<thead class="table-light"><tr>' +
                      '<th class="ps-4">Permission</th>' +
                      '<th>Slug</th>' +
                      '<th>Category</th>' +
                      '<th class="text-center">Status</th>' +
                      '<th class="text-center pe-4">Actions</th>' +
                    '</tr></thead>');
          
          var tbody = $('<tbody>');
          $.each(groups[pageName], function (i, p) {
            var statusBadge = p.status === 'active'
              ? '<span class="badge bg-light-success text-success">Active</span>'
              : '<span class="badge bg-light-warning text-warning">Inactive</span>';
            
            var row = $('<tr>')
              .append('<td class="ps-4"><div><span class="fw-semibold">' + p.name + '</span><div class="text-muted small">' + (p.description || '') + '</div></div></td>')
              .append('<td class="text-muted small">' + (p.slug || '—') + '</td>')
              .append('<td><span class="badge bg-light-secondary text-secondary small">' + (p.category || 'General') + '</span></td>')
              .append('<td class="text-center">' + statusBadge + '</td>')
              .append('<td class="text-center pe-4">' +
                        '<div class="dropdown">' +
                          '<button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical"></i></button>' +
                          '<ul class="dropdown-menu dropdown-menu-end">' +
                            '<li><a class="dropdown-item edit-sys-perm" href="javascript:void(0)" data-id="'+p.id+'" data-name="'+p.name+'" data-slug="'+(p.slug || '')+'" data-category="'+(p.category || '')+'" data-pageid="'+p.page_id+'" data-desc="'+(p.description || '')+'" data-status="'+p.status+'"><i class="ti ti-edit me-2"></i>Edit</a></li>' +
                            '<li><a class="dropdown-item delete-sys-perm text-danger" href="javascript:void(0)" data-id="'+p.id+'" data-name="'+p.name+'"><i class="ti ti-trash me-2"></i>Delete</a></li>' +
                          '</ul>' +
                        '</div>' +
                      '</td>');
            tbody.append(row);
          });
          
          table.append(tbody);
          body.append(table);
          collapse.append(body);
          accordionItem.append(collapse);
          accordion.append(accordionItem);
        });

        // Add CSS for icons if not present
        if ($('#accordionIconStyles').length === 0) {
          $('head').append('<style id="accordionIconStyles">' +
            '.accordion-button::after { display: none; }' +
            '.accordion-button:not(.collapsed) .accordion-icon { transform: rotate(45deg); transition: transform 0.2s; }' +
            '.accordion-icon { transition: transform 0.2s; }' +
            '</style>');
        }
      }

      // Load permissions when modal opens
      $('#systemPermissionsModal').on('show.bs.modal', function () {
        $('#searchSystemPerms').val('');
        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: { action: 'get_all_pages' },
          dataType: 'json',
          success: function (r) {
            if (r.success) renderSystemPerms(r.pages);
          }
        });
      });

      // Search functionality for System Permissions
      $(document).on('keyup', '#searchSystemPerms', function() {
        var query = $(this).val().toLowerCase().trim();
        
        if (query === '') {
          $('#systemPermsAccordion .accordion-item').show();
          $('#systemPermsAccordion tbody tr').show();
          $('#systemPermsAccordion .accordion-collapse').collapse('hide');
          return;
        }

        $('#systemPermsAccordion .accordion-item').each(function() {
          var accordionItem = $(this);
          var groupName = accordionItem.find('.accordion-header .fw-bold').text().toLowerCase();
          var hasMatchInRows = false;

          // Check individual rows first
          accordionItem.find('tbody tr').each(function() {
            var row = $(this);
            var text = row.text().toLowerCase();
            if (text.indexOf(query) > -1) {
              row.show();
              hasMatchInRows = true;
            } else {
              row.hide();
            }
          });

          // If group name matches, show all rows and the group
          if (groupName.indexOf(query) > -1) {
            accordionItem.show().find('tbody tr').show();
            var collapseElement = accordionItem.find('.accordion-collapse');
            if (!collapseElement.hasClass('show')) collapseElement.collapse('show');
          } else if (hasMatchInRows) {
            // If only some rows match
            accordionItem.show();
            var collapseElement = accordionItem.find('.accordion-collapse');
            if (!collapseElement.hasClass('show')) collapseElement.collapse('show');
          } else {
            // No match at all
            accordionItem.hide();
          }
        });
      });

      // switching logic for Add Permission modal
      $('#openAddPermModal').on('click', function () {
        $('#systemPermissionsModal').modal('hide');
        setTimeout(function() {
          $('#addPermissionModal').modal('show');
        }, 400); // Wait for first modal to hide
      });

      $('#addPermissionModal').on('hidden.bs.modal', function () {
        // If systemPermissionsModal is not visible, show it
        if (!$('#systemPermissionsModal').hasClass('show')) {
          $('#systemPermissionsModal').modal('show');
        }
      });
      
      $('#addPermissionModal').on('show.bs.modal', function () {
        $('#newPermName, #newPermDesc, #newPermSlug, #newPermCategory').val('');
        loadActivePages('newPermPageId');
      });

      // Add Permission
      $('#addPermissionBtn').on('click', function () {
        var name = $.trim($('#newPermName').val());
        var desc = $.trim($('#newPermDesc').val());
        var slug = $.trim($('#newPermSlug').val());
        var category = $.trim($('#newPermCategory').val());
        var page_id = $('#newPermPageId').val();

        if (!name || !page_id) { Swal.fire('Validation', 'Permission name and page are required.', 'warning'); return; }
        var btn = $(this);
        $('#addPermSpinner').removeClass('d-none');
        btn.prop('disabled', true);
        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: { action: 'create_page', name: name, description: desc, slug: slug, category: category, page_id: page_id },
          dataType: 'json',
          success: function (r) {
            if (r.success) {
              $('#addPermissionModal').modal('hide');
              Swal.fire({ icon: 'success', title: 'Added!', text: r.message, timer: 1500, showConfirmButton: false });
            } else {
              Swal.fire('Error', r.message, 'error');
            }
          },
          error: function () { Swal.fire('Error', 'Request failed', 'error'); },
          complete: function () { $('#addPermSpinner').addClass('d-none'); btn.prop('disabled', false); }
        });
      });

      // Edit Permission — show inline edit card
      $(document).on('click', '.edit-sys-perm', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var slug = $(this).data('slug');
        var category = $(this).data('category');
        var page_id = $(this).data('pageid');
        var desc = $(this).data('desc');
        var status = $(this).data('status');

        $('#editPermId').val(id);
        $('#editPermName').val(name);
        $('#editPermSlug').val(slug);
        $('#editPermCategory').val(category);
        $('#editPermDesc').val(desc);
        $('#editPermStatus').val(status);
        
        loadActivePages('editPermPageId', page_id);
        
        $('#systemPermissionsModal').modal('hide');
        setTimeout(function() {
          $('#editPermissionModal').modal('show');
        }, 400);
      });

      $('#editPermissionModal').on('hidden.bs.modal', function () {
        // If systemPermissionsModal is not visible, show it
        if (!$('#systemPermissionsModal').hasClass('show')) {
          $('#systemPermissionsModal').modal('show');
        }
      });

      // Save edited permission
      $('#saveEditPermBtn').on('click', function () {
        var id = $('#editPermId').val();
        var name = $.trim($('#editPermName').val());
        var slug = $.trim($('#editPermSlug').val());
        var category = $.trim($('#editPermCategory').val());
        var page_id = $('#editPermPageId').val();
        var desc = $.trim($('#editPermDesc').val());
        var status = $('#editPermStatus').val();

        if (!name || !page_id) { Swal.fire('Validation', 'Permission name and page are required.', 'warning'); return; }
        
        var btn = $(this);
        $('#editPermSpinner').removeClass('d-none');
        btn.prop('disabled', true);
        $.ajax({
          url: 'actions/role_actions.php',
          type: 'POST',
          data: { action: 'update_page', id: id, name: name, description: desc, status: status, slug: slug, category: category, page_id: page_id },
          dataType: 'json',
          success: function (r) {
            if (r.success) {
              $('#editPermissionModal').modal('hide');
              Swal.fire({ icon: 'success', title: 'Updated!', text: r.message, timer: 1500, showConfirmButton: false });
              // Refresh the list in the background
              $.ajax({
                url: 'actions/role_actions.php',
                type: 'POST',
                data: { action: 'get_all_pages' },
                dataType: 'json',
                success: function (r2) { if (r2.success) renderSystemPerms(r2.pages); }
              });
            } else {
              Swal.fire('Error', r.message, 'error');
            }
          },
          error: function () { Swal.fire('Error', 'Update failed', 'error'); },
          complete: function () { $('#editPermSpinner').addClass('d-none'); btn.prop('disabled', false); }
        });
      });


      // Delete Permission
      $(document).on('click', '.delete-sys-perm', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        Swal.fire({
          title: 'Delete "' + name + '"?',
          text: 'This will also remove it from all role permission assignments.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then(function (result) {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/role_actions.php',
              type: 'POST',
              data: { action: 'delete_page', id: id },
              dataType: 'json',
              success: function (r) {
                if (r.success) {
                  $.post('actions/role_actions.php', { action: 'get_all_pages' }, function (res) {
                    if (res.success) renderSystemPerms(res.pages);
                  }, 'json');
                  Swal.fire({ icon: 'success', title: 'Deleted!', text: r.message, timer: 1500, showConfirmButton: false });
                } else {
                  Swal.fire('Error', r.message, 'error');
                }
              },
              error: function () { Swal.fire('Error', 'Request failed', 'error'); }
            });
          }
        });
      });

    });
  </script>
</body>

</html>