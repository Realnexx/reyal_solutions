<?php 
require_once 'components/auth_check.php'; 
if (!hasPermission('media.view')) {
    header("Location: dashboard.php"); // or restricted.php
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Media Library</title>
<?php include('components/links.php'); ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    .media-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border: 1px solid rgba(0,0,0,0.05);
      border-radius: 12px;
      overflow: hidden;
      background: #fff;
    }
    
    .media-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }
    
    .media-thumb {
      height: 180px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f8f9fa;
      position: relative;
    }
    
    .media-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .media-card:hover .media-thumb img {
      transform: scale(1.05);
    }
    
    .media-thumb i {
      font-size: 3.5rem;
    }
    
    .media-type-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      width: 32px;
      height: 32px;
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(4px);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--bs-primary);
      z-index: 2;
    }

    .media-card .btn-action {
      padding: 6px 10px;
    }

    /* Premium Modal Buttons */
    .btn-copy-url {
      background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%) !important;
      color: #fff !important;
      border: none !important;
      box-shadow: 0 4px 10px rgba(124, 58, 237, 0.25) !important;
      font-weight: 600;
      border-radius: 12px;
      padding: 10px 24px;
      transition: all 0.3s ease;
    }
    .btn-copy-url:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 15px rgba(124, 58, 237, 0.4) !important;
    }

    .btn-delete-modal {
      background: linear-gradient(135deg, #ef4444 0%, #f87171 100%) !important;
      color: #fff !important;
      border: none !important;
      box-shadow: 0 4px 10px rgba(239, 68, 68, 0.25) !important;
      font-weight: 600;
      border-radius: 12px;
      padding: 10px 24px;
      transition: all 0.3s ease;
    }
    .btn-delete-modal:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 15px rgba(239, 68, 68, 0.4) !important;
    }

    .media-info {
      padding: 12px;
    }
    
    .media-actions {
      padding: 0 1rem 1rem;
    }
    
    .media-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .upload-area {
      border: 2px dashed #e0e6ed;
      border-radius: 16px;
      padding: 3rem 2rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      background: #fbfcfe;
    }
    
    .upload-area:hover {
      border-color: var(--bs-primary);
      background-color: #f5f8ff;
    }
    
    .upload-icon {
      font-size: 4rem;
      margin-bottom: 1.5rem;
    }
    
    .file-size {
      font-size: 0.75rem;
      font-weight: 600;
      color: #94a3b8;
      background: #f1f5f9;
      padding: 2px 8px;
      border-radius: 4px;
    }
    
    .file-date {
      font-size: 0.75rem;
      color: #94a3b8;
    }

    #mediaTable {
      display: none !important;
    }
    
    .media-search {
      position: relative;
    }
    
    .media-search .form-control {
      padding-left: 45px;
      height: 45px;
      border-radius: 10px;
      border: 1px solid #e0e6ed;
    }
    
    .search-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      font-size: 1.2rem;
      z-index: 5;
    }

    /* Modern Pagination */
    .pagination .page-link {
      border: none;
      border-radius: 8px !important;
      margin: 0 3px;
      color: #5d6778;
      font-weight: 500;
      padding: 8px 16px;
      transition: all 0.3s ease;
    }

    .pagination .page-item.active .page-link {
      background: linear-gradient(135deg, #5d87ff 0%, #34C3FF 100%);
      box-shadow: 0 4px 10px rgba(93, 135, 255, 0.25);
    }

    .pagination .page-item.disabled .page-link {
      background: transparent;
      opacity: 0.5;
    }

    .bg-light-primary {
      background-color: #f0f7ff !important;
    }
    
    .text-primary {
      color: #0d6efd !important;
    }

    .btn-light {
      background: #f8f9fa;
      border: none;
      transition: all 0.2s;
    }

    .btn-light:hover {
      background: #e9ecef;
    }

    /* File Preview Styles */
    .preview-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
      gap: 10px;
      margin-top: 15px;
    }
    
    .preview-item {
      position: relative;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid #e0e6ed;
      aspect-ratio: 1/1;
    }
    
    .preview-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .preview-item .preview-remove {
      position: absolute;
      top: 5px;
      right: 5px;
      background: rgba(255,255,255,0.8);
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 10px;
      z-index: 2;
    }

    .preview-item .file-icon {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: #f8f9fa;
      font-size: 2rem;
    }

    .preview-item .file-name {
      font-size: 0.6rem;
      text-align: center;
      padding: 2px;
      width: 100%;
      position: absolute;
      bottom: 0;
      background: rgba(255,255,255,0.8);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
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
                    <h3 class="card-title mb-0">Media Library</h3>
                    <p class="text-muted mb-0">Manage your uploaded media files</p>
                  </div>
                  <?php if (hasPermission('media.create')): ?>
                  <div>
                    <button class="btn btn-action-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadMediaModal">
                      <i class="ti ti-plus me-1"></i> Upload Media
                    </button>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Media Filters and Search -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4">
                    <div class="media-search">
                      <i class="ti ti-search search-icon"></i>
                      <input type="text" class="form-control" placeholder="Search media files...">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <select class="form-select" id="filterCategory">
                      <option value="" selected>All Types</option>
                      <option value="images">Images</option>
                      <option value="documents">Documents</option>
                      <option value="videos">Videos</option>
                      <option value="audio">Audio</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <select class="form-select" id="filterDate">
                      <option value="" selected>All Dates</option>
                      <option value="week">Last 7 Days</option>
                      <option value="month">Last 30 Days</option>
                      <option value="quarter">Last 90 Days</option>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <select class="form-select" id="filterSort">
                      <option value="desc" selected>Sort by: Newest</option>
                      <option value="name_asc">Name A-Z</option>
                      <option value="name_desc">Name Z-A</option>
                      <option value="size_desc">Size: Large to Small</option>
                      <option value="size_asc">Size: Small to Large</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        

        
        <input type="file" id="fileInput" multiple style="display: none;">
        
        <!-- Media Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="mediaTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th>Data</th>
                      </tr>
                    </thead>
                  </table>
                  <!-- The grid will be injected here via DataTables DOM config -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Upload Media Modal -->
      <div class="modal fade" id="uploadMediaModal" tabindex="-1" aria-labelledby="uploadMediaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="uploadMediaModalLabel">Upload Media Files</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="upload-area mb-4" id="modalUploadArea">
                <i class="ti ti-cloud-upload upload-icon"></i>
                <h5>Drag & Drop files here</h5>
                <p class="text-muted">or click to browse from your computer</p>
                <button class="btn btn-action-lg mt-2" onclick="document.getElementById('fileInput').click()">Select Files</button>
              </div>
              
              <div class="progress mb-3" style="display: none;" id="uploadProgressBar">
                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
              </div>
              
              <div id="filePreviewContainer" class="preview-container mb-3"></div>
              
              <div class="mb-3">
                <label for="fileDescription" class="form-label">Description (Optional)</label>
                <textarea class="form-control" id="fileDescription" rows="3" placeholder="Enter a description for the files being uploaded"></textarea>
              </div>
              
              <div class="mb-3">
                <label for="fileCategory" class="form-label">Category <span class="text-danger">*</span></label>
                <select class="form-select" id="fileCategory">
                  <option value="" selected>Select a category</option>
                  <option value="images">Images</option>
                  <option value="documents">Documents</option>
                  <option value="videos">Videos</option>
                  <option value="audio">Audio</option>
                  <option value="other">Other</option>
                </select>
              </div>
              
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="makePublic">
                <label class="form-check-label" for="makePublic">
                  Make files publicly accessible
                </label>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-action-lg" id="confirmUploadBtn">Upload Files</button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- View Media Modal -->
      <div class="modal fade" id="viewMediaModal" tabindex="-1" aria-labelledby="viewMediaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="viewMediaModalLabel">View Media File</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
              <img id="modalMediaPreview" src="assets/images/media/sample-image-1.jpg" alt="Media Preview" class="img-fluid mb-3" style="max-height: 500px; object-fit: contain;">
              <h5 id="modalFileName">landscape-summer-beach.jpg</h5>
              <p class="text-muted mb-2">File Size: 2.4 MB</p>
              <p class="text-muted mb-3">Uploaded: Jan 15, 2025</p>
              <div class="d-flex justify-content-center gap-2">
                <?php if (hasPermission('media.download')): ?>
                <button class="btn btn-action-lg" id="btnDownload">
                  <i class="ti ti-download me-1"></i> Download
                </button>
                <?php endif; ?>
                <button class="btn btn-copy-url fw-semibold px-4 rounded-pill" id="btnCopyUrl">
                  <i class="ti ti-link me-1"></i> Copy URL
                </button>
                <?php if (hasPermission('media.delete')): ?>
                <button class="btn btn-delete-modal fw-semibold px-4 rounded-pill" id="btnDeleteModal">
                  <i class="ti ti-trash me-1"></i> Delete
                </button>
                <?php endif; ?>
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
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      let selectedFiles = [];

      // Initialize DataTables
      console.log("Initializing Media Table...");
      const mediaTable = $('#mediaTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
          "url": "actions/media_datatable.php",
          "type": "POST",
          "data": function(d) {
            d.category_filter = $('#filterCategory').val();
            d.date_filter = $('#filterDate').val();
            d.sort_filter = $('#filterSort').val();
            console.log("DataTable Request Data:", d);
          },
          "dataSrc": function(json) {
            console.log("DataTable Response received:", json);
            return (json && json.aaData) ? json.aaData : [];
          },
          "error": function(xhr, error, thrown) {
            console.error("DataTable AJAX Error:", error, thrown);
            console.log("Response Text:", xhr.responseText);
          }
        },
        "columns": [
          { "data": "name" },
          { "data": "category", "visible": false },
          { "data": "size", "visible": false },
          { "data": "date", "visible": false },
          { "data": "uploader", "visible": false },
          { "data": "actions", "visible": false }
        ],
        "order": [[3, "desc"]],
        "dom": "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'media-grid-placeholder'>" +
               "<'row mt-4'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        "language": {
          "search": "",
          "searchPlaceholder": "Search media...",
          "lengthMenu": "_MENU_ per page",
          "paginate": {
            "previous": "<i class='ti ti-chevron-left'></i>",
            "next": "<i class='ti ti-chevron-right'></i>"
          }
        },
        "pageLength": 12,
        "drawCallback": function(settings) {
          console.log("DataTable Draw Callback. Settings:", settings);
          $('.dataTables_filter input').addClass('form-control shadow-none');
          
          // Ensure mediaGrid exists inside the placeholder
          if ($('#mediaGrid').length === 0) {
            $('.media-grid-placeholder').append('<div id="mediaGrid" class="media-grid mt-3"></div>');
          }
          
          const api = this.api();
          const rows = api.rows({page:'current'}).data();
          renderMediaCards(rows);
        }
      });

      function renderMediaCards(data) {
        const container = $('#mediaGrid');
        container.empty();

        if (data.length === 0) {
          container.append('<div class="col-12 text-center py-5 w-100"><i class="ti ti-photo-off fs-9 text-muted opacity-25"></i><p class="text-muted mt-2">No media files found</p></div>');
          return;
        }

        data.each(function(file) {
          const isImage = file.raw_type && file.raw_type.startsWith('image/');
          const thumb = isImage ? 
            `<img src="${file.raw_path}" alt="${file.raw_name}" style="width: 100%; height: 160px; object-fit: cover;">` : 
            `<div class="d-flex align-items-center justify-content-center w-100 h-100 bg-light-primary text-primary" style="height: 160px;"><i class="ti ti-file-text fs-8"></i></div>`;

          const card = `
            <div class="media-card card shadow-sm h-100 mb-0">
              <div class="media-thumb position-relative overflow-hidden" style="border-radius: 12px 12px 0 0;">
                ${thumb}
                <div class="media-type-icon shadow-sm">
                  <i class="ti ${isImage ? 'ti-photo' : 'ti-file-text'}"></i>
                </div>
              </div>
              <div class="media-info p-3">
                <h6 class="mb-2 text-truncate fw-semibold" title="${file.raw_name}">${file.raw_name}</h6>
                <div class="d-flex justify-content-between align-items-center mb-2">
                   ${file.category}
                   ${file.size}
                </div>
                <div class="mb-3">
                   ${file.date}
                </div>
                <div class="mt-auto border-top pt-3">
                   ${file.actions}
                </div>
              </div>
            </div>`;
          container.append(card);
        });
      }

      // Filter change events
      $('#filterCategory, #filterDate, #filterSort').on('change', function() {
        mediaTable.ajax.reload();
      });

      // Handle File Selection
      $('#fileInput').on('change', function() {
        const files = Array.from(this.files);
        addFiles(files);
        this.value = '';
      });

      function addFiles(files) {
        files.forEach(file => {
          if (!selectedFiles.some(f => f.name === file.name && f.size === file.size)) {
            selectedFiles.push(file);
          }
        });
        renderPreviews();
        
        const detected = detectCategory(selectedFiles);
        if (detected && detected !== 'mixed') {
          $('#fileCategory').val(detected);
        } else if (detected === 'mixed') {
          $('#fileCategory').val('other');
          Swal.fire({
            title: 'Mixed File Types',
            text: 'Multiple file types detected. Defaulted to "Other" category.',
            icon: 'info',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000
          });
        }

        if (selectedFiles.length > 0) {
          $('#uploadMediaModal').modal('show');
        }
      }

      function detectCategory(files) {
        if (files.length === 0) return '';
        const types = files.map(f => {
          const type = f.type.toLowerCase();
          if (type.startsWith('image/')) return 'images';
          if (type.startsWith('video/')) return 'videos';
          if (type.startsWith('audio/')) return 'audio';
          if (type.includes('pdf') || type.includes('word') || type.includes('excel') || type.includes('powerpoint') || type.includes('officedocument') || type.includes('text/')) return 'documents';
          return 'other';
        });
        const uniqueTypes = [...new Set(types)];
        return uniqueTypes.length === 1 ? uniqueTypes[0] : 'mixed';
      }

      function renderPreviews() {
        const container = $('#filePreviewContainer');
        container.empty();
        if (selectedFiles.length === 0) { container.hide(); return; }
        container.show();
        selectedFiles.forEach((file, index) => {
          const item = $(`
            <div class="preview-item" title="${file.name}">
              <div class="preview-remove" data-index="${index}"><i class="ti ti-x"></i></div>
              <div class="file-icon"><i class="ti ${getFileIcon(file.type)}"></i></div>
              <div class="file-name">${file.name}</div>
            </div>
          `);
          if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) { item.find('.file-icon').replaceWith(`<img src="${e.target.result}" alt="${file.name}">`); }
            reader.readAsDataURL(file);
          }
          container.append(item);
        });
      }

      function getFileIcon(type) {
        if (type.includes('pdf')) return 'ti-file-description';
        if (type.includes('video')) return 'ti-video';
        if (type.includes('audio')) return 'ti-music';
        if (type.includes('zip') || type.includes('rar')) return 'ti-archive';
        return 'ti-file-text';
      }

      $(document).on('click', '.preview-remove', function(e) {
        e.stopPropagation();
        const index = $(this).data('index');
        selectedFiles.splice(index, 1);
        renderPreviews();
      });

      // Handle Upload
      $('#confirmUploadBtn').on('click', function() {
        if (selectedFiles.length === 0) {
          Swal.fire('Error', 'Please select files first', 'error');
          return;
        }
        const category = $('#fileCategory').val();
        if (!category || category === '') {
          Swal.fire('Validation Error', 'Please select a category for the files before uploading.', 'warning');
          return;
        }
        const formData = new FormData();
        formData.append('action', 'upload_media');
        formData.append('category', category);
        formData.append('description', $('#fileDescription').val());
        if ($('#makePublic').is(':checked')) formData.append('is_public', 1);
        selectedFiles.forEach(file => { formData.append('files[]', file); });
        const $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Uploading...');
        $('#uploadProgressBar').show();
        $.ajax({
          url: 'actions/media_actions.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          xhr: function() {
            const xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
              if (evt.lengthComputable) {
                const percentComplete = Math.round((evt.loaded / evt.total) * 100);
                $('#uploadProgressBar .progress-bar').css('width', percentComplete + '%').text(percentComplete + '%');
              }
            }, false);
            return xhr;
          },
          success: function(response) {
            if (response.success) {
              Swal.fire('Success', response.message, 'success');
              $('#uploadMediaModal').modal('hide');
              selectedFiles = [];
              renderPreviews();
              mediaTable.ajax.reload();
              $('#fileDescription').val('');
              $('#fileCategory').val('');
              $('#makePublic').prop('checked', false);
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          complete: function() {
            $btn.prop('disabled', false).html('Upload Files');
            $('#uploadProgressBar').hide().find('.progress-bar').css('width', '0%');
          }
        });
      });

      let currentMediaData = null;

      // View Details
      $(document).on('click', '.view-details', function() {
        const data = $(this).data();
        currentMediaData = data;
        $('#modalFileName').text(data.name);
        $('#modalMediaPreview').attr('src', data.path);
        $('#viewMediaModal .text-muted:nth-child(2)').text(`File Size: ${data.size}`);
        $('#viewMediaModal .text-muted:nth-child(3)').text(`Uploaded: ${data.date}`);
        $('#viewMediaModal').modal('show');
      });

      // Modal Actions
      $('#btnDownload').on('click', function() {
        if (!currentMediaData) return;
        const link = document.createElement('a');
        link.href = currentMediaData.path;
        link.download = currentMediaData.name;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
      });

      $('#btnCopyUrl').on('click', function() {
        if (!currentMediaData) return;
        // Construct full URL from relative path
        const relativePath = currentMediaData.path.replace('../', '');
        const fullUrl = window.location.origin + window.location.pathname.split('/admin/')[0] + '/' + relativePath;
        
        navigator.clipboard.writeText(fullUrl).then(() => {
          Swal.fire({
            title: 'Copied!',
            text: 'File URL copied to clipboard',
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
          });
        });
      });

      $('#btnDeleteModal').on('click', function() {
        if (!currentMediaData) return;
        $('#viewMediaModal').modal('hide');
        deleteMediaById(currentMediaData.id);
      });

      // Delete Media
      $(document).on('click', '.delete-media', function() {
        const id = $(this).data('id');
        deleteMediaById(id);
      });

      function deleteMediaById(id) {
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: 'actions/media_actions.php',
              type: 'POST',
              data: { action: 'delete_media', id: id },
              success: function(response) {
                if (response.success) {
                  Swal.fire('Deleted!', response.message, 'success');
                  mediaTable.ajax.reload();
                } else {
                  Swal.fire('Error', response.message, 'error');
                }
              }
            });
          }
        });
      }

      // Drag and Drop
      const modalArea = document.getElementById('modalUploadArea');
      if (modalArea) {
        modalArea.addEventListener('dragover', (e) => { e.preventDefault(); modalArea.classList.add('bg-light-primary'); });
        modalArea.addEventListener('dragleave', () => { modalArea.classList.remove('bg-light-primary'); });
        modalArea.addEventListener('drop', (e) => {
          e.preventDefault();
          modalArea.classList.remove('bg-light-primary');
          const files = e.dataTransfer.files;
          addFiles(Array.from(files));
        });
      }

      // Allow dragging files anywhere to open modal?
      window.addEventListener('dragover', (e) => { e.preventDefault(); });
      window.addEventListener('drop', (e) => {
        if (e.target.closest('#modalUploadArea')) return;
        e.preventDefault();
        const files = e.dataTransfer.files;
        if (files.length > 0) {
          addFiles(Array.from(files));
        }
      });
    });
  </script>
</body>

</html>