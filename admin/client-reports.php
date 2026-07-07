<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Client Reports</title>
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
    .client-details {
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
                    <h3 class="card-title mb-0">Client Reports</h3>
                    <p class="text-muted mb-0">Comprehensive reports on client activity and engagement</p>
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
        
        <!-- Client Reports Filters -->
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
                    <label class="form-label">Client</label>
                    <select class="form-select" id="clientFilter">
                      <option value="all" selected>All Clients</option>
                      <option value="john-smith">John Smith</option>
                      <option value="sarah-johnson">Sarah Johnson</option>
                      <option value="michael-brown">Michael Brown</option>
                      <option value="emily-davis">Emily Davis</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Report Type</label>
                    <select class="form-select" id="reportTypeFilter">
                      <option value="all" selected>All Reports</option>
                      <option value="activity">Activity Report</option>
                      <option value="engagement">Engagement Report</option>
                      <option value="satisfaction">Satisfaction Report</option>
                      <option value="retention">Retention Report</option>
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
        
        <!-- Client Summary Stats -->
        <div class="row mt-4">
          <div class="col-md-3">
            <div class="card stat-card">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="bg-light-primary rounded-circle p-3">
                    <i class="ti ti-users text-primary fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Total Clients</h6>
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
                  <div class="bg-light-success rounded-circle p-3">
                    <i class="ti ti-user-check text-success fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Active Clients</h6>
                    <h4 class="mb-0">1,024</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="ti ti-arrow-up me-1"></i>3.8%</span>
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
                    <i class="ti ti-user-x text-warning fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Churned Clients</h6>
                    <h4 class="mb-0">24</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-danger"><i class="ti ti-arrow-down me-1"></i>1.2%</span>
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
                    <i class="ti ti-star text-info fs-6"></i>
                  </div>
                  <div class="ms-3">
                    <h6 class="text-muted mb-1">Avg. Satisfaction</h6>
                    <h4 class="mb-0">4.2/5</h4>
                  </div>
                </div>
                <div class="mt-3">
                  <span class="text-success"><i class="ti ti-arrow-up me-1"></i>0.3%</span>
                  <span class="text-muted">vs last month</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Client Details Section -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="report-section">
              <div class="report-header">
                <h4 class="mb-0">Client Details</h4>
              </div>
              
              <div class="client-details">
                <div class="row">
                  <div class="col-md-6">
                    <h5>John Smith</h5>
                    <p class="text-muted mb-2"><strong>Company:</strong> Acme Corporation</p>
                    <p class="text-muted mb-2"><strong>Industry:</strong> Technology</p>
                    <p class="text-muted mb-2"><strong>Plan:</strong> Enterprise</p>
                    <p class="text-muted mb-2"><strong>Start Date:</strong> January 15, 2024</p>
                    <p class="text-muted mb-0"><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                  </div>
                  <div class="col-md-6">
                    <h5>Performance Metrics</h5>
                    <p class="text-muted mb-2"><strong>Engagement Score:</strong> 87%</p>
                    <p class="text-muted mb-2"><strong>Support Tickets:</strong> 12 (last 30 days)</p>
                    <p class="text-muted mb-2"><strong>Feature Usage:</strong> 78%</p>
                    <p class="text-muted mb-0"><strong>Next Review:</strong> February 15, 2025</p>
                  </div>
                </div>
              </div>
              
              <div class="client-details">
                <div class="row">
                  <div class="col-md-6">
                    <h5>Sarah Johnson</h5>
                    <p class="text-muted mb-2"><strong>Company:</strong> Globex Inc</p>
                    <p class="text-muted mb-2"><strong>Industry:</strong> Manufacturing</p>
                    <p class="text-muted mb-2"><strong>Plan:</strong> Pro</p>
                    <p class="text-muted mb-2"><strong>Start Date:</strong> March 22, 2024</p>
                    <p class="text-muted mb-0"><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                  </div>
                  <div class="col-md-6">
                    <h5>Performance Metrics</h5>
                    <p class="text-muted mb-2"><strong>Engagement Score:</strong> 72%</p>
                    <p class="text-muted mb-2"><strong>Support Tickets:</strong> 8 (last 30 days)</p>
                    <p class="text-muted mb-2"><strong>Feature Usage:</strong> 65%</p>
                    <p class="text-muted mb-0"><strong>Next Review:</strong> April 22, 2025</p>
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
                <h5 class="card-title">Client Engagement Over Time</h5>
                <div class="chart-container">
                  <canvas id="engagementChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Client Satisfaction by Industry</h5>
                <div class="chart-container">
                  <canvas id="satisfactionChart"></canvas>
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
                <h5 class="card-title">Client Churn Rate</h5>
                <div class="chart-container">
                  <canvas id="churnChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Client Revenue Distribution</h5>
                <div class="chart-container">
                  <canvas id="revenueChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Client Reports Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Detailed Client Reports</h5>
                <div class="table-responsive">
                  <table id="clientReportsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Client Name</th>
                        <th>Company</th>
                        <th>Engagement</th>
                        <th>Status</th>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">John Smith</h6>
                              <small class="text-muted">john@acme.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Acme Corporation</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 87%" aria-valuenow="87" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">87%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Report</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Contact</a></li>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Sarah Johnson</h6>
                              <small class="text-muted">sarah@globex.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Globex Inc</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 72%" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">72%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Report</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Contact</a></li>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Michael Brown</h6>
                              <small class="text-muted">michael@startup.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Startup Solutions</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-warning" role="progressbar" style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">45%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-warning">At Risk</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Report</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Contact</a></li>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Emily Davis</h6>
                              <small class="text-muted">emily@agency.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Digital Agency</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 91%" aria-valuenow="91" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">91%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Report</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Contact</a></li>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Robert Wilson</h6>
                              <small class="text-muted">robert@enterprise.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Enterprise Systems</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-danger" role="progressbar" style="width: 23%" aria-valuenow="23" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">23%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-danger">Churned</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Report</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Contact</a></li>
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
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Jennifer Lee</h6>
                              <small class="text-muted">jennifer@corp.com</small>
                            </div>
                          </div>
                        </td>
                        <td>Global Corp</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="progress w-75" style="height: 8px;">
                              <div class="progress-bar bg-success" role="progressbar" style="width: 78%" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="ms-2">78%</span>
                          </div>
                        </td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View Report</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-download me-2"></i>Export Data</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-chart-bar me-2"></i>Visualize</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Contact</a></li>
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
     $('#clientReportsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[3, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search client reports:",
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
       $('#clientReportsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#clientReportsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#dateRangeFilter, #clientFilter, #reportTypeFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var dateRange = $('#dateRangeFilter').val();
       var client = $('#clientFilter').val();
       var reportType = $('#reportTypeFilter').val();
       
       console.log('Filtering by: Date Range=' + dateRange + ', Client=' + client + ', Report Type=' + reportType);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var dateRange = $('#dateRangeFilter').val();
       var client = $('#clientFilter').val();
       var reportType = $('#reportTypeFilter').val();
       
       console.log('Applying filters: Date Range=' + dateRange + ', Client=' + client + ', Report Type=' + reportType);
     });
     
     $('#resetFilter').click(function() {
       $('#dateRangeFilter').val('week');
       $('#clientFilter').val('all');
       $('#reportTypeFilter').val('all');
       
       // Reset the table filters
       console.log('Filters reset');
     });
     
     // Initialize charts
     initCharts();
   });
   
   function initCharts() {
     // Engagement Chart
     const engagementCtx = document.getElementById('engagementChart').getContext('2d');
     new Chart(engagementCtx, {
       type: 'line',
       data: {
         labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
         datasets: [{
           label: 'Client Engagement',
           data: [65, 68, 70, 72, 75, 78, 80, 82, 84, 86, 88, 87],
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
     
     // Satisfaction Chart
     const satisfactionCtx = document.getElementById('satisfactionChart').getContext('2d');
     new Chart(satisfactionCtx, {
       type: 'bar',
       data: {
         labels: ['Technology', 'Manufacturing', 'Healthcare', 'Finance', 'Retail'],
         datasets: [{
           label: 'Satisfaction Score',
           data: [4.5, 4.2, 4.0, 4.3, 4.1],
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
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
           legend: {
             display: false
           }
         }
       }
     });
     
     // Churn Chart
     const churnCtx = document.getElementById('churnChart').getContext('2d');
     new Chart(churnCtx, {
       type: 'doughnut',
       data: {
         labels: ['Active', 'At Risk', 'Churned'],
         datasets: [{
           data: [82, 15, 3],
           backgroundColor: [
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
     
     // Revenue Chart
     const revenueCtx = document.getElementById('revenueChart').getContext('2d');
     new Chart(revenueCtx, {
       type: 'pie',
       data: {
         labels: ['Enterprise', 'Pro', 'Basic', 'Premium'],
         datasets: [{
           data: [45, 30, 15, 10],
           backgroundColor: [
             '#0d6efd',
             '#198754',
             '#ffc107',
             '#6f42c1'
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
   }
 </script>
</body>

</html>