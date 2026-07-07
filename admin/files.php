<?php
require_once 'components/auth_check.php';

if (!hasPermission('files.view')) {
    header('Location: index.php');
    exit;
}

$can_create = hasPermission('files.create');
$can_delete = hasPermission('files.delete');
$can_edit = hasPermission('files.edit');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Files Management</title>
  <?php include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <!-- Select2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  
  <style>
    :root {
      --glass-bg: rgba(255, 255, 255, 0.7);
      --glass-border: rgba(255, 255, 255, 0.4);
      --premium-blue: #0061ff;
      --premium-indigo: #6033ff;
    }

    body {
      background-color: #f4f7fe;
    }

    .glass-card {
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
      border-radius: 16px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    }

    .page-header {
      background: linear-gradient(135deg, var(--premium-blue), var(--premium-indigo));
      border-radius: 16px;
      padding: 2rem;
      color: white;
      margin-bottom: 2rem;
      box-shadow: 0 10px 20px rgba(0, 97, 255, 0.15);
    }

    .table th {
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.05em;
      color: #718096;
      border-top: none;
    }

    .file-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      font-size: 1.25rem;
      margin-right: 12px;
    }

    .bg-light-primary-soft { background: rgba(0, 97, 255, 0.1); color: var(--premium-blue); }
    .bg-light-success-soft { background: rgba(72, 187, 120, 0.1); color: #48bb78; }
    .bg-light-danger-soft { background: rgba(245, 101, 101, 0.1); color: #f56565; }
    .bg-light-warning-soft { background: rgba(237, 137, 54, 0.1); color: #ed8936; }
    .bg-light-info-soft { background: rgba(66, 153, 225, 0.1); color: #4299e1; }

    .btn-premium {
      background: linear-gradient(135deg, var(--premium-blue), var(--premium-indigo));
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.6rem 1.5rem;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .btn-premium:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 97, 255, 0.3);
      color: white;
    }

    .file-preview-card {
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 10px;
      transition: all 0.2s ease;
      position: relative;
    }

    .file-preview-card:hover {
      border-color: var(--premium-blue);
      background: rgba(0, 97, 255, 0.02);
    }

    .remove-file {
      position: absolute;
      top: -5px;
      right: -5px;
      width: 20px;
      height: 20px;
      background: #f56565;
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      cursor: pointer;
      border: 2px solid white;
    }

    .select2-container--bootstrap-5 .select2-selection {
      border-radius: 10px;
      border: 1px solid #e2e8f0;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: var(--premium-blue) !important;
      color: white !important;
      border: none !important;
      border-radius: 8px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #edf2f7 !important;
      border: none !important;
      border-radius: 8px !important;
    }

    .badge-soft {
      padding: 5px 12px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.7rem;
      text-transform: uppercase;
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
        
        <!-- Premium Page Header -->
        <div class="page-header animate__animated animate__fadeIn">
          <div class="row align-items-center">
            <div class="col-md-8">
              <h2 class="fw-bold text-white mb-1">Files Hub</h2>
              <p class="text-white-50 mb-0">Central repository for project assets, documents, and resources.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
              <div class="btn-group me-2 d-none" id="bulkActions">
                <button type="button" class="btn btn-outline-danger dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                  Bulk Actions <span class="badge bg-danger ms-1" id="selectedCount">0</span>
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="bulkDelete()"><i class="ti ti-trash me-2"></i>Delete Selected</a></li>
                </ul>
              </div>
              <?php if ($can_create): ?>
              <button class="btn btn-premium" onclick="openAddModal()">
                <i class="ti ti-cloud-upload me-2"></i> Upload Assets
              </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        
        <!-- Filters Card -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="card glass-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-3">
                    <label class="form-label fw-bold small text-muted">Filter by Type</label>
                    <select class="form-select select2-icons" id="typeFilter">
                      <option value="">All Categories</option>
                      <option value="Document" data-icon="ti ti-file-text">Documents</option>
                      <option value="Image" data-icon="ti ti-photo">Images</option>
                      <option value="Video" data-icon="ti ti-video">Videos</option>
                      <option value="Audio" data-icon="ti ti-headset">Audio</option>
                      <option value="Archive" data-icon="ti ti-file-zip">Archives</option>
                      <option value="Other" data-icon="ti ti-file">Others</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">Filter by Project</label>
                    <select class="form-select select2" id="projectFilter">
                      <option value="">All Projects</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">Filter by Owner</label>
                    <select class="form-select select2" id="ownerFilter">
                      <option value="">All Owners</option>
                    </select>
                  </div>
                  <div class="col-md-1 d-flex align-items-end">
                    <button class="btn btn-light w-100" id="resetFilter" title="Reset Filters">
                      <i class="ti ti-refresh"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Data Table Card -->
        <div class="row">
          <div class="col-12">
            <div class="card glass-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
              <div class="card-body">
                  <div class="header-actions">
                    <button class="btn btn-light-danger btn-sm rounded-pill shadow-sm d-none me-2 animate__animated animate__fadeIn" id="bulkDelete">
                        <i class="ti ti-trash-x me-1"></i>Bulk Delete (<span id="selectedCount">0</span>)
                    </button>
                    <button class="btn btn-light-secondary btn-sm rounded-pill shadow-sm me-2" id="resetFilter">
                        <i class="ti ti-rotate me-1"></i>Reset
                    </button>
                    <?php if ($can_create): ?>
                    <button class="btn btn-primary btn-sm rounded-pill shadow-sm px-3" onclick="openAddModal()">
                        <i class="ti ti-upload me-1"></i>Upload Assets
                    </button>
                    <?php endif; ?>
                </div>
              </div>
              
              <div class="table-responsive">
                <table id="filesTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th width="30">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                          </div>
                        </th>
                        <th>File Identity</th>
                        <th>Linked Project</th>
                        <th>Size</th>
                        <th>Category</th>
                        <th width="80" class="text-end">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Populated via AJAX -->
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        
      </div>
      
      <!-- Upload Modal -->
      <div class="modal fade" id="uploadFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content glass-card border-0">
            <div class="modal-header border-0 pb-0">
              <h5 class="modal-title fw-bold"><i class="ti ti-cloud-upload me-2 text-primary"></i>Upload New Assets</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
              <form id="uploadForm">
                <div class="row g-4">
                  <div class="col-md-12">
                    <div class="upload-area border-2 border-dashed rounded-3 p-5 text-center bg-light" id="dropArea" style="cursor: pointer; border-color: #cbd5e0;">
                      <i class="ti ti-upload fs-1 text-primary mb-3"></i>
                      <h6 class="fw-bold">Click or drag files to upload</h6>
                      <p class="text-muted small">Supports documents, images, videos, and more (Max 100MB per file)</p>
                      <input type="file" id="fileInput" multiple style="position: absolute; opacity: 0; pointer-events: none;">
                    </div>
                    <div id="filePreviewContainer" class="mt-4 row g-3"></div>
                  </div>
                  
                  <div class="col-md-6">
                    <label class="form-label fw-bold small">Link to Project</label>
                    <select class="form-select select2" id="uploadProject">
                      <option value="">General (No Project)</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold small">Assign Owner</label>
                    <select class="form-select select2" id="uploadOwner">
                      <option value="">System Default</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold small">File Category</label>
                    <select class="form-select select2-icons" id="uploadType">
                      <option value="Document" data-icon="ti ti-file-text" selected>Document</option>
                      <option value="Image" data-icon="ti ti-photo">Image</option>
                      <option value="Video" data-icon="ti ti-video">Video</option>
                      <option value="Audio" data-icon="ti ti-headset">Audio</option>
                      <option value="Archive" data-icon="ti ti-file-zip">Archive</option>
                      <option value="Other" data-icon="ti ti-file">Other</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold small">Description</label>
                    <textarea class="form-control" id="fileDescription" rows="1" placeholder="Optional notes..."></textarea>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light-danger px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary px-4" id="startUpload">
                    <i class="ti ti-upload me-1"></i><span class="upload-text">Start Uploading</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Edit Modal -->
      <div class="modal fade" id="editFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content glass-card border-0">
            <div class="modal-header border-0 pb-0">
              <h5 class="modal-title fw-bold"><i class="ti ti-edit me-2 text-success"></i>Update File Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
              <div id="editFilePreview" class="text-center mb-4 p-3 bg-light-subtle rounded-3 d-none">
                <img src="" id="editImageElement" class="img-fluid rounded shadow-sm d-none" style="max-height: 180px; object-fit: contain;">
                <div id="editFileIcon" class="d-none">
                    <i class="ti ti-file-description fs-1 text-primary"></i>
                    <p class="text-muted small mt-2 mb-0" id="editFileTypeName"></p>
                </div>
              </div>
              <form id="editForm">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label fw-bold small">Display Name</label>
                    <input type="text" class="form-control" id="editFileName">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold small">Linked Project</label>
                    <select class="form-select select2" id="editProject"></select>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold small">Owner</label>
                    <select class="form-select select2" id="editOwner"></select>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold small">Category</label>
                    <select class="form-select select2-icons" id="editType">
                      <option value="Document" data-icon="ti ti-file-text">Document</option>
                      <option value="Image" data-icon="ti ti-photo">Image</option>
                      <option value="Video" data-icon="ti ti-video">Video</option>
                      <option value="Audio" data-icon="ti ti-headset">Audio</option>
                      <option value="Archive" data-icon="ti ti-file-zip">Archive</option>
                      <option value="Other" data-icon="ti ti-file">Other</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold small">Description</label>
                    <textarea class="form-control" id="editFileDescription" rows="3"></textarea>
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light-danger px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary px-4" id="updateFileBtn">
                    <i class="ti ti-check me-1"></i>Update Record
                </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Preview Modal -->
      <div class="modal fade" id="previewFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content glass-card border-0">
            <div class="modal-header border-0 pb-0">
              <h5 class="modal-title fw-bold" id="previewModalTitle">File Preview</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center" id="previewModalContent">
              <!-- Content populated via JS -->
            </div>
            <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                <a href="" id="previewDownloadBtn" download class="btn btn-primary px-4">
                    <i class="ti ti-download me-1"></i>Download Original
                </a>
                <button type="button" class="btn btn-light-secondary px-4" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <?php include('components/footer.php'); ?>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
    const PERMISSIONS = {
        canCreate: <?php echo $can_create ? 'true' : 'false'; ?>,
        canEdit: <?php echo $can_edit ? 'true' : 'false'; ?>,
        canDelete: <?php echo $can_delete ? 'true' : 'false'; ?>
    };

    let filesTable;
    let selectedFiles = [];

    function formatIconSelect(opt) {
        if (!opt.id) return opt.text;
        var icon = $(opt.element).data('icon');
        if (!icon) return opt.text;
        return $('<span><i class="' + icon + ' me-2"></i>' + opt.text + '</span>');
    }

    $(document).ready(function() {
        // Initialize Select2 with Bootstrap 5 theme
        $('.select2').select2({ 
            theme: 'bootstrap-5',
            width: '100%', 
            dropdownParent: $('.modal:visible').length ? $('.modal:visible') : $('body') 
        });

        $('.select2-icons').select2({
            theme: 'bootstrap-5',
            width: '100%',
            templateResult: formatIconSelect,
            templateSelection: formatIconSelect,
            escapeMarkup: function(m) { return m; },
            dropdownParent: $('.modal:visible').length ? $('.modal:visible') : $('body')
        });

        // Initialize DataTables
        filesTable = $('#filesTable').DataTable({
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "order": [[1, "desc"]],
            "columnDefs": [
                { "orderable": false, "targets": [0, 5] }
            ],
            "language": {
                "search": "",
                "searchPlaceholder": "Search files...",
                "lengthMenu": "_MENU_",
                "paginate": {
                    "previous": '<i class="ti ti-chevron-left"></i>',
                    "next": '<i class="ti ti-chevron-right"></i>'
                }
            },
            "ajax": {
                "url": "actions/admin_actions.php",
                "type": "POST",
                "data": { action: 'get_all_files' }
            },
            "columns": [
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `<div class="form-check"><input class="form-check-input row-checkbox" type="checkbox" value="${row.id}"></div>`;
                    }
                },
                {
                    "data": "original_name",
                    "render": function(data, type, row) {
                        let icon = 'ti-file text-secondary';
                        let bg = 'bg-light-secondary-soft';
                        
                        if (row.file_type === 'Document') { icon = 'ti-file-description'; bg = 'bg-light-primary-soft'; }
                        else if (row.file_type === 'Image') { icon = 'ti-photo'; bg = 'bg-light-success-soft'; }
                        else if (row.file_type === 'Video') { icon = 'ti-video'; bg = 'bg-light-danger-soft'; }
                        else if (row.file_type === 'Audio') { icon = 'ti-headset'; bg = 'bg-light-warning-soft'; }
                        else if (row.file_type === 'Archive') { icon = 'ti-file-zip'; bg = 'bg-light-info-soft'; }

                        return `
                        <div class="d-flex align-items-center">
                            <div class="file-icon ${bg}">
                                <i class="ti ${icon}"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold"><a href="../${row.file_path}" target="_blank" class="text-dark text-decoration-none">${data}</a></h6>
                                <small class="text-muted" style="font-size: 0.7rem;">UPLOADED BY: ${row.first_name || 'System'}</small>
                            </div>
                        </div>`;
                    }
                },
                {
                    "data": "project_name",
                    "render": function(data) { 
                        return data ? `<span class="fw-semibold text-primary"><i class="ti ti-hash me-1"></i>${data}</span>` : '<span class="text-muted small">General</span>'; 
                    }
                },
                {
                    "data": "file_size",
                    "render": function(data) { 
                        let size = parseInt(data);
                        if (size < 1024) return size + ' B';
                        else if (size < 1048576) return (size / 1024).toFixed(1) + ' KB';
                        else return (size / 1048576).toFixed(1) + ' MB';
                    }
                },
                {
                    "data": "file_type",
                    "render": function(data) {
                        let color = 'secondary';
                        if (data === 'Document') color = 'primary';
                        else if (data === 'Image') color = 'success';
                        else if (data === 'Video') color = 'danger';
                        else if (data === 'Audio') color = 'warning';
                        else if (data === 'Archive') color = 'info';
                        
                        return `<span class="badge badge-soft bg-light-${color}-soft text-${color}">${data}</span>`;
                    }
                },
                {
                    "data": "id",
                    "render": function(data, type, row) {
                        return `
                        <div class="dropdown">
                            <button class="btn btn-action dropdown-toggle shadow-sm mx-auto" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-settings fs-5"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 modern-dropdown">
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="previewFile(${data})"><i class="ti ti-eye me-2 text-info"></i>Preview</a></li>
                                <li><a class="dropdown-item" href="../${row.file_path}" download="${row.original_name}"><i class="ti ti-download me-2"></i>Download</a></li>
                                ${PERMISSIONS.canEdit ? `<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="javascript:void(0)" onclick="openEditModal(${data})"><i class="ti ti-edit me-2 text-primary"></i>Edit Details</a></li>` : ''}
                                ${PERMISSIONS.canDelete ? `<li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteFile(${data})"><i class="ti ti-trash me-2"></i>Remove</a></li>` : ''}
                            </ul>
                        </div>`;
                    }
                }
            ]
        });

        // Search styling
        $('.dataTables_filter input').addClass('form-control border-0 bg-light-secondary-soft px-3 py-2 rounded-pill');

        // Custom filtering logic
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex, rowData) {
            let filterType = $('#typeFilter').val();
            let filterProject = $('#projectFilter').val();
            let filterOwner = $('#ownerFilter').val();

            if (filterType && rowData.file_type !== filterType) return false;
            if (filterProject && rowData.project_id != filterProject) return false;
            if (filterOwner && rowData.owner_id != filterOwner) return false;

            return true;
        });

        $('#typeFilter, #projectFilter, #ownerFilter').on('change', function() {
            filesTable.draw();
        });

        $('#resetFilter').click(function() {
            $('#typeFilter').val('').trigger('change');
            $('#projectFilter').val('').trigger('change');
            $('#ownerFilter').val('').trigger('change');
        });

        // File Input Trigger
        $('#dropArea').on('click', function(e) {
            if (e.target.id !== 'fileInput') {
                $('#fileInput').trigger('click');
            }
        });

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            $('#dropArea').on(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            $('#dropArea').on(eventName, function() {
                $(this).addClass('bg-primary-subtle border-primary');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            $('#dropArea').on(eventName, function() {
                $(this).removeClass('bg-primary-subtle border-primary');
            });
        });

        // Handle dropped files
        $('#dropArea').on('drop', function(e) {
            const dt = e.originalEvent.dataTransfer;
            const files = dt.files;
            handleFileSelect({ target: { files: files } });
        });

        $('#fileInput').on('change', handleFileSelect);

        $('#startUpload').click(handleUpload);

        $('#updateFileBtn').click(handleUpdate);

        $('#previewFileModal').on('hidden.bs.modal', function () {
            $('#previewModalContent').empty();
        });

        loadOptions();
    });

    function loadOptions() {
        $.post('actions/admin_actions.php', { action: 'get_file_options' }, function(res) {
            if (res.success) {
                let pOpts = '<option value="">All Projects</option>';
                res.projects.forEach(p => pOpts += `<option value="${p.id}">${p.name}</option>`);
                $('#projectFilter').html(pOpts);
                
                let pOptsAdd = '<option value="">General (No Project)</option>';
                res.projects.forEach(p => pOptsAdd += `<option value="${p.id}">${p.name}</option>`);
                $('#uploadProject, #editProject').html(pOptsAdd);

                let oOpts = '<option value="">All Owners</option>';
                res.users.forEach(u => oOpts += `<option value="${u.id}">${u.first_name} ${u.last_name}</option>`);
                $('#ownerFilter').html(oOpts);

                let oOptsAdd = '<option value="">System Default</option>';
                res.users.forEach(u => oOptsAdd += `<option value="${u.id}">${u.first_name} ${u.last_name}</option>`);
                $('#uploadOwner, #editOwner').html(oOptsAdd);
            }
        }, 'json');
    }

    function detectCategory(file) {
        const type = file.type;
        const name = file.name.toLowerCase();
        
        if (type.startsWith('image/')) return 'Image';
        if (type.startsWith('video/')) return 'Video';
        if (type.startsWith('audio/')) return 'Audio';
        
        const docs = ['.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt', '.csv'];
        if (docs.some(ext => name.endsWith(ext)) || type.includes('pdf') || type.includes('word') || type.includes('excel')) return 'Document';
        
        const archives = ['.zip', '.rar', '.7z', '.tar', '.gz'];
        if (archives.some(ext => name.endsWith(ext)) || type.includes('zip') || type.includes('compressed')) return 'Archive';
        
        return 'Other';
    }

    function handleFileSelect(e) {
        const files = e.target.files;
        const container = $('#filePreviewContainer');
        
        selectedFiles = Array.from(files);
        container.empty();

        if (selectedFiles.length > 0) {
            const category = detectCategory(selectedFiles[0]);
            $('#uploadType').val(category).trigger('change');
        }

        selectedFiles.forEach((file, index) => {
            const isImage = file.type.startsWith('image/');
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const preview = isImage ? e.target.result : '';
                let icon = 'ti-file-description';
                if (file.type.includes('video')) icon = 'ti-video';
                else if (file.type.includes('audio')) icon = 'ti-headset';
                else if (file.type.includes('zip') || file.type.includes('rar')) icon = 'ti-file-zip';

                const html = `
                    <div class="col-md-4 col-sm-6 animate__animated animate__zoomIn" id="preview-${index}">
                        <div class="file-preview-card h-100">
                            <div class="remove-file" onclick="removeSelectedFile(${index})"><i class="ti ti-x"></i></div>
                            <div class="p-2 text-center">
                                <div class="preview-thumb mb-2 bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px; overflow: hidden;">
                                    ${isImage ? `<img src="${preview}" class="img-fluid" style="height: 100%; width: 100%; object-fit: cover;">` : `<i class="ti ${icon} fs-1 text-primary"></i>`}
                                </div>
                                <div class="fw-bold small text-truncate px-1" title="${file.name}">${file.name}</div>
                                <div class="text-muted" style="font-size: 0.65rem;">${(file.size / 1024).toFixed(1)} KB</div>
                            </div>
                        </div>
                    </div>`;
                container.append(html);
            }
            reader.readAsDataURL(file);
        });
    }

    function removeSelectedFile(index) {
        selectedFiles.splice(index, 1);
        $(`#preview-${index}`).addClass('animate__zoomOut').fadeOut(() => {
            $(`#preview-${index}`).remove();
        });
        if (selectedFiles.length === 0) {
            $('#fileInput').val('');
        }
    }

    function openAddModal() {
        $('#uploadForm')[0].reset();
        $('#filePreviewContainer').empty();
        selectedFiles = [];
        $('#uploadProject').val('').trigger('change');
        $('#uploadOwner').val('').trigger('change');
        $('#uploadType').val('Document').trigger('change');
        $('#uploadFileModal').modal('show');
    }

    function handleUpload() {
        if (selectedFiles.length === 0) {
            Swal.fire('Selection Required', 'Please choose at least one file to upload.', 'warning');
            return;
        }

        const btn = $('#startUpload');
        const text = btn.find('.upload-text');
        const spinner = btn.find('.spinner-border');

        let fd = new FormData();
        fd.append('action', 'upload_file');
        selectedFiles.forEach(file => fd.append('files[]', file));
        fd.append('project_id', $('#uploadProject').val());
        fd.append('owner_id', $('#uploadOwner').val());
        fd.append('type', $('#uploadType').val());
        fd.append('description', $('#fileDescription').val());

        btn.prop('disabled', true);
        text.addClass('d-none');
        spinner.removeClass('d-none');

        $.ajax({
            url: 'actions/admin_actions.php',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Upload Successful',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#uploadFileModal').modal('hide');
                    filesTable.ajax.reload();
                } else {
                    Swal.fire('Upload Failed', res.message || 'Server error occurred', 'error');
                }
            },
            error: () => Swal.fire('Error', 'Could not connect to server', 'error'),
            complete: () => {
                btn.prop('disabled', false);
                text.removeClass('d-none');
                spinner.addClass('d-none');
            }
        });
    }

    function openEditModal(id) {
        $.post('actions/admin_actions.php', { action: 'get_file', id: id }, function(res) {
            if (res.success) {
                let f = res.file;
                $('#editFileModal').data('id', id);
                $('#editFileName').val(f.original_name);
                $('#editProject').val(f.project_id || '').trigger('change');
                $('#editOwner').val(f.owner_id || '').trigger('change');
                $('#editType').val(f.file_type).trigger('change');
                $('#editFileDescription').val(f.description);

                // Preview Logic
                const previewContainer = $('#editFilePreview');
                const imageEl = $('#editImageElement');
                const iconEl = $('#editFileIcon');
                
                previewContainer.removeClass('d-none animate__animated animate__fadeIn');
                void previewContainer[0].offsetWidth; // trigger reflow
                previewContainer.addClass('animate__animated animate__fadeIn');

                if (f.file_type === 'Image') {
                    imageEl.attr('src', '../' + f.file_path).removeClass('d-none');
                    iconEl.addClass('d-none');
                } else {
                    imageEl.addClass('d-none');
                    iconEl.removeClass('d-none');
                    
                    let icon = 'ti-file-description';
                    if (f.file_type === 'Video') icon = 'ti-video';
                    else if (f.file_type === 'Audio') icon = 'ti-headset';
                    else if (f.file_type === 'Archive') icon = 'ti-file-zip';
                    
                    iconEl.find('i').attr('class', 'ti ' + icon + ' fs-1 text-primary');
                    $('#editFileTypeName').text(f.file_type + ' Asset');
                }

                $('#editFileModal').modal('show');
            } else {
                Swal.fire('Not Found', res.message || 'File record missing', 'error');
            }
        }, 'json');
    }

    function handleUpdate() {
        const id = $('#editFileModal').data('id');
        const data = {
            action: 'update_file',
            id: id,
            name: $('#editFileName').val(),
            project_id: $('#editProject').val(),
            owner_id: $('#editOwner').val(),
            type: $('#editType').val(),
            description: $('#editFileDescription').val()
        };

        if (!data.name) {
            Swal.fire('Required', 'Display name cannot be empty', 'warning');
            return;
        }

        $.post('actions/admin_actions.php', data, function(res) {
            if (res.success) {
                Swal.fire('Updated', res.message, 'success');
                $('#editFileModal').modal('hide');
                filesTable.ajax.reload(null, false);
            } else {
                Swal.fire('Error', res.message || 'Update failed', 'error');
            }
        }, 'json');
    }

    function deleteFile(id) {
        Swal.fire({
            title: 'Delete Asset?',
            text: "This action will permanently remove the file from storage.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f56565',
            confirmButtonText: 'Yes, delete it'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('actions/admin_actions.php', { action: 'delete_file', id: id }, function(res) {
                    if (res.success) {
                        Swal.fire('Removed', res.message, 'success');
                        filesTable.ajax.reload(null, false);
                    } else {
                        Swal.fire('Failed', res.message || 'Deletion failed', 'error');
                    }
                }, 'json');
            }
        });
    }

    $('#selectAll').change(function() {
        $('.row-checkbox').prop('checked', $(this).prop('checked'));
        updateBulkActions();
    });

    $(document).on('change', '.row-checkbox', function() {
        updateBulkActions();
    });

    function updateBulkActions() {
        let selectedCount = $('.row-checkbox:checked').length;
        if (selectedCount > 0) {
            $('#bulkActions').removeClass('d-none').addClass('animate__animated animate__fadeInRight');
            $('#selectedCount').text(selectedCount);
        } else {
            $('#bulkActions').addClass('d-none');
            $('#selectAll').prop('checked', false);
        }
    }

    function previewFile(id) {
        $.post('actions/admin_actions.php', { action: 'get_file', id: id }, function(res) {
            if (res.success) {
                const f = res.file;
                $('#previewModalTitle').text(f.original_name);
                $('#previewDownloadBtn').attr('href', '../' + f.file_path).attr('download', f.original_name);
                
                const container = $('#previewModalContent');
                container.empty();
                
                let content = '';
                const path = '../' + f.file_path;
                
                if (f.file_type === 'Image') {
                    content = `<img src="${path}" class="img-fluid rounded shadow-sm animate__animated animate__zoomIn" style="max-height: 500px;">`;
                } else if (f.file_type === 'Video') {
                    content = `<video controls class="w-100 rounded shadow-sm animate__animated animate__fadeIn" style="max-height: 500px;"><source src="${path}" type="video/mp4">Your browser does not support the video tag.</video>`;
                } else if (f.file_path.toLowerCase().endsWith('.pdf')) {
                    content = `<embed src="${path}" type="application/pdf" width="100%" height="500px" class="rounded shadow-sm animate__animated animate__fadeIn">`;
                } else {
                    let icon = 'ti-file-description';
                    if (f.file_type === 'Audio') icon = 'ti-headset';
                    else if (f.file_type === 'Archive') icon = 'ti-file-zip';
                    
                    content = `
                        <div class="py-5 animate__animated animate__fadeIn">
                            <i class="ti ${icon} text-primary" style="font-size: 5rem;"></i>
                            <h5 class="mt-3">No preview available for this file type</h5>
                            <p class="text-muted">Please download the file to view its contents.</p>
                        </div>`;
                }
                
                container.html(content);
                $('#previewFileModal').modal('show');
            }
        }, 'json');
    }

    function bulkDelete() {
        let ids = [];
        $('.row-checkbox:checked').each(function() {
            ids.push($(this).val());
        });

        if (ids.length === 0) return;

        Swal.fire({
            title: `Delete ${ids.length} Assets?`,
            text: "This action will permanently remove all selected files from storage.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f56565',
            confirmButtonText: 'Yes, delete all'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('actions/admin_actions.php', { action: 'bulk_delete_files', ids: ids }, function(res) {
                    if (res.success) {
                        Swal.fire('Removed', res.message, 'success');
                        filesTable.ajax.reload(null, false);
                        $('#bulkActions').addClass('d-none');
                        $('#selectAll').prop('checked', false);
                    } else {
                        Swal.fire('Failed', res.message || 'Bulk deletion failed', 'error');
                    }
                }, 'json');
            }
        });
    }
  </script>
</body>
</html>