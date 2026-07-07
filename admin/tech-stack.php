<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/tech_stack_model.php';

// Fetch real tech stack data
$techStack = getAllTechStack();

// Ensure the user has permission to view this page
if (!hasPermission('tech_stack.view')) {
    header("Location: restricted.php");
    exit;
}

// Define a comprehensive set of FontAwesome icons for the picker
$availableIcons = [
    // Web & Languages
    'fab fa-php', 'fab fa-js', 'fab fa-python', 'fab fa-html5', 'fab fa-css3-alt',
    'fab fa-java', 'fab fa-cuttlefish', 'fab fa-rust', 'fab fa-golang', 'fab fa-swift',
    'fab fa-markdown', 'fab fa-sass', 'fab fa-less', 'fab fa-node', 'fab fa-node-js',
    
    // Frameworks & Libraries
    'fab fa-react', 'fab fa-vuejs', 'fab fa-angular', 'fab fa-bootstrap', 'fas fa-wind',
    'fab fa-laravel', 'fab fa-symfony', 'fab fa-wordpress', 'fab fa-drupal', 'fab fa-magento',
    'fab fa-shopify', 'fab fa-wix', 'fab fa-figma', 'fab fa-unity',
    
    // Databases & Servers
    'fas fa-database', 'fas fa-server', 'fab fa-aws', 'fab fa-digital-ocean', 'fab fa-linode',
    'fab fa-cpanel', 'fab fa-ubuntu', 'fab fa-centos', 'fab fa-redhat', 'fab fa-suse',
    'fas fa-cloud', 'fas fa-network-wired', 'fas fa-hdd', 'fas fa-microchip',
    
    // DevOps & Tools
    'fab fa-git', 'fab fa-git-alt', 'fab fa-github', 'fab fa-gitlab', 'fab fa-bitbucket',
    'fab fa-docker', 'fab fa-jenkins', 'fab fa-npm', 'fab fa-yarn', 'fab fa-jira',
    'fab fa-confluence', 'fab fa-trello', 'fab fa-slack', 'fab fa-discord',
    
    // Mobile & OS
    'fas fa-mobile-alt', 'fab fa-android', 'fab fa-apple', 'fab fa-windows', 'fab fa-linux',
    'fab fa-chrome', 'fab fa-firefox', 'fab fa-safari', 'fab fa-edge', 'fab fa-opera',
    
    // Generic Tech & Hardware
    'fas fa-code', 'fas fa-laptop-code', 'fas fa-terminal', 'fas fa-desktop', 'fas fa-tablet-alt',
    'fas fa-cogs', 'fas fa-tools', 'fas fa-wrench', 'fas fa-bug', 'fas fa-shield-alt',
    'fas fa-lock', 'fas fa-key', 'fas fa-wifi', 'fas fa-satellite-dish', 'fas fa-robot',
    'fas fa-brain', 'fas fa-microscope', 'fas fa-bolt', 'fas fa-fire', 'fas fa-rocket',
    'fas fa-globe', 'fas fa-sitemap', 'fas fa-project-diagram', 'fas fa-chart-line',
    'fas fa-chart-pie', 'fas fa-chart-bar', 'fas fa-fingerprint', 'fas fa-qrcode'
];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Tech Stack</title>
<?php include('components/links.php'); ?>
  <!-- Tabler Icons full collection from CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <style>
    .tech-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border: 1px solid rgba(0,0,0,0.05);
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
    }
    .tech-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
      border-color: #5d87ff;
    }
    .tech-icon {
      width: 70px;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 18px;
      margin-bottom: 1.25rem;
      font-size: 2.5rem;
      transition: all 0.3s ease;
    }
    .tech-card:hover .tech-icon {
        transform: scale(1.1) rotate(5deg);
    }
    .icon-picker-item {
        cursor: pointer;
        padding: 10px;
        border-radius: 10px;
        text-align: center;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }
    .icon-picker-item:hover {
        background: rgba(93, 135, 255, 0.1);
        border-color: #5d87ff;
        transform: scale(1.1);
    }
    .icon-picker-item.selected {
        background: #5d87ff;
        color: white;
        border-color: #5d87ff;
    }
    .icon-picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
        gap: 10px;
        max-height: 300px;
        overflow-y: auto;
        padding: 5px;
    }
    .empty-state {
        padding: 60px;
        text-align: center;
        background: rgba(0,0,0,0.02);
        border-radius: 20px;
        border: 2px dashed rgba(0,0,0,0.05);
    }
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <?php include 'components/sidebar.php'; ?>
    <div class="body-wrapper">
     <?php include 'components/header.php'; ?>
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
              <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                  <div class="col-9">
                    <h4 class="fw-semibold mb-8">Tech Stack Management</h4>
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted" href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Tech Stack</li>
                      </ol>
                    </nav>
                  </div>
                  <div class="col-3 text-end">
                    <?php if (hasPermission('tech_stack.create')): ?>
                    <button class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#techModal" onclick="prepareAddModal()">
                      <i class="ti ti-plus me-1 fs-5"></i> Add New Tech
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row" id="techStackContainer">
          <?php if (empty($techStack)): ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-microchip fs-9 text-muted mb-3 d-block"></i>
                    <h3>No Technologies Added Yet</h3>
                    <p class="text-muted">Start by adding your first technology to the stack.</p>
                    <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#techModal" onclick="prepareAddModal()">Add Tech Now</button>
                </div>
            </div>
          <?php else: ?>
            <?php foreach ($techStack as $tech): ?>
                <div class="col-md-4 col-xl-3 tech-item-wrapper" id="tech-<?= $tech['id'] ?>">
                    <div class="card tech-card h-100 shadow-sm">
                        <div class="card-body text-center d-flex flex-column justify-content-between">
                            <div>
                                <div class="tech-icon bg-light-primary text-primary mx-auto">
                                    <i class="<?= htmlspecialchars($tech['icon']) ?>"></i>
                                </div>
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($tech['name']) ?></h5>
                                <p class="text-muted mb-3 fs-3"><?= htmlspecialchars($tech['category']) ?></p>
                            </div>
                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <?php if (hasPermission('tech_stack.edit')): ?>
                                <button class="btn btn-sm btn-light-primary text-primary" onclick="editTech(<?= $tech['id'] ?>)">
                                    <i class="ti ti-edit fs-4"></i>
                                </button>
                                <?php endif; ?>
                                <?php if (hasPermission('tech_stack.delete')): ?>
                                <button class="btn btn-sm btn-light-danger text-danger" onclick="deleteTechConfirm(<?= $tech['id'] ?>, '<?= addslashes($tech['name']) ?>')">
                                    <i class="ti ti-trash fs-4"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

      </div>
      <?php include('components/footer.php'); ?>
    </div>
  </div>

  <!-- Tech Modal (Add/Edit) -->
  <div class="modal fade" id="techModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="techModalLabel">Add New Technology</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="techForm">
            <input type="hidden" name="action" id="formAction" value="create_tech">
            <input type="hidden" name="id" id="techId" value="">
            <div class="mb-3">
              <label class="form-label fw-bold">Technology Name</label>
              <input type="text" class="form-control" name="name" id="techName" required placeholder="e.g. React, PHP, MySQL">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Category</label>
              <select class="form-select" name="category" id="techCategory" required>
                <option value="">Select Category</option>
                <option value="Frontend">Frontend</option>
                <option value="Backend">Backend</option>
                <option value="Database">Database</option>
                <option value="Mobile">Mobile</option>
                <option value="DevOps">DevOps</option>
                <option value="Design">Design</option>
                <option value="Tools">Tools</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Select Icon</label>
              <div class="icon-picker-grid border rounded p-2 bg-light">
                <?php foreach ($availableIcons as $icon): ?>
                    <div class="icon-picker-item" data-icon="<?= $icon ?>" onclick="selectIcon('<?= $icon ?>')">
                        <i class="<?= $icon ?> fs-6"></i>
                    </div>
                <?php endforeach; ?>
              </div>
              <input type="hidden" name="icon" id="techIcon" value="fas fa-microchip">
              <div class="mt-2 text-center p-2 border rounded shadow-none bg-white">
                <small class="text-muted d-block mb-1">Preview Selected:</small>
                <i id="iconPreview" class="fas fa-microchip fs-7 text-primary"></i>
              </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="submitBtn">Save Technology</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <script>
      function selectIcon(icon) {
          $('.icon-picker-item').removeClass('selected');
          $(`.icon-picker-item[data-icon="${icon}"]`).addClass('selected');
          $('#techIcon').val(icon);
          $('#iconPreview').attr('class', icon + ' fs-7 text-primary');
      }

      function prepareAddModal() {
          $('#techModalLabel').text('Add New Technology');
          $('#formAction').val('create_tech');
          $('#techId').val('');
          $('#techForm')[0].reset();
          selectIcon('fas fa-microchip');
          $('#submitBtn').text('Save Technology');
      }

      function editTech(id) {
          Swal.fire({
              title: 'Loading...',
              didOpen: () => { Swal.showLoading(); }
          });

          $.post('actions/admin_actions.php', { action: 'get_tech', id: id }, function(response) {
              Swal.close();
              if (response.success) {
                  const tech = response.tech;
                  $('#techModalLabel').text('Edit Technology');
                  $('#formAction').val('update_tech');
                  $('#techId').val(tech.id);
                  $('#techName').val(tech.name);
                  $('#techCategory').val(tech.category);
                  selectIcon(tech.icon || 'fas fa-microchip');
                  $('#submitBtn').text('Update Technology');
                  $('#techModal').modal('show');
              } else {
                  Swal.fire('Error', response.message, 'error');
              }
          }, 'json');
      }

      function deleteTechConfirm(id, name) {
          Swal.fire({
              title: 'Are you sure?',
              text: `You are about to delete "${name}". This action cannot be undone.`,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#f8f9fa',
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: '<span class="text-dark">Cancel</span>'
          }).then((result) => {
              if (result.isConfirmed) {
                  $.post('actions/admin_actions.php', { action: 'delete_tech', id: id }, function(response) {
                      if (response.success) {
                          Swal.fire({
                              icon: 'success',
                              title: 'Deleted!',
                              text: response.message,
                              timer: 1500,
                              showConfirmButton: false
                          }).then(() => {
                              $(`#tech-${id}`).fadeOut(300, function() { $(this).remove(); if ($('.tech-item-wrapper').length === 0) location.reload(); });
                          });
                      } else {
                          Swal.fire('Error', response.message, 'error');
                      }
                  }, 'json');
              }
          });
      }

      $(document).ready(function() {
          $('#techForm').on('submit', function(e) {
              e.preventDefault();
              const formData = $(this).serialize();
              
              $('#submitBtn').prop('disabled', true).text('Processing...');

              $.ajax({
                  url: 'actions/admin_actions.php',
                  type: 'POST',
                  data: formData,
                  dataType: 'json',
                  success: function(response) {
                      if (response.success) {
                          Swal.fire({
                              icon: 'success',
                              title: 'Success!',
                              text: response.message,
                              timer: 1500,
                              showConfirmButton: false
                          }).then(() => {
                              location.reload();
                          });
                      } else {
                          Swal.fire('Error', response.message, 'error');
                          $('#submitBtn').prop('disabled', false).text($('#formAction').val() === 'create_tech' ? 'Save Technology' : 'Update Technology');
                      }
                  },
                  error: function() {
                      Swal.fire('Error', 'Server communication error.', 'error');
                      $('#submitBtn').prop('disabled', false).text('Try Again');
                  }
              });
          });
      });
  </script>
</body>
</html>
