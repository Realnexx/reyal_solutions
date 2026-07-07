<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Payouts</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';

// Check if user is logged in
requireLogin();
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
      #payoutsTable {
        font-size: 0.85em;
      }
      #payoutsTable th,
      #payoutsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
    }
    
    @media (max-width: 576px) {
      #payoutsTable {
        font-size: 0.75em;
      }
      #payoutsTable th,
      #payoutsTable td {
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
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h3 class="card-title mb-0">🧾 Payouts</h3>
                    <p class="text-muted mb-0">Track money received</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPayoutModal">
                      <i class="ti ti-plus me-1"></i> Initiate Payout
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Payouts Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="payoutsTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>Payout Batch ID</th>
                          <th>Platform</th>
                          <th>Period Covered</th>
                          <th>Total Amount</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>PT-2026-001</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>Dec 1 - Dec 31, 2025</td>
                          <td>$1,245.67</td>
                          <td><span class="badge bg-success">Paid</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="payoutActions1" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="payoutActions1">
                                <li><a class="dropdown-item view-payout" href="#" data-id="1" data-bs-toggle="modal" data-bs-target="#viewPayoutModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-payout" href="#" data-id="1"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-payout" href="#" data-id="1"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>PT-2026-002</td>
                          <td><span class="badge bg-warning text-dark">TikTok</span></td>
                          <td>Dec 1 - Dec 31, 2025</td>
                          <td>$876.23</td>
                          <td><span class="badge bg-success">Paid</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="payoutActions2" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="payoutActions2">
                                <li><a class="dropdown-item view-payout" href="#" data-id="2" data-bs-toggle="modal" data-bs-target="#viewPayoutModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-payout" href="#" data-id="2"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-payout" href="#" data-id="2"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>PT-2026-003</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>Nov 1 - Nov 30, 2025</td>
                          <td>$987.45</td>
                          <td><span class="badge bg-warning">Pending</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="payoutActions3" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="payoutActions3">
                                <li><a class="dropdown-item view-payout" href="#" data-id="3" data-bs-toggle="modal" data-bs-target="#viewPayoutModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-payout" href="#" data-id="3"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-payout" href="#" data-id="3"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>PT-2026-004</td>
                          <td><span class="badge bg-warning text-dark">TikTok</span></td>
                          <td>Oct 1 - Oct 31, 2025</td>
                          <td>$756.89</td>
                          <td><span class="badge bg-success">Paid</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="payoutActions4" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="payoutActions4">
                                <li><a class="dropdown-item view-payout" href="#" data-id="4" data-bs-toggle="modal" data-bs-target="#viewPayoutModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-payout" href="#" data-id="4"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-payout" href="#" data-id="4"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Footer -->
      <?php include 'components/footer.php'; ?>
    </div>
  </div>

  <!-- Payout Modals -->
  <div class="modal fade" id="addPayoutModal" tabindex="-1" aria-labelledby="addPayoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addPayoutModalLabel">Initiate New Payout</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addPayoutForm">
            <div class="mb-3">
              <label for="payoutBatchId" class="form-label">Payout Batch ID</label>
              <input type="text" class="form-control" id="payoutBatchId" required>
            </div>
            <div class="mb-3">
              <label for="payoutPlatform" class="form-label">Platform</label>
              <select class="form-select" id="payoutPlatform" required>
                <option value="">Select Platform</option>
                <option value="shopee">Shopee</option>
                <option value="tiktok">TikTok</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="periodCovered" class="form-label">Period Covered</label>
              <input type="text" class="form-control" id="periodCovered" placeholder="e.g., Jan 1 - Jan 31, 2026" required>
            </div>
            <div class="mb-3">
              <label for="totalAmount" class="form-label">Total Amount</label>
              <input type="number" class="form-control" id="totalAmount" step="0.01" required>
            </div>
            <div class="mb-3">
              <label for="paymentMethod" class="form-label">Payment Method</label>
              <select class="form-select" id="paymentMethod" required>
                <option value="">Select Payment Method</option>
                <option value="bank">Bank Transfer</option>
                <option value="paypal">PayPal</option>
                <option value="check">Check</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="payoutStatus" class="form-label">Status</label>
              <select class="form-select" id="payoutStatus" required>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="savePayout">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Payout Modal -->
  <div class="modal fade" id="viewPayoutModal" tabindex="-1" aria-labelledby="viewPayoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewPayoutModalLabel">Payout Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Payout Batch ID:</strong> <span id="viewPayoutBatchId">PT-2026-001</span></p>
              <p><strong>Platform:</strong> <span id="viewPayoutPlatform"><span class="badge bg-primary">Shopee</span></span></p>
              <p><strong>Period Covered:</strong> <span id="viewPeriodCovered">Dec 1 - Dec 31, 2025</span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Total Amount:</strong> <span id="viewTotalAmount">$1,245.67</span></p>
              <p><strong>Payment Method:</strong> <span id="viewPaymentMethod">Bank Transfer</span></p>
              <p><strong>Status:</strong> <span id="viewStatus"><span class="badge bg-success">Paid</span></span></p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <p><strong>Payout Date:</strong> <span id="viewPayoutDate">Jan 5, 2026</span></p>
              <p><strong>Created Date:</strong> <span id="viewCreatedDate">Dec 30, 2025</span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Updated Date:</strong> <span id="viewUpdatedDate">Jan 5, 2026</span></p>
              <p><strong>Notes:</strong> <span id="viewNotes">-</span></p>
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
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      // Initialize DataTable
      var table = $('#payoutsTable').DataTable({
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]]
      });

      // Add payout button
      $('#savePayout').on('click', function() {
        console.log('Save payout button clicked');
        
        // Get form data
        var payoutBatchId = $('#payoutBatchId').val();
        var payoutPlatform = $('#payoutPlatform').val();
        var periodCovered = $('#periodCovered').val();
        var totalAmount = $('#totalAmount').val();
        var paymentMethod = $('#paymentMethod').val();
        var payoutStatus = $('#payoutStatus').val();
        
        // Form validation
        if (!payoutBatchId || !payoutPlatform || !periodCovered || !totalAmount || !paymentMethod || !payoutStatus) {
          alert('Please fill in all required fields');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        // In a real application, you would make an AJAX call to save the payout
        setTimeout(function() {
          // Show success message
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Payout initiated successfully!',
            showConfirmButton: false,
            timer: 1500
          });
          
          // Reset form and close modal
          $('#addPayoutForm')[0].reset();
          $('#addPayoutModal').modal('hide');
          
          // Re-enable button
          saveBtn.html(originalText).prop('disabled', false);
        }, 1000);
      });

      // View payout - populate modal with data
      $(document).on('click', '.view-payout', function(e) {
        e.preventDefault();
        var payoutId = $(this).data('id');
        console.log('View payout:', payoutId);
        
        // In a real application, you would fetch payout details from the server
        // For now, we'll just show sample data based on the clicked row
        var row = $(this).closest('tr');
        var payoutBatchId = row.find('td:eq(0)').text();
        var payoutPlatform = row.find('td:eq(1)').html();
        var periodCovered = row.find('td:eq(2)').text();
        var totalAmount = row.find('td:eq(3)').text();
        var status = row.find('td:eq(4)').html();
        
        // Update modal with the data
        $('#viewPayoutBatchId').text(payoutBatchId);
        $('#viewPayoutPlatform').html(payoutPlatform);
        $('#viewPeriodCovered').text(periodCovered);
        $('#viewTotalAmount').text(totalAmount);
        $('#viewStatus').html(status);
        
        // Set other sample data based on the ID
        switch(payoutId) {
          case '1':
            $('#viewPaymentMethod').text('Bank Transfer');
            $('#viewPayoutDate').text('Jan 5, 2026');
            $('#viewNotes').text('-');
            break;
          case '2':
            $('#viewPaymentMethod').text('PayPal');
            $('#viewPayoutDate').text('Jan 4, 2026');
            $('#viewNotes').text('-');
            break;
          case '3':
            $('#viewPaymentMethod').text('Bank Transfer');
            $('#viewPayoutDate').text('Dec 28, 2025');
            $('#viewNotes').text('-');
            break;
          case '4':
            $('#viewPaymentMethod').text('Bank Transfer');
            $('#viewPayoutDate').text('Nov 25, 2025');
            $('#viewNotes').text('-');
            break;
        }
      });

      // Edit payout
      $(document).on('click', '.edit-payout', function(e) {
        e.preventDefault();
        var payoutId = $(this).data('id');
        console.log('Edit payout:', payoutId);
        
        // In a real application, you would fetch payout details and populate the edit form
        alert('Edit functionality would be implemented here for payout ID: ' + payoutId);
      });

      // Delete payout
      $(document).on('click', '.delete-payout', function(e) {
        e.preventDefault();
        var payoutId = $(this).data('id');
        var row = $(this).closest('tr');
        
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
            // In a real application, you would make an AJAX call to delete the payout
            setTimeout(function() {
              // Remove the row from the table
              row.remove();
              
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Payout has been deleted.',
                showConfirmButton: false,
                timer: 1500
              });
            }, 500);
          }
        });
      });
    });
  </script>
</body>

</html>