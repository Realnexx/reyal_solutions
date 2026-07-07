<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Analytics</title>
<?php include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    .stat-card {
      border: 1px solid #e9ecef;
      border-radius: 8px;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s ease-out forwards;
    }
    .chart-container {
      position: relative;
      height: 300px;
      width: 100%;
      opacity: 0;
      transform: scale(0.95);
      animation: fadeInScale 0.8s ease-out 0.2s forwards;
    }
    .table-responsive {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s ease-out 0.4s forwards;
    }
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeInScale {
      from {
        opacity: 0;
        transform: scale(0.95);
      }
      to {
        opacity: 1;
        transform: scale(1);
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
                    <h3 class="card-title mb-0">Analytics Dashboard</h3>
                    <p class="text-muted mb-0">Monitor business metrics and performance</p>
                  </div>
                  <div>
                    <button class="btn btn-primary">
                      <i class="ti ti-download me-1"></i> Export Report
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Analytics Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <select class="form-select" id="dateRangeFilter">
                      <option value="today">Today</option>
                      <option value="week" selected>This Week</option>
                      <option value="month">This Month</option>
                      <option value="quarter">This Quarter</option>
                      <option value="year">This Year</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Metric</label>
                    <select class="form-select" id="metricFilter">
                      <option value="all" selected>All Metrics</option>
                      <option value="revenue">Revenue</option>
                      <option value="users">Users</option>
                      <option value="orders">Orders</option>
                      <option value="subscriptions">Subscriptions</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select class="form-select" id="departmentFilter">
                      <option value="all" selected>All Departments</option>
                      <option value="sales">Sales</option>
                      <option value="marketing">Marketing</option>
                      <option value="development">Development</option>
                      <option value="support">Support</option>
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
        
        <!-- Analytics Stats -->
        <div class="row mt-4">
          <div class="col-md-3">
            <div class="card stat-card">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="bg-light-primary rounded-circle p-3">
                    <i class="ti ti-currency-dollar text-primary fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Total Revenue</h6>
                    <h4 class="mb-0">$24,599.00</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="ti ti-arrow-up me-1"></i>12.5%</span>
                  <span class="text-muted">vs last month</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stat-card">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="bg-light-success rounded-circle p-3">
                    <i class="ti ti-shopping-cart text-success fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Total Orders</h6>
                    <h4 class="mb-0">142</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="ti ti-arrow-up me-1"></i>8.3%</span>
                  <span class="text-muted">vs last month</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stat-card">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="bg-light-warning rounded-circle p-3">
                    <i class="ti ti-users text-warning fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Active Users</h6>
                    <h4 class="mb-0">1,248</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="ti ti-arrow-up me-1"></i>5.2%</span>
                  <span class="text-muted">vs last month</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stat-card">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="bg-light-info rounded-circle p-3">
                    <i class="ti ti-chart-pie text-info fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Conversion Rate</h6>
                    <h4 class="mb-0">3.8%</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-danger"><i class="ti ti-arrow-down me-1"></i>1.2%</span>
                  <span class="text-muted">vs last month</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Charts Row -->
        <div class="row mt-4">
          <div class="col-md-8">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Revenue Overview</h5>
                <div class="chart-container">
                  <canvas id="revenueChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Traffic Sources</h5>
                <div class="chart-container">
                  <canvas id="trafficChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Additional Charts -->
        <div class="row mt-4">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">User Activity</h5>
                <div class="chart-container">
                  <canvas id="activityChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Top Performing Products</h5>
                <div class="chart-container">
                  <canvas id="productsChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Analytics Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Detailed Analytics</h5>
                <div class="table-responsive">
                  <table id="analyticsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Category</th>
                        <th>Value</th>
                        <th>Change</th>
                        <th>Trend</th>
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
                        <td>Website Traffic</td>
                        <td>24,599</td>
                        <td>+12.5%</td>
                        <td>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                          </div>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="analyticsActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="analyticsActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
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
                        <td>Conversion Rate</td>
                        <td>3.8%</td>
                        <td>-1.2%</td>
                        <td>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 35%"></div>
                          </div>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="analyticsActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="analyticsActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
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
                        <td>Revenue</td>
                        <td>$24,599.00</td>
                        <td>+12.5%</td>
                        <td>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
                          </div>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="analyticsActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="analyticsActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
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
                        <td>Active Users</td>
                        <td>1,248</td>
                        <td>+5.2%</td>
                        <td>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 65%"></div>
                          </div>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="analyticsActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="analyticsActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="5">
                          </div>
                        </td>
                        <td>New Subscriptions</td>
                        <td>24</td>
                        <td>+8.7%</td>
                        <td>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 70%"></div>
                          </div>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="analyticsActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="analyticsActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="6">
                          </div>
                        </td>
                        <td>Customer Satisfaction</td>
                        <td>4.2/5</td>
                        <td>+2.1%</td>
                        <td>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 80%"></div>
                          </div>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="analyticsActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="analyticsActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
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
      
     <?php include('components/footer.php'); ?>
      </div>
    </div>
  </div>
 <?php include('components/scripts.php'); ?>
 <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
 <script>
   $(document).ready(function() {
     // Initialize DataTable
     $('#analyticsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[2, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search analytics:",
         "lengthMenu": "Show _MENU_ records per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ records",
         "infoEmpty": "Showing 0 to 0 of 0 records",
         "infoFiltered": "(filtered from _MAX_ total records)",
         "paginate": {
           "first": "First",
           "last": "Last",
           "next": "Next",
           "previous": "Previous"
         }
       }
     });
     
     // Select all checkboxes
     $('#selectAll').click(function() {
       var checked = $(this).prop('checked');
       $('#analyticsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#analyticsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#dateRangeFilter, #metricFilter, #departmentFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var dateRange = $('#dateRangeFilter').val();
       var metric = $('#metricFilter').val();
       var department = $('#departmentFilter').val();
       
       console.log('Filtering by: Date Range=' + dateRange + ', Metric=' + metric + ', Department=' + department);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var dateRange = $('#dateRangeFilter').val();
       var metric = $('#metricFilter').val();
       var department = $('#departmentFilter').val();
       
       console.log('Applying filters: Date Range=' + dateRange + ', Metric=' + metric + ', Department=' + department);
     });
     
     $('#resetFilter').click(function() {
       $('#dateRangeFilter').val('week');
       $('#metricFilter').val('all');
       $('#departmentFilter').val('all');
       
       // Reset the table filters
       console.log('Filters reset');
     });
     
     // Initialize charts
     initCharts();
   });
   
   function initCharts() {
     // Revenue Chart
     const revenueCtx = document.getElementById('revenueChart').getContext('2d');
     new Chart(revenueCtx, {
       type: 'line',
       data: {
         labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
         datasets: [{
           label: 'Revenue',
           data: [12000, 19000, 15000, 18000, 22000, 24000, 21000, 23000, 25000, 24500, 26000, 24599],
           borderColor: '#0d6efd',
           backgroundColor: 'rgba(13, 110, 253, 0.1)',
           tension: 0.4,
           fill: true
         }]
       },
       options: {
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
           legend: {
             display: false
           }
         }
       }
     });
     
     // Traffic Chart
     const trafficCtx = document.getElementById('trafficChart').getContext('2d');
     new Chart(trafficCtx, {
       type: 'doughnut',
       data: {
         labels: ['Direct', 'Social', 'Referral', 'Organic'],
         datasets: [{
           data: [45, 25, 15, 15],
           backgroundColor: [
             '#0d6efd',
             '#198754',
             '#ffc107',
             '#dc3545'
           ]
         }]
       },
       options: {
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
           legend: {
             position: 'bottom'
           }
         }
       }
     });
     
     // Activity Chart
     const activityCtx = document.getElementById('activityChart').getContext('2d');
     new Chart(activityCtx, {
       type: 'bar',
       data: {
         labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
         datasets: [{
           label: 'Active Users',
           data: [1200, 1350, 1100, 1450, 1600, 900, 750],
           backgroundColor: '#0d6efd',
           borderRadius: 4
         }]
       },
       options: {
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
           legend: {
             display: false
           }
         }
       }
     });
     
     // Products Chart
     const productsCtx = document.getElementById('productsChart').getContext('2d');
     new Chart(productsCtx, {
       type: 'horizontalBar',
       data: {
         labels: ['Web Development', 'Mobile App', 'Design', 'Consulting', 'Hosting'],
         datasets: [{
           label: 'Sales',
           data: [4500, 3200, 2800, 2100, 1800],
           backgroundColor: [
             '#0d6efd',
             '#198754',
             '#ffc107',
             '#dc3545',
             '#6f42c1'
           ]
         }]
       },
       options: {
         indexAxis: 'y',
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
           legend: {
             display: false
           }
         }
       }
     });
   }
 </script>
</body>

</html>