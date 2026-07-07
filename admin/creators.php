<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Creators</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';
require_once '../models/creator_model.php';


// Check if user is logged in
requireLogin();

$creators = getAllCreators();
$platforms = getAllPlatformsForCreator();
?>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    .status-badge {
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
    
    /* Fix dropdown z-index issue */
    .dropdown-menu {
      z-index: 99999 !important;
    }
    /* Ensure card body doesn't clip dropdowns */
    .card-body {
      overflow: visible;
    }
    /* Ensure table container doesn't block dropdowns */
    .dataTables_wrapper {
      overflow: visible;
      z-index: 1;
    }
    /* Ensure table responsive container doesn't block dropdowns */
    .table-responsive {
      overflow: visible;
    }
    
    /* Make table responsive on small screens */
    @media (max-width: 768px) {
      #creatorsTable {
        font-size: 0.85em;
      }
      #creatorsTable th,
      #creatorsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      
      /* Stack table on small screens */
      #creatorsTable,
      #creatorsTable thead,
      #creatorsTable tbody,
      #creatorsTable th,
      #creatorsTable td,
      #creatorsTable tr {
        display: block;
      }
      
      /* Hide table headers (but not display: none;, for accessibility) */
      #creatorsTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }
      
      #creatorsTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }
      
      #creatorsTable tr:last-child {
        margin-bottom: 0;
      }
      
      #creatorsTable td {
        /* Behave like a "row" */
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }
      
      #creatorsTable td:last-child {
        border-bottom: none;
      }
      
      #creatorsTable td:before {
        /* Now like a table header */
        position: absolute;
        /* Top/left values mimic padding */
        left: 12px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        content: attr(data-label);
        font-weight: bold;
        color: #666;
      }
      
      /* Special handling for actions column */
      #creatorsTable td:nth-child(6) {
        padding-left: 12px !important;
      }
      
      #creatorsTable td:nth-child(6):before {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      #creatorsTable {
        font-size: 0.75em;
      }
      #creatorsTable th,
      #creatorsTable td {
        padding: 0.25rem;
      }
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
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                  <div>
                    <h3 class="card-title mb-0">👥 Creators</h3>
                    <p class="text-muted mb-0">Manage creators and accounts</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <a href="deleted_creators.php" class="btn btn-warning">
                      <i class="ti ti-trash me-1"></i> Deleted Creators
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCreatorModal">
                      <i class="ti ti-plus me-1"></i> Add Creator
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Creators Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="creatorsTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>Creator Name</th>
                          <th>Username</th>
                          <th>Platform</th>
                          <th>Assigned Links</th>
                          <th>Total Earnings</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <!-- Data will be loaded via AJAX -->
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
  </div>

  <!-- Creator Modals -->
  <div class="modal fade" id="addCreatorModal" tabindex="-1" aria-labelledby="addCreatorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCreatorModalLabel">Add New Creator</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addCreatorForm">
            <div class="mb-3">
              <label for="creatorName" class="form-label">Creator Name</label>
              <input type="text" class="form-control" id="creatorName" required>
            </div>
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" required>
            </div>
            <div class="mb-3">
              <label for="platform" class="form-label">Platform</label>
              <select class="form-select" id="platform" required>
                <option value="">Select Platform</option>
              <?php foreach($platforms as $platform): ?>
                <option value="<?php echo $platform['id']; ?>"><?php echo htmlspecialchars($platform['name']); ?></option>
              <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label for="payoutShare" class="form-label">Payout Share (%)</label>
              <input type="number" class="form-control" id="payoutShare" min="0" max="100" required>
            </div>
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" required>
                <option value="active">Active</option>
                <option value="paused">Paused</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveCreator">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Creator Modal -->
  <div class="modal fade" id="viewCreatorModal" tabindex="-1" aria-labelledby="viewCreatorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white" id="viewCreatorModalLabel">
            <i class="ti ti-user me-2"></i>Creator Details
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="d-flex align-items-center mb-4">
                <div class="flex-shrink-0 me-3">
                  <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="ti ti-user text-primary fs-2"></i>
                  </div>
                </div>
                <div class="flex-grow-1">
                  <h4 class="mb-1" id="viewCreatorName">-</h4>
                  <div class="d-flex align-items-center">
                    <span class="badge bg-light-success text-success fs-6 me-2" id="viewStatus">-</span>
                    <span class="text-muted" id="viewUsername">-</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-brand-twitter me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Platform</h6>
                  </div>
                  <p class="mb-0" id="viewPlatform">-</p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-link me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Assigned Links</h6>
                  </div>
                  <p class="mb-0" id="viewAssignedLinks">-</p>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-currency-dollar me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Total Earnings</h6>
                  </div>
                  <p class="mb-0" id="viewTotalEarnings">-</p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-percentage me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Payout Share</h6>
                  </div>
                  <p class="mb-0" id="viewPayoutShare">-</p>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-chart-bar me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Performance</h6>
                  </div>
                  <p class="mb-0" id="viewPerformance">-</p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-calendar me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Created Date</h6>
                  </div>
                  <p class="mb-0" id="viewCreatedDate">-</p>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti ti-refresh me-2 text-primary"></i>
                    <h6 class="card-title mb-0">Updated Date</h6>
                  </div>
                  <p class="mb-0" id="viewUpdatedDate">-</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Creator Modal -->
  <div class="modal fade" id="editCreatorModal" tabindex="-1" aria-labelledby="editCreatorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white" id="editCreatorModalLabel">
            <i class="ti ti-user-edit me-2"></i>Edit Creator
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editCreatorForm">
            <input type="hidden" id="editCreatorId">
            <div class="mb-3">
              <label for="editCreatorName" class="form-label">Creator Name</label>
              <input type="text" class="form-control" id="editCreatorName" required>
            </div>
            <div class="mb-3">
              <label for="editUsername" class="form-label">Username</label>
              <input type="text" class="form-control" id="editUsername" required>
            </div>
            <div class="mb-3">
              <label for="editPlatform" class="form-label">Platform</label>
              <select class="form-select" id="editPlatform" required>
                <option value="">Select Platform</option>
              <?php foreach($platforms as $platform): ?>
                <option value="<?php echo $platform['id']; ?>"><?php echo htmlspecialchars($platform['name']); ?></option>
              <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label for="editPayoutShare" class="form-label">Payout Share (%)</label>
              <input type="number" class="form-control" id="editPayoutShare" min="0" max="100" required>
            </div>
            <div class="mb-3">
              <label for="editStatus" class="form-label">Status</label>
              <select class="form-select" id="editStatus" required>
                <option value="active">Active</option>
                <option value="paused">Paused</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="updateCreator">Update</button>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable with server-side processing
      var table = $('#creatorsTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/creators_datatable.php",
          "type": "POST"
        },
        "columns": [
          { "data": 0, "render": function(data, type, row) { return type === 'display' ? $('<textarea />').html(data).text() : data; } }, // Creator Name
          { "data": 1, "render": function(data, type, row) { return type === 'display' ? $('<textarea />').html(data).text() : data; } }, // Username
          { "data": 2 }, // Platform
          { "data": 3 }, // Assigned Links
          { "data": 4 }, // Total Earnings
          { "data": 5, "orderable": false } // Actions
        ],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]],
        "createdRow": function(row, data, dataIndex) {
          // Add data-label attributes for responsive design
          $(row).find('td').each(function(index) {
            let header = $('#creatorsTable thead th').eq(index).text();
            $(this).attr('data-label', header);
          });
        }
      });

      // Add creator button
      $('#saveCreator').on('click', function() {
        // Get form data
        var creatorName = $('#creatorName').val();
        var username = $('#username').val();
        var platform = $('#platform').val();
        var payoutShare = $('#payoutShare').val();
        var status = $('#status').val();
        
        // Form validation
        if (!creatorName || !username || !platform || !payoutShare) {
          Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please fill in all required fields'
          });
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        // Send AJAX request to save creator
        $.ajax({
          url: 'actions/creators_actions.php',
          type: 'POST',
          data: {
            action: 'create_creator',
            name: creatorName,
            username: username,
            platform: platform,
            payout_share: payoutShare,
            status: status
          },
          success: function(response) {
            console.log('Create creator response:', response); // Debug logging
            if (response.success) {
              // Show success message
              Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.message || 'Creator added successfully!',
                showConfirmButton: false,
                timer: 1500
              });
              
              // Reset form and close modal
              $('#addCreatorForm')[0].reset();
              $('#addCreatorModal').modal('hide');
              
              // Reload DataTable to show new data
              table.ajax.reload(null, false);
            } else {
              // Show error message
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to add creator'
              });
            }
            
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
          },
          error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('XHR object:', xhr);
            console.log('Status:', status);
            console.log('Response text:', xhr.responseText);
            
            // Show error message
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Failed to add creator: ' + (xhr.responseJSON?.message || 'Unknown error') + ' - Check console for details'
            });
            
            // Re-enable button
            saveBtn.html(originalText).prop('disabled', false);
          }
        });
      });

      // Edit creator
      $(document).on('click', '.edit-creator', function(e) {
        e.preventDefault();
        var creatorId = $(this).data('id');
        
        // Show loading state
        $('#editCreatorName').val('Loading...');
        $('#editUsername').val('');
        $('#editPlatform').val('');
        $('#editPayoutShare').val('');
        $('#editStatus').val('');
        
        // Fetch creator details from server
        $.ajax({
          url: 'actions/creators_actions.php',
          type: 'POST',
          data: {
            action: 'get_creator',
            id: creatorId
          },
          success: function(response) {
            console.log('Edit creator get response:', response); // Debug logging
            if (response.success && response.creator) {
              var creator = response.creator;
              
              // Populate form with creator data
              $('#editCreatorId').val(creator.id);
              $('#editCreatorName').val(creator.name);
              $('#editUsername').val(creator.username);
              $('#editPlatform').val(creator.platform_id); // Use platform_id to match dropdown value
              $('#editPayoutShare').val(creator.payout_share);
              $('#editStatus').val(creator.status);
              
              // Show edit modal
              $('#editCreatorModal').modal('show');
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to load creator details'
              });
            }
          },
          error: function(xhr, status, error) {
            console.error('Edit creator AJAX Error:', error);
            console.log('XHR object:', xhr);
            console.log('Status:', status);
            console.log('Response text:', xhr.responseText);
            
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Failed to load creator details: ' + (xhr.responseJSON?.message || 'Unknown error') + ' - Check console for details'
            });
          }
        });
      });

      // Save edited creator
      $('#updateCreator').on('click', function() {
        // Get form data
        var creatorId = $('#editCreatorId').val();
        var creatorName = $('#editCreatorName').val();
        var username = $('#editUsername').val();
        var platform = $('#editPlatform').val();
        var payoutShare = $('#editPayoutShare').val();
        var status = $('#editStatus').val();
        
        // Form validation
        if (!creatorName || !username || !platform || !payoutShare) {
          Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please fill in all required fields'
          });
          return;
        }
        
        // Disable button and show loading state
        var updateBtn = $(this);
        var originalText = updateBtn.html();
        updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Updating...').prop('disabled', true);
        
        // Send AJAX request to update creator
        $.ajax({
          url: 'actions/creators_actions.php',
          type: 'POST',
          data: {
            action: 'update_creator',
            id: creatorId,
            name: creatorName,
            username: username,
            platform: platform,
            payout_share: payoutShare,
            status: status
          },
          success: function(response) {
            console.log('Update creator response:', response); // Debug logging
            if (response.success) {
              // Show success message
              Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.message || 'Creator updated successfully!',
                showConfirmButton: false,
                timer: 1500
              });
              
              // Close modal
              $('#editCreatorModal').modal('hide');
              
              // Reload DataTable to show updated data
              table.ajax.reload(null, false);
            } else {
              // Show error message
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to update creator'
              });
            }
            
            // Re-enable button
            updateBtn.html(originalText).prop('disabled', false);
          },
          error: function(xhr, status, error) {
            console.error('Update AJAX Error:', error);
            console.log('XHR object:', xhr);
            console.log('Status:', status);
            console.log('Response text:', xhr.responseText);
            
            // Show error message
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Failed to update creator: ' + (xhr.responseJSON?.message || 'Unknown error') + ' - Check console for details'
            });
            
            // Re-enable button
            updateBtn.html(originalText).prop('disabled', false);
          }
        });
      });

      // Delete creator
      $(document).on('click', '.delete-creator', function(e) {
        e.preventDefault();
        var creatorId = $(this).data('id');
        var creatorName = $(this).closest('tr').find('td:first').text();
        
        // Confirm deletion
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // Send AJAX request to delete creator
            $.ajax({
              url: 'actions/creators_actions.php',
              type: 'POST',
              data: {
                action: 'delete_creator',
                id: creatorId
              },
              success: function(response) {
                console.log('Delete creator response:', response); // Debug logging
                if (response.success) {
                  // Show success message
                  Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: response.message || 'Creator has been deleted.',
                    showConfirmButton: false,
                    timer: 1500
                  });
                  
                  // Reload DataTable to reflect changes
                  table.ajax.reload(null, false);
                } else {
                  // Show error message
                  Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message || 'Failed to delete creator'
                  });
                }
              },
              error: function(xhr, status, error) {
                console.error('Delete AJAX Error:', error);
                console.log('XHR object:', xhr);
                console.log('Status:', status);
                console.log('Response text:', xhr.responseText);
                
                // Show error message
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: 'Failed to delete creator: ' + (xhr.responseJSON?.message || 'Unknown error') + ' - Check console for details'
                });
              }
            });
          }
        });
      });

      // View creator
      $(document).on('click', '.view-creator', function(e) {
        e.preventDefault();
        var creatorId = $(this).data('id');
        
        // Show loading state
        $('#viewCreatorName').html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...');
        $('#viewUsername').text('');
        $('#viewPlatform').html('');
        $('#viewAssignedLinks').text('');
        $('#viewTotalEarnings').text('');
        $('#viewPayoutShare').text('');
        $('#viewPerformance').html('');
        $('#viewStatus').html('');
        $('#viewCreatedDate').text('');
        $('#viewUpdatedDate').text('');
        
        $('#viewCreatorModal').modal('show');
        
        // Fetch creator details from server
        $.ajax({
          url: 'actions/creators_actions.php',
          type: 'POST',
          data: {
            action: 'get_creator',
            id: creatorId
          },
          success: function(response) {
            console.log('Get creator response:', response); // Debug logging
            try {
              // jQuery automatically parses JSON if Content-Type is application/json, so response is already an object
              var result = response;
              if (result.success && result.creator) {
                var creator = result.creator;
                
                $('#viewCreatorName').text(creator.name || '-');
                $('#viewUsername').text(creator.username || '-');
                
                // Format platform badge
                var platform = creator.platform || 'N/A';
                var platformClass = platform.toLowerCase() === 'shopee' ? 'bg-primary' : 'bg-warning text-dark';
                var platformBadge = '<span class="badge ' + platformClass + '">' + (platform.charAt(0).toUpperCase() + platform.slice(1)) + '</span>';
                $('#viewPlatform').html(platformBadge);
                
                $('#viewAssignedLinks').text(creator.assigned_links || 0);
                $('#viewTotalEarnings').text('$' + parseFloat(creator.total_earnings || 0).toFixed(2));
                $('#viewPayoutShare').text((creator.payout_share || 0) + '%');
                
                // Format status badge
                var status = creator.status || 'active';
                var statusClass = status === 'active' ? 'bg-light-success text-success' : 'bg-light-warning text-warning';
                var statusBadge = '<span class="badge ' + statusClass + '">' + (status.charAt(0).toUpperCase() + status.slice(1)) + '</span>';
                $('#viewStatus').html(statusBadge);
                
                // Format performance based on earnings
                var totalEarnings = parseFloat(creator.total_earnings || 0);
                var performance = 'Low';
                var performanceClass = 'text-danger';
                if (totalEarnings > 1000) {
                  performance = 'High';
                  performanceClass = 'text-success';
                } else if (totalEarnings > 500) {
                  performance = 'Good';
                  performanceClass = 'text-info';
                } else if (totalEarnings > 100) {
                  performance = 'Average';
                  performanceClass = 'text-warning';
                }
                
                $('#viewPerformance').html('<span class="' + performanceClass + '">' + performance + '</span>');
                
                $('#viewCreatedDate').text(creator.created_at ? new Date(creator.created_at).toLocaleDateString() : 'N/A');
                $('#viewUpdatedDate').text(creator.updated_at ? new Date(creator.updated_at).toLocaleDateString() : 'N/A');
              } else {
                $('#viewCreatorName').text('Error loading creator');
                console.error('Error:', result.message || 'Unknown error');
              }
            } catch (e) {
              console.error('Error parsing response:', e);
              console.log('Raw response:', response);
              $('#viewCreatorName').text('Error loading creator');
            }
          },
          error: function(xhr, status, error) {
            console.error('Get creator AJAX Error:', error);
            console.log('XHR object:', xhr);
            console.log('Status:', status);
            console.log('Response text:', xhr.responseText);
            $('#viewCreatorName').text('Error loading creator: Check console for details');
          }
        });
      });
    });
  </script>
</body>

</html>