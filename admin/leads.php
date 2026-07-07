<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Leads</title>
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
    .lead-source-badge {
      font-size: 0.75rem;
    }
    .lead-status-badge {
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
                    <h3 class="card-title mb-0">Leads Management</h3>
                    <p class="text-muted mb-0">Track and manage your potential customers</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLeadModal">
                      <i class="ti ti-plus me-1"></i> Add New Lead
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Lead Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="New">New</option>
                      <option value="Contacted">Contacted</option>
                      <option value="Qualified">Qualified</option>
                      <option value="Unqualified">Unqualified</option>
                      <option value="Converted">Converted</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Source</label>
                    <select class="form-select" id="sourceFilter">
                      <option value="">All Sources</option>
                      <option value="Website">Website</option>
                      <option value="Social Media">Social Media</option>
                      <option value="Email">Email</option>
                      <option value="Referral">Referral</option>
                      <option value="Cold Call">Cold Call</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" id="priorityFilter">
                      <option value="">All Priorities</option>
                      <option value="High">High</option>
                      <option value="Medium">Medium</option>
                      <option value="Low">Low</option>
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
        
        <!-- Leads Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="leadsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Lead Name</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Created Date</th>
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
                        <td><span class="badge bg-light-success text-success lead-status-badge">Qualified</span></td>
                        <td>2025-01-15</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions1">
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
                        <td><span class="badge bg-light-warning text-warning lead-status-badge">Contacted</span></td>
                        <td>2025-01-12</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions2">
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
                        <td><span class="badge bg-light-success text-success lead-status-badge">Converted</span></td>
                        <td>2025-01-10</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions3">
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
                        <td><span class="badge bg-light-danger text-danger lead-status-badge">Unqualified</span></td>
                        <td>2025-01-08</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions4">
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
                        <td><span class="badge bg-light-primary text-primary lead-status-badge">New</span></td>
                        <td>2025-01-05</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions5">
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
                        <td><span class="badge bg-light-success text-success lead-status-badge">Qualified</span></td>
                        <td>2024-12-28</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions6">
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
                        <td><span class="badge bg-light-warning text-warning lead-status-badge">Contacted</span></td>
                        <td>2024-12-25</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions7">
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
                        <td><span class="badge bg-light-success text-success lead-status-badge">Converted</span></td>
                        <td>2024-12-20</td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="leadActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="leadActions8">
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
                  <option>Mark as Contacted</option>
                  <option>Mark as Qualified</option>
                  <option>Mark as Unqualified</option>
                  <option>Convert to Customer</option>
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
      
      <!-- Create Lead Modal -->
      <div class="modal fade" id="createLeadModal" tabindex="-1" aria-labelledby="createLeadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createLeadModalLabel">Add New Lead</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="leadFirstName" class="form-label">First Name</label>
                      <input type="text" class="form-control" id="leadFirstName" placeholder="Enter first name">
                    </div>
                    <div class="mb-3">
                      <label for="leadCompany" class="form-label">Company</label>
                      <input type="text" class="form-control" id="leadCompany" placeholder="Enter company name">
                    </div>
                    <div class="mb-3">
                      <label for="leadEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="leadEmail" placeholder="Enter email address">
                    </div>
                    <div class="mb-3">
                      <label for="leadSource" class="form-label">Lead Source</label>
                      <select class="form-select" id="leadSource">
                        <option selected>Select source</option>
                        <option value="website">Website</option>
                        <option value="social">Social Media</option>
                        <option value="email">Email</option>
                        <option value="referral">Referral</option>
                        <option value="cold">Cold Call</option>
                        <option value="event">Event</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="leadLastName" class="form-label">Last Name</label>
                      <input type="text" class="form-control" id="leadLastName" placeholder="Enter last name">
                    </div>
                    <div class="mb-3">
                      <label for="leadPosition" class="form-label">Position</label>
                      <input type="text" class="form-control" id="leadPosition" placeholder="Enter position">
                    </div>
                    <div class="mb-3">
                      <label for="leadPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="leadPhone" placeholder="Enter phone number">
                    </div>
                    <div class="mb-3">
                      <label for="leadPriority" class="form-label">Priority</label>
                      <select class="form-select" id="leadPriority">
                        <option value="high" selected>High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="leadNotes" class="form-label">Notes</label>
                  <textarea class="form-control" id="leadNotes" rows="3" placeholder="Enter any additional notes about the lead"></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Lead</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Lead Modal -->
      <div class="modal fade" id="editLeadModal" tabindex="-1" aria-labelledby="editLeadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editLeadModalLabel">Edit Lead</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editLeadFirstName" class="form-label">First Name</label>
                      <input type="text" class="form-control" id="editLeadFirstName" value="John">
                    </div>
                    <div class="mb-3">
                      <label for="editLeadCompany" class="form-label">Company</label>
                      <input type="text" class="form-control" id="editLeadCompany" value="TechCorp Inc">
                    </div>
                    <div class="mb-3">
                      <label for="editLeadEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="editLeadEmail" value="john.smith@techcorp.com">
                    </div>
                    <div class="mb-3">
                      <label for="editLeadSource" class="form-label">Lead Source</label>
                      <select class="form-select" id="editLeadSource">
                        <option value="website">Website</option>
                        <option value="social">Social Media</option>
                        <option value="email" selected>Email</option>
                        <option value="referral">Referral</option>
                        <option value="cold">Cold Call</option>
                        <option value="event">Event</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editLeadLastName" class="form-label">Last Name</label>
                      <input type="text" class="form-control" id="editLeadLastName" value="Smith">
                    </div>
                    <div class="mb-3">
                      <label for="editLeadPosition" class="form-label">Position</label>
                      <input type="text" class="form-control" id="editLeadPosition" value="CEO">
                    </div>
                    <div class="mb-3">
                      <label for="editLeadPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="editLeadPhone" value="+1 (555) 123-4567">
                    </div>
                    <div class="mb-3">
                      <label for="editLeadPriority" class="form-label">Priority</label>
                      <select class="form-select" id="editLeadPriority">
                        <option value="high" selected>High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="editLeadNotes" class="form-label">Notes</label>
                  <textarea class="form-control" id="editLeadNotes" rows="3">Interested in enterprise solutions. Follow up required.</textarea>
                </div>
                <div class="mb-3">
                  <label for="editLeadStatus" class="form-label">Status</label>
                  <select class="form-select" id="editLeadStatus">
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="qualified" selected>Qualified</option>
                    <option value="unqualified">Unqualified</option>
                    <option value="converted">Converted</option>
                  </select>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Lead</button>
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
     $('#leadsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search leads:",
         "lengthMenu": "Show _MENU_ leads per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ leads",
         "infoEmpty": "Showing 0 to 0 of 0 leads",
         "infoFiltered": "(filtered from _MAX_ total leads)",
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
       $('#leadsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#leadsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #sourceFilter, #priorityFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var source = $('#sourceFilter').val();
       var priority = $('#priorityFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Source=' + source + ', Priority=' + priority);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var source = $('#sourceFilter').val();
       var priority = $('#priorityFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Source=' + source + ', Priority=' + priority);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#sourceFilter').val('');
       $('#priorityFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>