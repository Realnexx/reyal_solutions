<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Reports & Analytics</title>
  <?php 
include('components/links.php'); 
require_once '../core/auth/auth.php';

// Check if user is logged in
requireLogin();
?>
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
                    <h3 class="card-title mb-0">📊 Reports & Analytics</h3>
                    <p class="text-muted mb-0">Detailed reports and analytics</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#downloadReportModal">
                      <i class="ti ti-download me-1"></i> Download Report
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Reports Content -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Commission Summary</h3>
                      </div>
                      <div class="card-body">
                        <p><strong>Total Earnings:</strong> $3,254.18</p>
                        <p><strong>Active Links:</strong> 42</p>
                        <p><strong>Clicks This Month:</strong> 1,245</p>
                        <p><strong>Conversion Rate:</strong> 4.2%</p>
                        <p><strong>Avg. Commission Rate:</strong> 3.8%</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Platform Performance</h3>
                      </div>
                      <div class="card-body">
                        <p><strong>Shopee:</strong> $1,876.45 (57.7%)</p>
                        <p><strong>TikTok:</strong> $1,377.73 (42.3%)</p>
                        <p><strong>Top Performing Product:</strong> Wireless Earbuds</p>
                        <p><strong>Top Performing Creator:</strong> Sarah Williams</p>
                        <p><strong>Best Month:</strong> December 2025</p>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="row mt-4">
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Top Performing Creators</h3>
                      </div>
                      <div class="card-body">
                        <p><strong>1. Sarah Williams:</strong> $321.89</p>
                        <p><strong>2. John Doe:</strong> $245.67</p>
                        <p><strong>3. Jane Smith:</strong> $187.45</p>
                        <p><strong>4. Mike Johnson:</strong> $98.23</p>
                        <p><strong>5. Top Affiliate Link:</strong> Wireless Bluetooth Earbuds</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Monthly Trend</h3>
                      </div>
                      <div class="card-body">
                        <p><strong>Current Month:</strong> January 2026</p>
                        <p><strong>Projected Earnings:</strong> $1,450.00</p>
                        <p><strong>Month-over-Month Growth:</strong> +12.5%</p>
                        <p><strong>Year-to-Date:</strong> $3,254.18</p>
                        <p><strong>Annual Projection:</strong> $17,500.00</p>
                      </div>
                    </div>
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

  <!-- Report Modals -->
  <div class="modal fade" id="downloadReportModal" tabindex="-1" aria-labelledby="downloadReportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="downloadReportModalLabel">Download Report</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="downloadReportForm">
            <div class="mb-3">
              <label for="reportType" class="form-label">Report Type</label>
              <select class="form-select" id="reportType" required>
                <option value="">Select Report Type</option>
                <option value="commission">Commission Summary</option>
                <option value="performance">Performance Report</option>
                <option value="platform">Platform Analytics</option>
                <option value="creator">Creator Performance</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="dateRange" class="form-label">Date Range</label>
              <select class="form-select" id="dateRange" required>
                <option value="last_month">Last Month</option>
                <option value="last_quarter">Last Quarter</option>
                <option value="last_year">Last Year</option>
                <option value="custom">Custom Range</option>
              </select>
            </div>
            <div class="mb-3" id="customDateRange" style="display: none;">
              <label for="startDate" class="form-label">Start Date</label>
              <input type="date" class="form-control" id="startDate">
              <label for="endDate" class="form-label mt-2">End Date</label>
              <input type="date" class="form-control" id="endDate">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="downloadReport">Download</button>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    $(document).ready(function() {
      // Toggle custom date range based on selection
      $('#reportType, #dateRange').on('change', function() {
        if ($('#dateRange').val() === 'custom') {
          $('#customDateRange').show();
        } else {
          $('#customDateRange').hide();
        }
      });
      
      // Download report button
      $('#downloadReport').on('click', function() {
        console.log('Download report button clicked');
        
        // Get form data
        var reportType = $('#reportType').val();
        var dateRange = $('#dateRange').val();
        
        // Form validation
        if (!reportType || !dateRange) {
          alert('Please select report type and date range');
          return;
        }
        
        // Check if custom date range is selected and validate dates
        if (dateRange === 'custom') {
          var startDate = $('#startDate').val();
          var endDate = $('#endDate').val();
          
          if (!startDate || !endDate) {
            alert('Please select both start and end dates');
            return;
          }
        }
        
        // Disable button and show loading state
        var downloadBtn = $(this);
        var originalText = downloadBtn.html();
        downloadBtn.html('<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Downloading...').prop('disabled', true);
        
        // In a real application, you would make an AJAX call to generate and download the report
        setTimeout(function() {
          // Show success message
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Report downloaded successfully!',
            showConfirmButton: false,
            timer: 1500
          });
          
          // Reset form and close modal
          $('#downloadReportForm')[0].reset();
          $('#downloadReportModal').modal('hide');
          
          // Re-enable button
          downloadBtn.html(originalText).prop('disabled', false);
        }, 1000);
      });
    });
  </script>
</body>

</html>