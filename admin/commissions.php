<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Commissions</title>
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
      #commissionsTable {
        font-size: 0.85em;
      }
      #commissionsTable th,
      #commissionsTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
    }
    
    @media (max-width: 576px) {
      #commissionsTable {
        font-size: 0.75em;
      }
      #commissionsTable th,
      #commissionsTable td {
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
                    <h3 class="card-title mb-0">💰 Commissions</h3>
                    <p class="text-muted mb-0">Detailed commission records</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCommissionModal">
                      <i class="ti ti-plus me-1"></i> Add Record
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Commissions Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="commissionsTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>Order ID</th>
                          <th>Platform</th>
                          <th>Product</th>
                          <th>Commission Amount</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>ORD-2026-001</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>Wireless Bluetooth Earbuds</td>
                          <td>$1.75</td>
                          <td><span class="badge bg-success">Paid</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="commissionActions1" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="commissionActions1">
                                <li><a class="dropdown-item view-commission" href="#" data-id="1" data-bs-toggle="modal" data-bs-target="#viewCommissionModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-commission" href="#" data-id="1"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-commission" href="#" data-id="1"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>ORD-2026-002</td>
                          <td><span class="badge bg-warning text-dark">TikTok</span></td>
                          <td>Smart Home Security Camera</td>
                          <td>$3.60</td>
                          <td><span class="badge bg-warning">Pending</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="commissionActions2" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="commissionActions2">
                                <li><a class="dropdown-item view-commission" href="#" data-id="2" data-bs-toggle="modal" data-bs-target="#viewCommissionModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-commission" href="#" data-id="2"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-commission" href="#" data-id="2"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>ORD-2026-003</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>Organic Green Tea</td>
                          <td>$0.75</td>
                          <td><span class="badge bg-success">Paid</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="commissionActions3" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="commissionActions3">
                                <li><a class="dropdown-item view-commission" href="#" data-id="3" data-bs-toggle="modal" data-bs-target="#viewCommissionModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-commission" href="#" data-id="3"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-commission" href="#" data-id="3"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>ORD-2026-004</td>
                          <td><span class="badge bg-warning text-dark">TikTok</span></td>
                          <td>Professional Coffee Maker</td>
                          <td>$6.75</td>
                          <td><span class="badge bg-info">Approved</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="commissionActions4" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="commissionActions4">
                                <li><a class="dropdown-item view-commission" href="#" data-id="4" data-bs-toggle="modal" data-bs-target="#viewCommissionModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-commission" href="#" data-id="4"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-commission" href="#" data-id="4"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>ORD-2026-005</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>Wireless Bluetooth Earbuds</td>
                          <td>$1.75</td>
                          <td><span class="badge bg-danger">Cancelled</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="commissionActions5" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="commissionActions5">
                                <li><a class="dropdown-item view-commission" href="#" data-id="5" data-bs-toggle="modal" data-bs-target="#viewCommissionModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-commission" href="#" data-id="5"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-commission" href="#" data-id="5"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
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

  <!-- Commission Modals -->
  <div class="modal fade" id="addCommissionModal" tabindex="-1" aria-labelledby="addCommissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCommissionModalLabel">Add New Commission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addCommissionForm">
            <div class="mb-3">
              <label for="orderId" class="form-label">Order ID</label>
              <input type="text" class="form-control" id="orderId" required>
            </div>
            <div class="mb-3">
              <label for="platform" class="form-label">Platform</label>
              <select class="form-select" id="platform" required>
                <option value="">Select Platform</option>
                <option value="shopee">Shopee</option>
                <option value="tiktok">TikTok</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="product" class="form-label">Product</label>
              <input type="text" class="form-control" id="product" required>
            </div>
            <div class="mb-3">
              <label for="saleAmount" class="form-label">Sale Amount</label>
              <input type="number" class="form-control" id="saleAmount" step="0.01" required>
            </div>
            <div class="mb-3">
              <label for="commissionAmount" class="form-label">Commission Amount</label>
              <input type="number" class="form-control" id="commissionAmount" step="0.01" required>
            </div>
            <div class="mb-3">
              <label for="commissionRate" class="form-label">Commission Rate (%)</label>
              <input type="number" class="form-control" id="commissionRate" step="0.01" required>
            </div>
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" required>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="paid">Paid</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveCommission">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Commission Modal -->
  <div class="modal fade" id="viewCommissionModal" tabindex="-1" aria-labelledby="viewCommissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewCommissionModalLabel">Commission Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Order ID:</strong> <span id="viewOrderId">ORD-2026-001</span></p>
              <p><strong>Platform:</strong> <span id="viewPlatform"><span class="badge bg-primary">Shopee</span></span></p>
              <p><strong>Product:</strong> <span id="viewProduct">Wireless Bluetooth Earbuds</span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Sale Amount:</strong> <span id="viewSaleAmount">$49.99</span></p>
              <p><strong>Commission Amount:</strong> <span id="viewCommissionAmount">$1.75</span></p>
              <p><strong>Commission Rate:</strong> <span id="viewCommissionRate">3.5%</span></p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <p><strong>Status:</strong> <span id="viewStatus"><span class="badge bg-success">Paid</span></span></p>
              <p><strong>Date Earned:</strong> <span id="viewDateEarned">Jan 6, 2026</span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Notes:</strong> <span id="viewNotes">-</span></p>
              <p><strong>Created Date:</strong> <span id="viewCreatedDate">Jan 1, 2026</span></p>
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
      var table = $('#commissionsTable').DataTable({
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]]
      });

      // Add commission button
      $('#saveCommission').on('click', function() {
        console.log('Save commission button clicked');
        
        // Get form data
        var orderId = $('#orderId').val();
        var platform = $('#platform').val();
        var product = $('#product').val();
        var saleAmount = $('#saleAmount').val();
        var commissionAmount = $('#commissionAmount').val();
        var commissionRate = $('#commissionRate').val();
        var status = $('#status').val();
        
        // Form validation
        if (!orderId || !platform || !product || !saleAmount || !commissionAmount || !commissionRate || !status) {
          alert('Please fill in all required fields');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        // In a real application, you would make an AJAX call to save the commission
        setTimeout(function() {
          // Show success message
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Commission added successfully!',
            showConfirmButton: false,
            timer: 1500
          });
          
          // Reset form and close modal
          $('#addCommissionForm')[0].reset();
          $('#addCommissionModal').modal('hide');
          
          // Re-enable button
          saveBtn.html(originalText).prop('disabled', false);
        }, 1000);
      });

      // View commission - populate modal with data
      $(document).on('click', '.view-commission', function(e) {
        e.preventDefault();
        var commissionId = $(this).data('id');
        console.log('View commission:', commissionId);
        
        // In a real application, you would fetch commission details from the server
        // For now, we'll just show sample data based on the clicked row
        var row = $(this).closest('tr');
        var orderId = row.find('td:eq(0)').text();
        var platform = row.find('td:eq(1)').html();
        var product = row.find('td:eq(2)').text();
        var commissionAmount = row.find('td:eq(3)').text();
        var status = row.find('td:eq(4)').html();
        
        // Update modal with the data
        $('#viewOrderId').text(orderId);
        $('#viewPlatform').html(platform);
        $('#viewProduct').text(product);
        $('#viewCommissionAmount').text(commissionAmount);
        $('#viewStatus').html(status);
        
        // Set other sample data based on the ID
        switch(commissionId) {
          case '1':
            $('#viewSaleAmount').text('$49.99');
            $('#viewCommissionRate').text('3.5%');
            $('#viewDateEarned').text('Jan 6, 2026');
            $('#viewNotes').text('-');
            break;
          case '2':
            $('#viewSaleAmount').text('$89.99');
            $('#viewCommissionRate').text('4.0%');
            $('#viewDateEarned').text('Jan 5, 2026');
            $('#viewNotes').text('Waiting for confirmation');
            break;
          case '3':
            $('#viewSaleAmount').text('$24.99');
            $('#viewCommissionRate').text('3.0%');
            $('#viewDateEarned').text('Jan 5, 2026');
            $('#viewNotes').text('-');
            break;
          case '4':
            $('#viewSaleAmount').text('$149.99');
            $('#viewCommissionRate').text('4.5%');
            $('#viewDateEarned').text('Jan 4, 2026');
            $('#viewNotes').text('-');
            break;
          case '5':
            $('#viewSaleAmount').text('$49.99');
            $('#viewCommissionRate').text('3.5%');
            $('#viewDateEarned').text('Jan 3, 2026');
            $('#viewNotes').text('Refunded by customer');
            break;
        }
      });

      // Edit commission
      $(document).on('click', '.edit-commission', function(e) {
        e.preventDefault();
        var commissionId = $(this).data('id');
        console.log('Edit commission:', commissionId);
        
        // In a real application, you would fetch commission details and populate the edit form
        alert('Edit functionality would be implemented here for commission ID: ' + commissionId);
      });

      // Delete commission
      $(document).on('click', '.delete-commission', function(e) {
        e.preventDefault();
        var commissionId = $(this).data('id');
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
            // In a real application, you would make an AJAX call to delete the commission
            setTimeout(function() {
              // Remove the row from the table
              row.remove();
              
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Commission has been deleted.',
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