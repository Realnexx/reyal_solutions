<?php require_once 'components/auth_check.php'; ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Audit Logs</title>
  <?php include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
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
    .log-action-badge {
      font-size: 0.75rem;
      padding: 0.5em 0.75em;
    }
    .log-entity-badge {
      font-size: 0.75rem;
      padding: 0.5em 0.75em;
    }
    .user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
    }
    .action-icon {
      margin-right: 0.5rem;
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
                    <h3 class="card-title mb-0">Audit Logs</h3>
                    <p class="text-muted mb-0">System activity and user actions tracking</p>
                  </div>
                  <div>
                    <button class="btn btn-outline-danger me-2" id="deleteSelectedLogs" style="display: none;">
                      <i class="ti ti-trash me-1"></i> Delete Selected (<span id="selectedCount">0</span>)
                    </button>
                    <button class="btn btn-outline-secondary me-2" id="refreshLogs">
                      <i class="ti ti-refresh me-1"></i> Refresh
                    </button>
                    <button class="btn btn-primary" id="exportLogs">
                      <i class="ti ti-download me-1"></i> Export
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Audit Log Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
<?php
require_once __DIR__ . '/../models/audit_model.php';
$filterOptions = getAuditFilterOptions();
?>
                  <div class="col-md-3">
                    <label class="form-label">Action Type</label>
                    <select class="form-select" id="actionFilter">
                      <option value="">All Actions</option>
                      <?php foreach($filterOptions['actions'] as $actionItem): ?>
                        <option value="<?php echo htmlspecialchars($actionItem); ?>"><?php echo ucfirst(htmlspecialchars($actionItem)); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Entity Type</label>
                    <select class="form-select" id="entityFilter">
                      <option value="">All Entities</option>
                      <?php foreach($filterOptions['entities'] as $entityItem): ?>
                        <option value="<?php echo htmlspecialchars($entityItem); ?>"><?php echo ucfirst(htmlspecialchars($entityItem)); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">User</label>
                    <select class="form-select" id="userFilter">
                      <option value="">All Users</option>
                      <?php foreach($filterOptions['users'] as $userItem): ?>
                        <option value="<?php echo $userItem['id']; ?>"><?php echo htmlspecialchars(trim($userItem['first_name'] . ' ' . $userItem['last_name'])) . ' (' . htmlspecialchars($userItem['username']) . ')'; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <input type="date" class="form-control" id="dateFilter">
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-12 d-flex align-items-end">
                    <button class="btn btn-outline-secondary me-2" id="resetFilter">Reset</button>
                    <button class="btn btn-primary" id="applyFilter">Apply Filters</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Audit Logs Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="auditLogsTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th style="width: 40px;"><div class="form-check"><input class="form-check-input select-all-checkbox" type="checkbox" id="selectAll"></div></th>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Summary</th>
                        <th>IP Address</th>
                        <th>Details</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- View Log Details Modal -->
  <div class="modal fade" id="viewLogModal" tabindex="-1" aria-labelledby="viewLogModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewLogModalLabel">Log Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <h6>Basic Information</h6>
              <table class="table table-sm">
                <tr>
                  <td><strong>Timestamp:</strong></td>
                  <td id="logTimestamp">2025-01-02 10:30:15</td>
                </tr>
                <tr>
                  <td><strong>User:</strong></td>
                  <td id="logUser">Admin User</td>
                </tr>
                <tr>
                  <td><strong>Action:</strong></td>
                  <td id="logAction">Login</td>
                </tr>
                <tr>
                  <td><strong>Entity:</strong></td>
                  <td id="logEntity">System</td>
                </tr>
                <tr>
                  <td><strong>IP Address:</strong></td>
                  <td id="logIP">192.168.1.100</td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <h6>User Agent</h6>
              <p id="logUserAgent" class="text-muted">Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36</p>
              <h6>Summary</h6>
              <p id="logSummary">Successfully logged in to the system</p>
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-12">
              <h6>Additional Details</h6>
              <pre id="logDetails" class="bg-light p-3 rounded"></pre>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable
      var table = $('#auditLogsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "ajax": {
            "url": "actions/audit_datatable.php",
            "type": "POST",
            "data": function(d) {
                d.action_filter = $('#actionFilter').val();
                d.entity_filter = $('#entityFilter').val();
                d.user_filter = $('#userFilter').val();
                d.date_filter = $('#dateFilter').val();
            }
        },
        "order": [[1, "desc"]],
        "columns": [
            { "data": "checkbox" },
            { "data": "timestamp" },
            { "data": "user" },
            { "data": "action" },
            { "data": "entity" },
            { "data": "summary" },
            { "data": "ip_address" },
            { "data": "actions" }
        ],
        "columnDefs": [
          { "orderable": false, "targets": [0, 2, 7] }
        ]
      });

      // Filter functionality
      $('#applyFilter').on('click', function() {
        table.draw();
      });

      $('#resetFilter').on('click', function() {
        $('#actionFilter').val('');
        $('#entityFilter').val('');
        $('#userFilter').val('');
        $('#dateFilter').val('');
        table.draw();
      });

      // Refresh logs
      $('#refreshLogs').on('click', function() {
        table.ajax.reload(null, false);
        updateDeleteButtonState();
      });

      // Export logs
      $('#exportLogs').on('click', function() {
        var action = $('#actionFilter').val();
        var entity = $('#entityFilter').val();
        var user = $('#userFilter').val();
        var date = $('#dateFilter').val();
        
        var exportUrl = 'actions/export_audit_logs.php?' + 
                        'action_filter=' + encodeURIComponent(action) + 
                        '&entity_filter=' + encodeURIComponent(entity) + 
                        '&user_filter=' + encodeURIComponent(user) + 
                        '&date_filter=' + encodeURIComponent(date);
        
        window.location.href = exportUrl;
      });

      // Select All Checkbox
      $('#selectAll').on('change', function() {
        $('.row-checkbox').prop('checked', $(this).prop('checked'));
        updateDeleteButtonState();
      });

      // Individual Checkbox Change
      $('#auditLogsTable tbody').on('change', '.row-checkbox', function() {
        updateDeleteButtonState();
      });

      // Update Delete Button Visibility and Count
      function updateDeleteButtonState() {
        var count = $('.row-checkbox:checked').length;
        $('#selectedCount').text(count);
        if (count > 0) {
            $('#deleteSelectedLogs').show();
        } else {
            $('#deleteSelectedLogs').hide();
            $('#selectAll').prop('checked', false);
        }
      }

      // Delete Selected Action
      $('#deleteSelectedLogs').on('click', function() {
        var selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length === 0) return;

        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to delete " + selectedIds.length + " log(s). This cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete them!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'actions/audit_actions.php',
                    type: 'POST',
                    data: {
                        action: 'delete_selected',
                        ids: selectedIds
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message, 'success');
                            table.ajax.reload(null, false);
                            $('#selectAll').prop('checked', false);
                            updateDeleteButtonState();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Something went wrong during deletion.', 'error');
                    }
                });
            }
        });
      });

      // View log details
      $('#auditLogsTable tbody').on('click', '.view-details', function() {
        var btn = $(this);
        var timestamp = btn.data('timestamp');
        var user = btn.data('user');
        var action = btn.data('action');
        var entity = btn.data('entity');
        var ip = btn.data('ip');
        var agent = btn.data('agent');
        var summary = btn.data('summary');
        
        var metaData = {};
        try {
            var metaString = btn.attr('data-meta');
            metaData = JSON.parse(metaString || '{}');
        } catch (e) {
            console.error("Error parsing meta json:", e);
        }

        $('#logTimestamp').text(timestamp || 'N/A');
        $('#logUser').text(user || 'N/A');
        $('#logAction').text(action || 'N/A');
        $('#logEntity').text(entity || 'N/A');
        $('#logIP').text(ip || 'N/A');
        $('#logUserAgent').text(agent || 'Unknown');
        $('#logSummary').text(summary || '');
        
        $('#logDetails').text(JSON.stringify(metaData, null, 2));

        $('#viewLogModal').modal('show');
      });
    });
  </script>
</body>

</html>