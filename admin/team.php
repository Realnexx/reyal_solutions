<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/team_model.php';

// Fetch all team members
$members = getAllTeamMembers();

// Ensure the user has permission to view this page
if (!hasPermission('team.view')) {
    header("Location: restricted.php");
    exit;
}

// Separate members by category
$founders = array_filter($members, function($m) { return $m['category'] === 'founder'; });
$creative = array_filter($members, function($m) { return $m['category'] === 'creative'; });
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Team Management</title>
<?php include('components/links.php'); ?>
  <style>
    .member-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid rgba(0,0,0,0.05);
    }
    .member-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important;
      border-color: #5d87ff;
    }
    .member-img-wrapper {
      width: 120px;
      height: 120px;
      margin: 0 auto;
      border-radius: 50%;
      padding: 5px;
      border: 2px solid #5d87ff;
      background: white;
    }
    .member-img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
    }
    .social-link {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(93, 135, 255, 0.1);
        color: #5d87ff;
        transition: all 0.2s ease;
    }
    .social-link:hover {
        background: #5d87ff;
        color: white;
        transform: scale(1.1);
    }
    .empty-state {
        padding: 60px;
        text-align: center;
        background: rgba(0,0,0,0.02);
        border: 2px dashed rgba(0,0,0,0.05);
        border-radius: 20px;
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
            <div class="card bg-light-primary shadow-none position-relative overflow-hidden mb-4">
              <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                  <div class="col-9">
                    <h4 class="fw-semibold mb-8">Team Management</h4>
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted" href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Team Members</li>
                      </ol>
                    </nav>
                  </div>
                  <div class="col-3 text-end">
                    <?php if (hasPermission('team.create')): ?>
                    <button class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#memberModal" onclick="prepareAddModal()">
                      <i class="ti ti-plus me-1 fs-5"></i> Add Member
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <ul class="nav nav-pills nav-fill mb-4 bg-white p-2 rounded shadow-sm border" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active fw-bold py-2" id="pills-founders-tab" data-bs-toggle="pill" data-bs-target="#pills-founders" type="button" role="tab">Founders</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link fw-bold py-2" id="pills-creative-tab" data-bs-toggle="pill" data-bs-target="#pills-creative" type="button" role="tab">Creative Team</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <!-- Founders Tab -->
            <div class="tab-pane fade show active" id="pills-founders" role="tabpanel">
                <div class="row">
                    <?php if (empty($founders)): ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="ti ti-users fs-9 text-muted mb-3 d-block"></i>
                                <h3>No Founders Added</h3>
                                <p class="text-muted">Start by adding your company's founders.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($founders as $member): ?>
                            <div class="col-md-6 col-lg-4 col-xl-3 member-item-wrapper" id="member-<?= $member['id'] ?>">
                                <div class="card member-card text-center bg-white shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="member-img-wrapper mb-3">
                                            <?php $photo = !empty($member['photo']) ? '../' . $member['photo'] : 'assets/images/profile/user-1.jpg'; ?>
                                            <img src="<?= htmlspecialchars($photo) ?>" class="member-img" alt="<?= htmlspecialchars($member['name']) ?>">
                                        </div>
                                        <h5 class="fw-bold mb-1"><?= htmlspecialchars($member['name']) ?></h5>
                                        <p class="text-muted mb-3"><?= htmlspecialchars($member['position']) ?></p>
                                        <div class="d-flex justify-content-center gap-2 mb-4">
                                            <?php if (!empty($member['linkedin'])): ?>
                                                <a href="<?= htmlspecialchars($member['linkedin']) ?>" target="_blank" class="social-link"><i class="ti ti-brand-linkedin fs-5"></i></a>
                                            <?php endif; ?>
                                            <?php if (!empty($member['social'])): ?>
                                                <a href="<?= htmlspecialchars($member['social']) ?>" target="_blank" class="social-link"><i class="ti ti-world fs-5"></i></a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2 border-top pt-3">
                                            <?php if (hasPermission('team.edit')): ?>
                                            <button class="btn btn-sm btn-light-primary text-primary" onclick="editMember(<?= $member['id'] ?>)"><i class="ti ti-edit fs-4"></i></button>
                                            <?php endif; ?>
                                            <?php if (hasPermission('team.delete')): ?>
                                            <button class="btn btn-sm btn-light-danger text-danger" onclick="deleteMemberConfirm(<?= $member['id'] ?>, '<?= addslashes($member['name']) ?>')"><i class="ti ti-trash fs-4"></i></button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Creative Team Tab -->
            <div class="tab-pane fade" id="pills-creative" role="tabpanel">
                <div class="row">
                    <?php if (empty($creative)): ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="ti ti-palette fs-9 text-muted mb-3 d-block"></i>
                                <h3>No Creative Members Added</h3>
                                <p class="text-muted">Populate your creative team list.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($creative as $member): ?>
                            <div class="col-md-6 col-lg-4 col-xl-3 member-item-wrapper" id="member-<?= $member['id'] ?>">
                                <div class="card member-card text-center bg-white shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="member-img-wrapper mb-3">
                                            <?php $photo = !empty($member['photo']) ? '../' . $member['photo'] : 'assets/images/profile/user-1.jpg'; ?>
                                            <img src="<?= htmlspecialchars($photo) ?>" class="member-img" alt="<?= htmlspecialchars($member['name']) ?>">
                                        </div>
                                        <h5 class="fw-bold mb-1"><?= htmlspecialchars($member['name']) ?></h5>
                                        <p class="text-muted mb-3"><?= htmlspecialchars($member['position']) ?></p>
                                        <div class="d-flex justify-content-center gap-2 mb-4">
                                            <?php if (!empty($member['linkedin'])): ?>
                                                <a href="<?= htmlspecialchars($member['linkedin']) ?>" target="_blank" class="social-link"><i class="ti ti-brand-linkedin fs-5"></i></a>
                                            <?php endif; ?>
                                            <?php if (!empty($member['social'])): ?>
                                                <a href="<?= htmlspecialchars($member['social']) ?>" target="_blank" class="social-link"><i class="ti ti-world fs-5"></i></a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex justify-content-center gap-2 border-top pt-3">
                                            <?php if (hasPermission('team.edit')): ?>
                                            <button class="btn btn-sm btn-light-primary text-primary" onclick="editMember(<?= $member['id'] ?>)"><i class="ti ti-edit fs-4"></i></button>
                                            <?php endif; ?>
                                            <?php if (hasPermission('team.delete')): ?>
                                            <button class="btn btn-sm btn-light-danger text-danger" onclick="deleteMemberConfirm(<?= $member['id'] ?>, '<?= addslashes($member['name']) ?>')"><i class="ti ti-trash fs-4"></i></button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
      </div>
      <?php include('components/footer.php'); ?>
    </div>
  </div>

  <!-- Member Modal (Add/Edit) -->
  <div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="memberModalLabel">Add Team Member</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="memberForm" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="create_team_member">
            <input type="hidden" name="id" id="memberId" value="">
            
            <div class="text-center mb-4">
                <div class="member-img-wrapper" style="width: 100px; height: 100px; border-width: 1px; border-style: dashed;">
                    <img src="assets/images/profile/user-1.jpg" id="previewImg" class="member-img">
                </div>
                <div class="mt-2">
                    <label for="memberPhoto" class="btn btn-sm btn-light-primary text-primary cursor-pointer">
                        <i class="ti ti-camera me-1"></i> Upload Photo
                    </label>
                    <input type="file" name="photo" id="memberPhoto" class="d-none" accept="image/*" onchange="previewMemberPhoto(this)">
                </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Full Name</label>
              <input type="text" class="form-control" name="name" id="memberName" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Position</label>
              <input type="text" class="form-control" name="position" id="memberPosition" required placeholder="e.g. CEO, Senior Designer">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Category</label>
                <select class="form-select" name="category" id="memberCategory">
                    <option value="founder">Founder</option>
                    <option value="creative">Creative Team</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">LinkedIn URL</label>
                        <input type="url" class="form-control" name="linkedin" id="memberLinkedin">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Portfolio/Website</label>
                        <input type="url" class="form-control" name="social" id="memberSocial">
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="submitBtn">Save Member</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <script>
      function previewMemberPhoto(input) {
          if (input.files && input.files[0]) {
              var reader = new FileReader();
              reader.onload = function(e) {
                  $('#previewImg').attr('src', e.target.result);
              }
              reader.readAsDataURL(input.files[0]);
          }
      }

      function prepareAddModal() {
          $('#memberModalLabel').text('Add Team Member');
          $('#formAction').val('create_team_member');
          $('#memberId').val('');
          $('#memberForm')[0].reset();
          $('#previewImg').attr('src', 'assets/images/profile/user-1.jpg');
          $('#submitBtn').text('Save Member');
      }

      function editMember(id) {
          Swal.fire({ title: 'Loading...', didOpen: () => { Swal.showLoading(); } });

          $.post('actions/admin_actions.php', { action: 'get_team_member', id: id }, function(response) {
              Swal.close();
              if (response.success) {
                  const m = response.member;
                  $('#memberModalLabel').text('Edit Team Member');
                  $('#formAction').val('update_team_member');
                  $('#memberId').val(m.id);
                  $('#memberName').val(m.name);
                  $('#memberPosition').val(m.position);
                  $('#memberCategory').val(m.category);
                  $('#memberLinkedin').val(m.linkedin);
                  $('#memberSocial').val(m.social);
                  
                  if (m.photo) {
                      $('#previewImg').attr('src', '../' + m.photo);
                  } else {
                      $('#previewImg').attr('src', 'assets/images/profile/user-1.jpg');
                  }
                  
                  $('#submitBtn').text('Update Member');
                  $('#memberModal').modal('show');
              } else {
                  Swal.fire('Error', response.message, 'error');
              }
          }, 'json');
      }

      function deleteMemberConfirm(id, name) {
          Swal.fire({
              title: 'Remove Member?',
              text: `Are you sure you want to remove "${name}" from the team?`,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#f8f9fa',
              confirmButtonText: 'Yes, remove them!',
              cancelButtonText: '<span class="text-dark">Cancel</span>'
          }).then((result) => {
              if (result.isConfirmed) {
                  $.post('actions/admin_actions.php', { action: 'delete_team_member', id: id }, function(response) {
                      if (response.success) {
                          Swal.fire({ icon: 'success', title: 'Removed!', text: response.message, timer: 1500, showConfirmButton: false })
                            .then(() => {
                                $(`#member-${id}`).fadeOut(400, function() { $(this).remove(); if ($('.member-item-wrapper').length === 0) location.reload(); });
                            });
                      } else {
                          Swal.fire('Error', response.message, 'error');
                      }
                  }, 'json');
              }
          });
      }

      $(document).ready(function() {
          $('#memberForm').on('submit', function(e) {
              e.preventDefault();
              const formData = new FormData(this);
              
              $('#submitBtn').prop('disabled', true).text('Processing...');

              $.ajax({
                  url: 'actions/admin_actions.php',
                  type: 'POST',
                  data: formData,
                  processData: false,
                  contentType: false,
                  dataType: 'json',
                  success: function(response) {
                      if (response.success) {
                          Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false })
                            .then(() => location.reload());
                      } else {
                          Swal.fire('Error', response.message, 'error');
                          $('#submitBtn').prop('disabled', false).text($('#formAction').val() === 'create_team_member' ? 'Save Member' : 'Update Member');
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
