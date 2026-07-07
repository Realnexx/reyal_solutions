<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Affiliate Links</title>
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
      #affiliateLinksTable {
        font-size: 0.85em;
      }
      #affiliateLinksTable th,
      #affiliateLinksTable td {
        padding: 0.5rem 0.25rem;
      }
      /* Allow horizontal scrolling on small devices */
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
    }
    
    @media (max-width: 576px) {
      #affiliateLinksTable {
        font-size: 0.75em;
      }
      #affiliateLinksTable th,
      #affiliateLinksTable td {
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
                    <h3 class="card-title mb-0">🔗 Affiliate Links</h3>
                    <p class="text-muted mb-0">Manage and track affiliate links</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAffiliateLinkModal">
                      <i class="ti ti-plus me-1"></i> Add Link
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Affiliate Links Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <div class="table-responsive-sm">
                    <table id="affiliateLinksTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                        <tr>
                          <th>Product Name</th>
                          <th>Platform</th>
                          <th>Clicks</th>
                          <th>Commission Earned</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>Wireless Bluetooth Earbuds</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>124</td>
                          <td>$45.23</td>
                          <td><span class="badge bg-success">Active</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="affiliateLinkActions1" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="affiliateLinkActions1">
                                <li><a class="dropdown-item view-affiliate-link" href="#" data-id="1" data-bs-toggle="modal" data-bs-target="#viewAffiliateLinkModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-affiliate-link" href="#" data-id="1"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-affiliate-link" href="#" data-id="1"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Smart Home Security Camera</td>
                          <td><span class="badge bg-warning text-dark">TikTok</span></td>
                          <td>89</td>
                          <td>$31.15</td>
                          <td><span class="badge bg-success">Active</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="affiliateLinkActions2" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="affiliateLinkActions2">
                                <li><a class="dropdown-item view-affiliate-link" href="#" data-id="2" data-bs-toggle="modal" data-bs-target="#viewAffiliateLinkModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-affiliate-link" href="#" data-id="2"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-affiliate-link" href="#" data-id="2"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Organic Green Tea</td>
                          <td><span class="badge bg-primary">Shopee</span></td>
                          <td>45</td>
                          <td>$12.75</td>
                          <td><span class="badge bg-warning">Expired</span></td>
                          <td>
                            <div class="dropdown">
                              <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="affiliateLinkActions3" data-bs-toggle="dropdown" aria-expanded="false">
                                Actions
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="affiliateLinkActions3">
                                <li><a class="dropdown-item view-affiliate-link" href="#" data-id="3" data-bs-toggle="modal" data-bs-target="#viewAffiliateLinkModal"><i class="ti ti-eye fs-6 me-2"></i>View</a></li>
                                <li><a class="dropdown-item edit-affiliate-link" href="#" data-id="3"><i class="ti ti-edit fs-6 me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item text-danger delete-affiliate-link" href="#" data-id="3"><i class="ti ti-trash fs-6 me-2"></i>Delete</a></li>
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

  <!-- Affiliate Link Modals -->
  <div class="modal fade" id="addAffiliateLinkModal" tabindex="-1" aria-labelledby="addAffiliateLinkModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addAffiliateLinkModalLabel">Add New Affiliate Link</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addAffiliateLinkForm">
            <div class="mb-3">
              <label for="productName" class="form-label">Product Name</label>
              <input type="text" class="form-control" id="productName" required>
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
              <label for="category" class="form-label">Category</label>
              <input type="text" class="form-control" id="category" required>
            </div>
            <div class="mb-3">
              <label for="affiliateLink" class="form-label">Affiliate Link</label>
              <input type="url" class="form-control" id="affiliateLink" required>
            </div>
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" required>
                <option value="active">Active</option>
                <option value="expired">Expired</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="saveAffiliateLink">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- View Affiliate Link Modal -->
  <div class="modal fade" id="viewAffiliateLinkModal" tabindex="-1" aria-labelledby="viewAffiliateLinkModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewAffiliateLinkModalLabel">Affiliate Link Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Product Name:</strong> <span id="viewProductName">Wireless Bluetooth Earbuds</span></p>
              <p><strong>Platform:</strong> <span id="viewPlatform"><span class="badge bg-primary">Shopee</span></span></p>
              <p><strong>Category:</strong> <span id="viewCategory">Electronics</span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Affiliate Link:</strong> <a href="#" id="viewAffiliateLink" target="_blank">bit.ly/wireless-earbuds</a></p>
              <p><strong>Clicks:</strong> <span id="viewClicks">124</span></p>
              <p><strong>Conversion Rate:</strong> <span id="viewConversionRate">3.2%</span></p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <p><strong>Commission Earned:</strong> <span id="viewCommissionEarned">$45.23</span></p>
              <p><strong>Status:</strong> <span id="viewStatus"><span class="badge bg-success">Active</span></span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Created Date:</strong> <span id="viewCreatedDate">Jan 1, 2026</span></p>
              <p><strong>Updated Date:</strong> <span id="viewUpdatedDate">Jan 6, 2026</span></p>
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
      var table = $('#affiliateLinksTable').DataTable({
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, "asc"]]
      });

      // Add affiliate link button
      $('#saveAffiliateLink').on('click', function() {
        console.log('Save affiliate link button clicked');
        
        // Get form data
        var productName = $('#productName').val();
        var platform = $('#platform').val();
        var category = $('#category').val();
        var affiliateLink = $('#affiliateLink').val();
        var status = $('#status').val();
        
        // Form validation
        if (!productName || !platform || !category || !affiliateLink) {
          alert('Please fill in all required fields');
          return;
        }
        
        // Disable button and show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Saving...').prop('disabled', true);
        
        // In a real application, you would make an AJAX call to save the affiliate link
        setTimeout(function() {
          // Show success message
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Affiliate link added successfully!',
            showConfirmButton: false,
            timer: 1500
          });
          
          // Reset form and close modal
          $('#addAffiliateLinkForm')[0].reset();
          $('#addAffiliateLinkModal').modal('hide');
          
          // Re-enable button
          saveBtn.html(originalText).prop('disabled', false);
        }, 1000);
      });

      // View affiliate link - populate modal with data
      $(document).on('click', '.view-affiliate-link', function(e) {
        e.preventDefault();
        var affiliateLinkId = $(this).data('id');
        console.log('View affiliate link:', affiliateLinkId);
        
        // In a real application, you would fetch affiliate link details from the server
        // For now, we'll just show sample data based on the clicked row
        var row = $(this).closest('tr');
        var productName = row.find('td:eq(0)').text();
        var platform = row.find('td:eq(1)').html();
        var clicks = row.find('td:eq(2)').text();
        var commission = row.find('td:eq(3)').text();
        var status = row.find('td:eq(4)').html();
        
        // Update modal with the data
        $('#viewProductName').text(productName);
        $('#viewPlatform').html(platform);
        $('#viewClicks').text(clicks);
        $('#viewCommissionEarned').text(commission);
        $('#viewStatus').html(status);
        
        // Set other sample data based on the ID
        switch(affiliateLinkId) {
          case '1':
            $('#viewCategory').text('Electronics');
            $('#viewAffiliateLink').text('bit.ly/wireless-earbuds').attr('href', '#');
            $('#viewConversionRate').text('3.2%');
            break;
          case '2':
            $('#viewCategory').text('Home & Living');
            $('#viewAffiliateLink').text('bit.ly/security-camera').attr('href', '#');
            $('#viewConversionRate').text('2.8%');
            break;
          case '3':
            $('#viewCategory').text('Health & Beauty');
            $('#viewAffiliateLink').text('bit.ly/green-tea').attr('href', '#');
            $('#viewConversionRate').text('1.9%');
            break;
        }
      });

      // Edit affiliate link
      $(document).on('click', '.edit-affiliate-link', function(e) {
        e.preventDefault();
        var affiliateLinkId = $(this).data('id');
        console.log('Edit affiliate link:', affiliateLinkId);
        
        // In a real application, you would fetch affiliate link details and populate the edit form
        alert('Edit functionality would be implemented here for affiliate link ID: ' + affiliateLinkId);
      });

      // Delete affiliate link
      $(document).on('click', '.delete-affiliate-link', function(e) {
        e.preventDefault();
        var affiliateLinkId = $(this).data('id');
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
            // In a real application, you would make an AJAX call to delete the affiliate link
            setTimeout(function() {
              // Remove the row from the table
              row.remove();
              
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Affiliate link has been deleted.',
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