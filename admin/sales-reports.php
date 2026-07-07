<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Sales Reports</title>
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
    .report-section {
      background-color: #f8f9fa;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s ease-out 0.4s forwards;
    }
    .report-header {
      border-bottom: 1px solid #dee2e6;
      padding-bottom: 10px;
      margin-bottom: 15px;
    }
    .sales-details {
      background-color: white;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
      opacity: 0;
      transform: translateX(-20px);
      animation: fadeInRight 0.6s ease-out 0.6s forwards;
    }
    .table-responsive {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s ease-out 0.8s forwards;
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
    @keyframes fadeInRight {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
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
                    <h3 class="card-title mb-0">Sales Reports</h3>
                    <p class="text-muted mb-0">Comprehensive reports on sales performance and revenue</p>
                  </div>
                  <div>
                    <button class="btn btn-primary me-2">
                      <i class="ti ti-download me-1"></i> Export PDF
                    </button>
                    <button class="btn btn-outline-primary">
                      <i class="ti ti-printer me-1"></i> Print
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Sales Reports Filters -->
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
                      <option value="custom">Custom Range</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Sales Team</label>
                    <select class="form-select" id="salesTeamFilter">
                      <option value="all" selected>All Teams</option>
                      <option value="north">North Region</option>
                      <option value="south">South Region</option>
                      <option value="east">East Region</option>
                      <option value="west">West Region</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Product Category</label>
                    <select class="form-select" id="productFilter">
                      <option value="all" selected>All Products</option>
                      <option value="web-dev">Web Development</option>
                      <option value="mobile">Mobile Apps</option>
                      <option value="design">Design Services</option>
                      <option value="consulting">Consulting</option>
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
        
        <!-- Sales Summary Stats -->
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
                    <i class="ti ti-trending-up text-warning fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Avg. Order Value</h6>
                    <h4 class="mb-0">$173.23</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="ti ti-arrow-up me-1"></i>3.2%</span>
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
                    <i class="ti ti-chart-bar text-info fs-6"></i>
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
        
        <!-- Sales Details Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="report-section">
              <div class="report-header">
                <h4 class="mb-0">Sales Performance Details</h4>
              </div>
              
              <div class="sales-details">
                <div class="row">
                  <div class="col-md-6">
                    <h5>Top Performing Products</h5>
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        Web Development
                        <span class="badge bg-primary rounded-pill">$8,245.00</span>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        Mobile Apps
                        <span class="badge bg-primary rounded-pill">$6,120.00</span>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        Design Services
                        <span class="badge bg-primary rounded-pill">$5,890.00</span>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        Consulting
                        <span class="badge bg-primary rounded-pill">$4,344.00</span>
                      </li>
                    </ul>
                  </div>
                  <div class="col-md-6">
                    <h5>Top Sales Representatives</h5>
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                          <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="24" height="24">
                          John Doe
                        </div>
                        <span class="badge bg-success rounded-pill">$4,230.00</span>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                          <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="24" height="24">
                          Jane Smith
                        </div>
                        <span class="badge bg-success rounded-pill">$3,890.00</span>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                          <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="24" height="24">
                          Bob Johnson
                        </div>
                        <span class="badge bg-success rounded-pill">$3,650.00</span>
                      </li>
                      <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                          <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="24" height="24">
                          Alice Williams
                        </div>
                        <span class="badge bg-success rounded-pill">$2,980.00</span>
                      </li>
                    </ul>
                  </div>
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
                <h5 class="card-title">Revenue Trend</h5>
                <div class="chart-container">
                  <canvas id="revenueChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Revenue by Category</h5>
                <div class="chart-container">
                  <canvas id="categoryChart"></canvas>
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
                <h5 class="card-title">Sales by Region</h5>
                <div class="chart-container">
                  <canvas id="regionChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Monthly Sales Performance</h5>
                <div class="chart-container">
                  <canvas id="performanceChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Sales Reports Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Detailed Sales Reports</h5>
                <div class="table-responsive">
                  <table id="salesReportsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Date</th>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-001</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">John Smith</h6>
                              <small class="text-muted">john@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td>$2,499.00</td>
                        <td>2025-01-15</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="salesActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="salesActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Generate Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-002</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Sarah Johnson</h6>
                              <small class="text-muted">sarah@business.com</small>
                            </div>
                          </div>
                        </td>
                        <td>$1,299.00</td>
                        <td>2025-01-14</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="salesActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="salesActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Generate Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-003</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Michael Brown</h6>
                              <small class="text-muted">michael@startup.com</small>
                            </div>
                          </div>
                        </td>
                        <td>$4,999.00</td>
                        <td>2025-01-13</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="salesActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="salesActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Generate Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-004</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Emily Davis</h6>
                              <small class="text-muted">emily@agency.com</small>
                            </div>
                          </div>
                        </td>
                        <td>$899.00</td>
                        <td>2025-01-12</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="salesActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="salesActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Generate Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-005</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Robert Wilson</h6>
                              <small class="text-muted">robert@enterprise.com</small>
                            </div>
                          </div>
                        </td>
                        <td>$3,599.00</td>
                        <td>2025-01-11</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="salesActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="salesActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Generate Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#ORD-006</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Jennifer Lee</h6>
                              <small class="text-muted">jennifer@corp.com</small>
                            </div>
                          </div>
                        </td>
                        <td>$1,799.00</td>
                        <td>2025-01-10</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="salesActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="salesActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Details</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Generate Invoice</a></li>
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
     $('#salesReportsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[3, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search sales reports:",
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
       $('#salesReportsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#salesReportsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#dateRangeFilter, #salesTeamFilter, #productFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var dateRange = $('#dateRangeFilter').val();
       var salesTeam = $('#salesTeamFilter').val();
       var product = $('#productFilter').val();
       
       console.log('Filtering by: Date Range=' + dateRange + ', Sales Team=' + salesTeam + ', Product=' + product);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var dateRange = $('#dateRangeFilter').val();
       var salesTeam = $('#salesTeamFilter').val();
       var product = $('#productFilter').val();
       
       console.log('Applying filters: Date Range=' + dateRange + ', Sales Team=' + salesTeam + ', Product=' + product);
     });
     
     $('#resetFilter').click(function() {
       $('#dateRangeFilter').val('week');
       $('#salesTeamFilter').val('all');
       $('#productFilter').val('all');
       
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
     
     // Category Chart
     const categoryCtx = document.getElementById('categoryChart').getContext('2d');
     new Chart(categoryCtx, {
       type: 'doughnut',
       data: {
         labels: ['Web Dev', 'Mobile Apps', 'Design', 'Consulting'],
         datasets: [{
           data: [45, 25, 20, 10],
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
     
     // Region Chart
     const regionCtx = document.getElementById('regionChart').getContext('2d');
     new Chart(regionCtx, {
       type: 'bar',
       data: {
         labels: ['North', 'South', 'East', 'West'],
         datasets: [{
           label: 'Sales by Region',
           data: [6500, 5800, 6200, 6099],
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
             display: false
           }
         }
       }
     });
     
     // Performance Chart
     const performanceCtx = document.getElementById('performanceChart').getContext('2d');
     new Chart(performanceCtx, {
       type: 'bar',
       data: {
         labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
         datasets: [{
           label: 'Sales Performance',
           data: [12000, 13500, 11000, 14500, 16000, 14599],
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
   }
 </script>
</body>

</html>