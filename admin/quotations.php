<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Quotations</title>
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
    .quotation-status-badge {
      font-size: 0.75rem;
    }
    .quotation-amount {
      font-weight: 600;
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
                    <h3 class="card-title mb-0">Quotations Management</h3>
                    <p class="text-muted mb-0">Manage all customer quotations and estimates</p>
                  </div>
                  <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createQuotationModal">
                      <i class="ti ti-plus me-1"></i> Add New Quotation
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Quotation Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="Draft">Draft</option>
                      <option value="Sent">Sent</option>
                      <option value="Accepted">Accepted</option>
                      <option value="Declined">Declined</option>
                      <option value="Expired">Expired</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <select class="form-select" id="customerFilter">
                      <option value="">All Customers</option>
                      <option value="John Smith">John Smith</option>
                      <option value="Sarah Johnson">Sarah Johnson</option>
                      <option value="Michael Brown">Michael Brown</option>
                      <option value="Emily Davis">Emily Davis</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Service Type</label>
                    <select class="form-select" id="serviceFilter">
                      <option value="">All Services</option>
                      <option value="Web Development">Web Development</option>
                      <option value="Mobile App">Mobile App</option>
                      <option value="Design">Design</option>
                      <option value="Consulting">Consulting</option>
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
        
        <!-- Quotations Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="quotationsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>Quotation ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-001</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-1.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">John Smith</h6>
                              <small class="text-muted">john@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$2,499.00</span></td>
                        <td><span class="badge bg-light-success text-success quotation-status-badge">Accepted</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions1" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions1">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-002</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-2.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Sarah Johnson</h6>
                              <small class="text-muted">sarah@business.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$1,299.00</span></td>
                        <td><span class="badge bg-light-warning text-warning quotation-status-badge">Sent</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions2" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions2">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-003</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-3.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Michael Brown</h6>
                              <small class="text-muted">michael@startup.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$4,999.00</span></td>
                        <td><span class="badge bg-light-primary text-primary quotation-status-badge">Draft</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions3" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions3">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-004</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-4.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Emily Davis</h6>
                              <small class="text-muted">emily@agency.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$899.00</span></td>
                        <td><span class="badge bg-light-success text-success quotation-status-badge">Accepted</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions4" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions4">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-005</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-5.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Robert Wilson</h6>
                              <small class="text-muted">robert@enterprise.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$3,599.00</span></td>
                        <td><span class="badge bg-light-danger text-danger quotation-status-badge">Declined</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions5" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions5">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-006</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-6.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Jennifer Lee</h6>
                              <small class="text-muted">jennifer@corp.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$1,799.00</span></td>
                        <td><span class="badge bg-light-warning text-warning quotation-status-badge">Sent</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions6" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions6">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-007</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-7.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">David Miller</h6>
                              <small class="text-muted">david@tech.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$2,299.00</span></td>
                        <td><span class="badge bg-light-danger text-danger quotation-status-badge">Expired</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions7" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions7">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                        <td><span class="badge bg-light-primary text-primary">#QTN-008</span></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img src="assets/images/profile/user-8.jpg" alt="user" class="rounded-circle me-2" width="32" height="32">
                            <div>
                              <h6 class="mb-0">Amanda Taylor</h6>
                              <small class="text-muted">amanda@company.com</small>
                            </div>
                          </div>
                        </td>
                        <td><span class="quotation-amount">$5,999.00</span></td>
                        <td><span class="badge bg-light-primary text-primary quotation-status-badge">Draft</span></td>
                        <td>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="quotationActions8" data-bs-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quotationActions8">
                              <li><a class="dropdown-item" href="#"><i class="ti ti-eye me-2"></i>View</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Edit</a></li>
                              <li><a class="dropdown-item" href="#"><i class="ti ti-file-text me-2"></i>Convert to Invoice</a></li>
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
                  <option>Mark as Sent</option>
                  <option>Mark as Accepted</option>
                  <option>Mark as Declined</option>
                  <option>Convert to Invoice</option>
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
      
      <!-- Create Quotation Modal -->
      <div class="modal fade" id="createQuotationModal" tabindex="-1" aria-labelledby="createQuotationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createQuotationModalLabel">Add New Quotation</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="quotationCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="quotationCustomer">
                        <option selected>Select customer</option>
                        <option value="1">John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="quotationService" class="form-label">Service Type</label>
                      <select class="form-select" id="quotationService">
                        <option selected>Select service</option>
                        <option value="web">Web Development</option>
                        <option value="mobile">Mobile App</option>
                        <option value="design">Design</option>
                        <option value="consulting">Consulting</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="quotationStatus" class="form-label">Status</label>
                      <select class="form-select" id="quotationStatus">
                        <option value="draft" selected>Draft</option>
                        <option value="sent">Sent</option>
                        <option value="accepted">Accepted</option>
                        <option value="declined">Declined</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="quotationAmount" class="form-label">Amount ($)</label>
                      <input type="number" class="form-control" id="quotationAmount" placeholder="Enter amount" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                      <label for="quotationDate" class="form-label">Quotation Date</label>
                      <input type="date" class="form-control" id="quotationDate">
                    </div>
                    <div class="mb-3">
                      <label for="quotationExpiry" class="form-label">Expiry Date</label>
                      <input type="date" class="form-control" id="quotationExpiry">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="quotationDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="quotationDescription" rows="3" placeholder="Enter quotation description"></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary">Add Quotation</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Quotation Modal -->
      <div class="modal fade" id="editQuotationModal" tabindex="-1" aria-labelledby="editQuotationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editQuotationModalLabel">Edit Quotation</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editQuotationCustomer" class="form-label">Customer</label>
                      <select class="form-select" id="editQuotationCustomer">
                        <option value="1" selected>John Smith</option>
                        <option value="2">Sarah Johnson</option>
                        <option value="3">Michael Brown</option>
                        <option value="4">Emily Davis</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editQuotationService" class="form-label">Service Type</label>
                      <select class="form-select" id="editQuotationService">
                        <option value="web" selected>Web Development</option>
                        <option value="mobile">Mobile App</option>
                        <option value="design">Design</option>
                        <option value="consulting">Consulting</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label for="editQuotationStatus" class="form-label">Status</label>
                      <select class="form-select" id="editQuotationStatus">
                        <option value="draft">Draft</option>
                        <option value="sent">Sent</option>
                        <option value="accepted" selected>Accepted</option>
                        <option value="declined">Declined</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="editQuotationAmount" class="form-label">Amount ($)</label>
                      <input type="number" class="form-control" id="editQuotationAmount" value="2499.00" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                      <label for="editQuotationDate" class="form-label">Quotation Date</label>
                      <input type="date" class="form-control" id="editQuotationDate" value="2025-01-10">
                    </div>
                    <div class="mb-3">
                      <label for="editQuotationExpiry" class="form-label">Expiry Date</label>
                      <input type="date" class="form-control" id="editQuotationExpiry" value="2025-02-10">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="editQuotationDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="editQuotationDescription" rows="3">Web development services for e-commerce platform with responsive design and payment integration.</textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success">Update Quotation</button>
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
     $('#quotationsTable').DataTable({
       "pageLength": 10,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "columnDefs": [
         { "orderable": false, "targets": [0, 5] }
       ],
       "language": {
         "search": "Search quotations:",
         "lengthMenu": "Show _MENU_ quotations per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ quotations",
         "infoEmpty": "Showing 0 to 0 of 0 quotations",
         "infoFiltered": "(filtered from _MAX_ total quotations)",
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
       $('#quotationsTable tbody input[type="checkbox"]').prop('checked', checked);
     });
     
     // Individual checkbox click
     $('#quotationsTable tbody input[type="checkbox"]').click(function() {
       if (!$(this).prop('checked')) {
         $('#selectAll').prop('checked', false);
       }
     });
     
     // Filter functionality
     $('#statusFilter, #customerFilter, #serviceFilter').change(function() {
       // In a real implementation, this would filter the table
       // For now, just showing the functionality
       var status = $('#statusFilter').val();
       var customer = $('#customerFilter').val();
       var service = $('#serviceFilter').val();
       
       console.log('Filtering by: Status=' + status + ', Customer=' + customer + ', Service=' + service);
     });
     
     $('#applyFilter').click(function() {
       // Apply filters
       var status = $('#statusFilter').val();
       var customer = $('#customerFilter').val();
       var service = $('#serviceFilter').val();
       
       console.log('Applying filters: Status=' + status + ', Customer=' + customer + ', Service=' + service);
     });
     
     $('#resetFilter').click(function() {
       $('#statusFilter').val('');
       $('#customerFilter').val('');
       $('#serviceFilter').val('');
       
       // Reset the table filters
       console.log('Filters reset');
     });
   });
 </script>
</body>

</html>