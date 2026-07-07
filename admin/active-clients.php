<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Active Clients</title>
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
    .client-status-badge {
      font-size: 0.75rem;
    }
    .contact-method {
      display: inline-block;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background-color: #e9ecef;
      text-align: center;
      line-height: 24px;
      margin-right: 4px;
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
                    <h3 class="card-title mb-0">Active Clients</h3>
                    <p class="text-muted mb-0">Manage your current active clients</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createClientModal">
                      <i class="ti ti-plus me-1"></i> Add New Client
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Client Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="Active">Active</option>
                      <option value="Trial">Trial</option>
                      <option value="Premium">Premium</option>
                      <option value="Enterprise">Enterprise</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Industry</label>
                    <select class="form-select" id="industryFilter">
                      <option value="">All Industries</option>
                      <option value="Technology">Technology</option>
                      <option value="Finance">Finance</option>
                      <option value="Healthcare">Healthcare</option>
                      <option value="Retail">Retail</option>
                      <option value="Education">Education</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Plan</label>
                    <select class="form-select" id="planFilter">
                      <option value="">All Plans</option>
                      <option value="Basic">Basic</option>
                      <option value="Standard">Standard</option>
                      <option value="Premium">Premium</option>
                      <option value="Enterprise">Enterprise</option>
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
        
        <!-- Clients Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="clientsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Client Name</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Start Date</th>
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
                              <small class="text-muted">CEO, TechCorp</small>
                            </div>
                          </div>
                        </td>
                        <td>TechCorp Inc</td>
                        <td><span class="badge bg-light-success text-success client-status-badge">Active</span></td>
                        <td>2024-01-15</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                              <small class="text-muted">Marketing Director, Globex</small>
                            </div>
                          </div>
                        </td>
                        <td>Globex Inc</td>
                        <td><span class="badge bg-light-warning text-warning client-status-badge">Trial</span></td>
                        <td>2024-03-12</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                              <small class="text-muted">CTO, InnovateLab</small>
                            </div>
                          </div>
                        </td>
                        <td>InnovateLab LLC</td>
                        <td><span class="badge bg-light-success text-success client-status-badge">Premium</span></td>
                        <td>2023-11-10</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                              <small class="text-muted">Owner, Davis Designs</small>
                            </div>
                          </div>
                        </td>
                        <td>Davis Designs</td>
                        <td><span class="badge bg-light-success text-success client-status-badge">Active</span></td>
                        <td>2023-09-08</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                              <small class="text-muted">Director, Wilson Group</small>
                            </div>
                          </div>
                        </td>
                        <td>Wilson Group</td>
                        <td><span class="badge bg-light-primary text-primary client-status-badge">Enterprise</span></td>
                        <td>2024-02-05</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
                              <small class="text-muted">CMO, Lee Enterprises</small>
                            </div>
                          </div>
                        </td>
                        <td>Lee Enterprises</td>
                        <td><span class="badge bg-light-success text-success client-status-badge">Active</span></td>
                        <td>2023-12-28</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="7">
                          </div>
                        </td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-7.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">David Miller</h6>
                              <small class="text-muted">Founder, Miller Tech</small>
                            </div>
                          </div>
                        </td>
                        <td>Miller Tech</td>
                        <td><span class="badge bg-light-success text-success client-status-badge">Active</span></td>
                        <td>2024-01-25</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions7">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="8">
                          </div>
                        </td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-8.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Amanda Taylor</h6>
                              <small class="text-muted">VP Sales, Taylor Corp</small>
                            </div>
                          </div>
                        </td>
                        <td>Taylor Corp</td>
                        <td><span class="badge bg-light-success text-success client-status-badge">Premium</span></td>
                        <td>2023-10-20</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="clientActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="clientActions8">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-message me-2"></i>Message</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-phone me-2"></i>Call</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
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
        
        <!-- Bulk Actions -->
        <div class="row mt-3">
          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <select class="form-select d-inline-block w-auto me-2">
                  <option>Bulk Actions</option>
                  <option>Update Status</option>
                  <option>Send Message</option>
                  <option>Export Data</option>
                  <option>Delete</option>
                </select>
                <button class="btn btn-primary">Apply</button>
              </div>
              <div>
                <span class="text-muted">Showing 1 to 8 of 24 entries</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Create Client Modal -->
      <div class="modal fade" id="createClientModal" tabindex="-1" aria-labelledby="createClientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createClientModalLabel">Add New Client</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="clientFirstName" class="form-label">First Name</label>
                      <input type="text" class="form-control" id="clientFirstName" placeholder="Enter first name">
                    </div>
                    <div class="mb-3">
                      <label for="clientCompany" class="form-label">Company</label>
                      <input type="text" class="form-control" id="clientCompany" placeholder="Enter company name">
                    </div>
                    <div class="mb-3">
                      <label for="clientEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="clientEmail" placeholder="Enter email address">
                    </div>
                    <div class="mb-3">
                      <label for="clientIndustry" class="form-label">Industry</label>
                      <select class="form-select" id="clientIndustry">
                        <option selected>Select industry</option>
                        <option value="tech">Technology</option>
                        <option value="finance">Finance</option>
                        <option value="healthcare">Healthcare</option>
                        <option value="retail">Retail</option>
                        <option value="education">Education</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="clientLastName" class="form-label">Last Name</label>
                      <input type="text" class="form-control" id="clientLastName" placeholder="Enter last name">
                    </div>
                    <div class="mb-3">
                      <label for="clientPosition" class="form-label">Position</label>
                      <input type="text" class="form-control" id="clientPosition" placeholder="Enter position">
                    </div>
                    <div class="mb-3">
                      <label for="clientPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="clientPhone" placeholder="Enter phone number">
                    </div>
                    <div class="mb-3">
                      <label for="clientPlan" class="form-label">Plan</label>
                      <select class="form-select" id="clientPlan">
                        <option value="basic" selected>Basic</option>
                        <option value="standard">Standard</option>
                        <option value="premium">Premium</option>
                        <option value="enterprise">Enterprise</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="clientNotes" class="form-label">Notes</label>
                  <textarea class="form-control" id="clientNotes" rows="3" placeholder="Enter any additional notes about the client"></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Client</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Client Modal -->
      <div class="modal fade" id="editClientModal" tabindex="-1" aria-labelledby="editClientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editClientModalLabel">Edit Client</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editClientFirstName" class="form-label">First Name</label>
                      <input type="text" class="form-control" id="editClientFirstName" value="John">
                    </div>
                    <div class="mb-3">
                      <label for="editClientCompany" class="form-label">Company</label>
                      <input type="text" class="form-control" id="editClientCompany" value="TechCorp Inc">
                    </div>
                    <div class="mb-3">
                      <label for="editClientEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="editClientEmail" value="john.smith@techcorp.com">
                    </div>
                    <div class="mb-3">
                      <label for="editClientIndustry" class="form-label">Industry</label>
                      <select class="form-select" id="editClientIndustry">
                        <option value="tech">Technology</option>
                        <option value="finance">Finance</option>
                        <option value="healthcare">Healthcare</option>
                        <option value="retail">Retail</option>
                        <option value="education" selected>Education</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editClientLastName" class="form-label">Last Name</label>
                      <input type="text" class="form-control" id="editClientLastName" value="Smith">
                    </div>
                    <div class="mb-3">
                      <label for="editClientPosition" class="form-label">Position</label>
                      <input type="text" class="form-control" id="editClientPosition" value="CEO">
                    </div>
                    <div class="mb-3">
                      <label for="editClientPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="editClientPhone" value="+1 (555) 123-4567">
                    </div>
                    <div class="mb-3">
                      <label for="editClientPlan" class="form-label">Plan</label>
                      <select class="form-select" id="editClientPlan">
                        <option value="basic">Basic</option>
                        <option value="standard">Standard</option>
                        <option value="premium" selected>Premium</option>
                        <option value="enterprise">Enterprise</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="editClientNotes" class="form-label">Notes</label>
                  <textarea class="form-control" id="editClientNotes" rows="3">Long-term client with enterprise plan. Renewal due next month.</textarea>
                </div>
                <div class="mb-3">
                  <label for="editClientStatus" class="form-label">Status</label>
                  <select class="form-select" id="editClientStatus">
                    <option value="active">Active</option>
                    <option value="trial">Trial</option>
                    <option value="premium" selected>Premium</option>
                    <option value="enterprise">Enterprise</option>
                  </select>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Client</button>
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
     $('#clientsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search clients:",
         "lengthMenu": "Show _MENU_ clients per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ clients",
         "infoEmpty": "Showing 0 to 0 of 0 clients",
         "infoFiltered": "(filtered from _MAX_ total clients)",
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
       $('#clientsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#clientsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #industryFilter, #planFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var industry = $('#industryFilter').val();
       var plan = $('#planFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Industry=' + industry + ', Plan=' + plan);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var industry = $('#industryFilter').val();
       var plan = $('#planFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Industry=' + industry + ', Plan=' + plan);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#industryFilter').val('');
       $('#planFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>