<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';

// Read backups directory
$backupDir = $_SERVER['DOCUMENT_ROOT'] . '/reyal_solutions/backups/';
$backups = [];
$totalSize = 0;

if (is_dir($backupDir)) {
    $files = scandir($backupDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
            $path = $backupDir . $file;
            $size = filesize($path);
            $totalSize += $size;
            $backups[] = [
                'filename' => $file,
                'size'     => $size,
                'date'     => filemtime($path)
            ];
        }
    }
}

// Sort by date descending
usort($backups, function($a, $b) {
    return $b['date'] <=> $a['date'];
});

$totalBackups = count($backups);
$lastBackupDate = $totalBackups > 0 ? date('M d, Y', $backups[0]['date']) : 'Never';
$totalSizeFormatted = $totalSize > 0 ? round($totalSize / 1024 / 1024, 2) . ' MB' : '0 MB';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Backups</title>
<?php include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    .backup-card {
      transition: all 0.3s ease;
    }
    .backup-card:hover {
      box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
    .backup-status {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      font-size: 0.75rem;
      font-weight: 500;
    }
    .backup-status.completed {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
    }
    .backup-status.processing {
      background-color: rgba(255, 193, 7, 0.1);
      color: #ffc107;
    }
    .backup-status.failed {
      background-color: rgba(220, 53, 69, 0.1);
      color: #dc3545;
    }
    .backup-status.scheduled {
      background-color: rgba(0, 123, 255, 0.1);
      color: #007bff;
    }
    .form-control:focus,
    .form-select:focus {
      border-color: #5d87ff;
      box-shadow: 0 0 0 0.2rem rgba(93, 135, 255, 0.25);
    }
    .form-check-input:checked {
      background-color: #5d87ff;
      border-color: #5d87ff;
    }
    .form-check-input:checked[type=checkbox] {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
    }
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
                    <h3 class="card-title mb-0">Backup Management</h3>
                    <p class="text-muted mb-0">Manage your system backups and restore points</p>
                  </div>
                  <div>
                    <button class="btn btn-primary me-2" id="createBackup">
                      <i class="ti ti-database-export fs-5 me-1"></i> Create Backup
                    </button>
                    <button class="btn btn-outline-danger me-2 shadow-sm" id="deleteSelected" style="display: none;">
                      <i class="ti ti-trash fs-5 me-1"></i> Delete Selected (<span id="selectedCount">0</span>)
                    </button>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#backupSettingsModal">
                      <i class="ti ti-settings fs-5 me-1"></i> Settings
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Backup Summary -->
        <div class="row mt-4">
          <div class="col-md-3">
            <div class="card bg-light-primary border-primary backup-card">
              <div class="card-body text-center">
                <i class="ti ti-database fs-7 text-primary"></i>
                <h6 class="card-title mt-2">Total Backups</h6>
                <p class="card-text display-6 fw-semibold"><?= $totalBackups ?></p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card bg-light-success border-success backup-card">
              <div class="card-body text-center">
                <i class="ti ti-server fs-7 text-success"></i>
                <h6 class="card-title mt-2">Storage Used</h6>
                <p class="card-text display-6 fw-semibold"><?= $totalSizeFormatted ?></p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card bg-light-info border-info backup-card">
              <div class="card-body text-center">
                <i class="ti ti-activity fs-7 text-info"></i>
                <h6 class="card-title mt-2">System Status</h6>
                <p class="card-text display-6 fw-semibold">Online</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card bg-light-warning border-warning backup-card">
              <div class="card-body text-center">
                <i class="ti ti-clock fs-7 text-warning"></i>
                <h6 class="card-title mt-2">Last Backup</h6>
                <p class="card-text fw-semibold fs-5 mt-3"><?= $lastBackupDate ?></p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Backup Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="completed">Completed</option>
                      <option value="processing">Processing</option>
                      <option value="failed">Failed</option>
                      <option value="scheduled">Scheduled</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select class="form-select" id="typeFilter">
                      <option value="">All Types</option>
                      <option value="full">Full Backup</option>
                      <option value="database">Database Only</option>
                      <option value="files">Files Only</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <select class="form-select" id="dateFilter">
                      <option value="">All Time</option>
                      <option value="today">Today</option>
                      <option value="week">This Week</option>
                      <option value="month">This Month</option>
                      <option value="year">This Year</option>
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
        
        <!-- Backups Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="backupsTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAllBackups">
                          </div>
                        </th>
                        <th>Backup Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if(empty($backups)): ?>
                        <tr>
                          <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                              <i class="ti ti-database-x text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                              <h5 class="text-dark fw-semibold">No Backups Found</h5>
                              <p class="text-muted">You haven't generated any database backups yet. Click "Create Backup" to secure your data.</p>
                            </div>
                          </td>
                        </tr>
                      <?php else: ?>
                        <?php foreach($backups as $index => $bkp): ?>
                        <tr>
                          <td>
                            <div class="form-check">
                              <input class="form-check-input row-checkbox" type="checkbox" value="<?= htmlspecialchars($bkp['filename']) ?>">
                            </div>
                          </td>
                          <td>
                            <div>
                              <h6 class="mb-0 fw-semibold"><?= htmlspecialchars($bkp['filename']) ?></h6>
                              <small class="text-muted">Manual full sql dump</small>
                            </div>
                          </td>
                          <td><span class="badge bg-light-primary text-primary fw-semibold border border-primary border-opacity-25 px-3 rounded-pill shadow-sm">Database</span></td>
                          <td><?= round($bkp['size'] / 1024 / 1024, 2) ?> MB</td>
                          <td><span class="badge bg-light-success text-success px-3 rounded-pill shadow-sm"><i class="ti ti-check me-1"></i>Completed</span></td>
                          <td>
                            <div class="d-flex align-items-center small text-muted">
                              <i class="ti ti-calendar me-1 text-primary opacity-75"></i>
                              <?= date('M d, Y H:i:s', $bkp['date']) ?>
                            </div>
                          </td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-action dropdown-toggle shadow-sm" type="button" id="backupActs<?= $index ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-settings fs-5"></i>
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end modern-dropdown shadow-sm" aria-labelledby="backupActs<?= $index ?>">
                                <li><a class="dropdown-item d-flex align-items-center gap-2 download-backup" href="actions/admin_actions.php?action=download_backup&filename=<?= urlencode($bkp['filename']) ?>"><i class="ti ti-download fs-5 text-primary"></i> Download</a></li>
                                <li><a class="dropdown-item d-flex align-items-center gap-2 text-danger delete-backup" href="#" data-filename="<?= htmlspecialchars($bkp['filename']) ?>"><i class="ti ti-trash fs-5"></i> Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Backup Settings Modal -->
      <div class="modal fade" id="backupSettingsModal" tabindex="-1" aria-labelledby="backupSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="backupSettingsModalLabel">Backup Settings</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="backupSchedule" class="form-label">Backup Schedule</label>
                      <select class="form-select" id="backupSchedule">
                        <option value="daily">Daily</option>
                        <option value="weekly" selected>Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="manual">Manual Only</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="backupTime" class="form-label">Backup Time</label>
                      <input type="time" class="form-control" id="backupTime" value="02:00">
                    </div>
                    <div class="mb-3">
                      <label for="backupRetention" class="form-label">Backup Retention (days)</label>
                      <input type="number" class="form-control" id="backupRetention" value="30">
                    </div>
                    <div class="mb-3">
                      <label for="backupLocation" class="form-label">Backup Location</label>
                      <select class="form-select" id="backupLocation">
                        <option value="local">Local Server</option>
                        <option value="ftp">FTP Server</option>
                        <option value="s3">Amazon S3</option>
                        <option value="dropbox">Dropbox</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="enableNotifications" checked>
                      <label class="form-check-label" for="enableNotifications">Send Notifications</label>
                      <div class="form-text">Notify on backup completion or failure</div>
                    </div>
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="compressBackups" checked>
                      <label class="form-check-label" for="compressBackups">Compress Backups</label>
                      <div class="form-text">Reduce backup file size</div>
                    </div>
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="encryptBackups">
                      <label class="form-check-label" for="encryptBackups">Encrypt Backups</label>
                      <div class="form-text">Secure backup files with encryption</div>
                    </div>
                    <div class="mb-3 form-check">
                      <input type="checkbox" class="form-check-input" id="includeMedia">
                      <label class="form-check-label" for="includeMedia">Include Media Files</label>
                      <div class="form-text">Include images, videos, and other media in backups</div>
                    </div>
                    <div class="mb-3">
                      <label for="backupPath" class="form-label">Backup Path</label>
                      <input type="text" class="form-control" id="backupPath" value="/backups">
                      <div class="form-text">Path where backups will be stored</div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Save Settings</button>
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
 <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
 <script>
    $(document).ready(function() {
      // Initialize DataTables
      var table = $('#backupsTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[5, "desc"]],
        "columnDefs": [
          { "orderable": false, "targets": [0, 6] }
        ],
        "language": {
          "search": "Search backups:",
          "lengthMenu": "Show _MENU_ backups per page",
          "info": "Showing _START_ to _END_ of _TOTAL_ backups",
          "infoEmpty": "Showing 0 to 0 of 0 backups",
          "infoFiltered": "(filtered from _MAX_ total backups)",
          "paginate": {
            "first": "First",
            "last": "Last",
            "next": "Next",
            "previous": "Previous"
          }
        }
      });

      // Custom Filtering Logic
      $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
          var statusFilter = $('#statusFilter').val().toLowerCase();
          var typeFilter = $('#typeFilter').val().toLowerCase();
          var dateFilter = $('#dateFilter').val();
          
          var rowStatus = data[4].toLowerCase(); // Status column
          var rowType = data[2].toLowerCase(); // Type column
          var rowDateStr = data[5]; // Date column
          
          if (statusFilter && rowStatus.indexOf(statusFilter) === -1) return false;
          if (typeFilter && rowType.indexOf(typeFilter) === -1) return false;
          
          if (dateFilter) {
              var rowDate = new Date(rowDateStr);
              var now = new Date();
              var diffTime = Math.abs(now - rowDate);
              var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
              
              if (dateFilter === 'today' && diffDays > 1) return false;
              if (dateFilter === 'week' && diffDays > 7) return false;
              if (dateFilter === 'month' && diffDays > 30) return false;
              if (dateFilter === 'year' && diffDays > 365) return false;
          }
          
          return true;
      });

      // Apply Filter
      $('#applyFilter').on('click', function() {
          table.draw();
      });

      // Reset Filter
      $('#resetFilter').on('click', function() {
          $('#statusFilter, #typeFilter, #dateFilter').val('');
          table.draw();
      });

      // Update bulk delete UI state
      function updateBulkDeleteUI() {
          var checkedCount = $('#backupsTable tbody input.row-checkbox:checked').length;
          $('#selectedCount').text(checkedCount);
          if (checkedCount > 0) {
              $('#deleteSelected').fadeIn();
          } else {
              $('#deleteSelected').fadeOut();
          }
      }

      // Select all checkboxes
      $('#selectAllBackups').click(function() {
        var checked = $(this).prop('checked');
        $('#backupsTable tbody input.row-checkbox').prop('checked', checked);
        updateBulkDeleteUI();
      });
      
      // Individual checkbox click
      $(document).on('click', '.row-checkbox', function() {
        if (!$(this).prop('checked')) {
          $('#selectAllBackups').prop('checked', false);
        }
        updateBulkDeleteUI();
      });
      
      // Create backup button
      $('#createBackup').on('click', function() {
        Swal.fire({
            title: 'Create Backup?',
            text: 'This will create a full database dump and may take a few moments depending on your database size.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#5d87ff',
            cancelButtonColor: '#f8f9fa',
            cancelButtonText: '<span class="text-dark">Cancel</span>',
            confirmButtonText: 'Yes, start backup!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Generating Backup',
                    html: 'Please wait while we secure your database...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: 'actions/admin_actions.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { action: 'create_backup_now' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 2000, showConfirmButton: false })
                              .then(() => location.reload());
                        } else {
                            Swal.fire({ icon: 'error', title: 'Backup Failed', text: response.message });
                        }
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Server Error', text: 'Something went wrong during backup generation.' });
                    }
                });
            }
        });
      });
      
      // Delete backup
      $(document).on('click', '.delete-backup', function(e) {
          e.preventDefault();
          const filename = $(this).data('filename');
 
          Swal.fire({
              title: 'Delete Backup?',
              text: `Are you sure you want to permanently delete '${filename}'? This cannot be undone.`,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#f8f9fa',
              cancelButtonText: '<span class="text-dark">Cancel</span>',
              confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
              if (result.isConfirmed) {
                  $.post('actions/admin_actions.php', { action: 'delete_backup', filename: filename }, function(response) {
                      try {
                          const res = typeof response === 'string' ? JSON.parse(response) : response;
                          if (res.success) {
                              Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1500, showConfirmButton: false })
                                .then(() => location.reload());
                          } else {
                              Swal.fire('Error', res.message, 'error');
                          }
                      } catch(err) {
                          Swal.fire('Error', 'Invalid server response.', 'error');
                      }
                  });
              }
          });
      });

      // Bulk Delete Backups
      $('#deleteSelected').on('click', function() {
          var selectedFiles = [];
          $('#backupsTable tbody input.row-checkbox:checked').each(function() {
              selectedFiles.push($(this).val());
          });

          if (selectedFiles.length === 0) return;

          Swal.fire({
              title: 'Delete Selected Backups?',
              text: `Are you sure you want to permanently delete ${selectedFiles.length} selected backups? This action cannot be undone.`,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#f8f9fa',
              cancelButtonText: '<span class="text-dark">Cancel</span>',
              confirmButtonText: 'Yes, delete all!'
          }).then((result) => {
              if (result.isConfirmed) {
                  Swal.fire({
                      title: 'Deleting Backups',
                      html: 'Please wait...',
                      allowOutsideClick: false,
                      didOpen: () => {
                          Swal.showLoading();
                      }
                  });

                  $.ajax({
                      url: 'actions/admin_actions.php',
                      type: 'POST',
                      dataType: 'json',
                      data: { action: 'delete_multiple_backups', filenames: selectedFiles },
                      success: function(response) {
                          if (response.success) {
                              Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message, timer: 1500, showConfirmButton: false })
                                .then(() => location.reload());
                          } else {
                              Swal.fire({ icon: 'error', title: 'Error', text: response.message });
                          }
                      },
                      error: function() {
                          Swal.fire({ icon: 'error', title: 'Server Error', text: 'Failed to process bulk deletion.' });
                      }
                  });
              }
          });
      });
    });
 </script>
</body>

</html>