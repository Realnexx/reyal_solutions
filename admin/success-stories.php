<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';
require_once '../models/success_stories_model.php';

// Fetch real success stories
$stories = getAllSuccessStories();

// Ensure the user has permission to view this page
if (!hasPermission('success_stories.view')) {
    header("Location: restricted.php");
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Success Stories</title>
<?php include('components/links.php'); ?>
  <style>
    .story-card {
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      overflow: hidden;
      border: 1px solid rgba(0,0,0,0.05);
      border-radius: 20px;
    }
    .story-card:hover {
      box-shadow: 0 20px 40px rgba(93, 135, 255, 0.15) !important;
      transform: translateY(-10px);
      border-color: #5d87ff;
    }
    .story-img-container {
      height: 220px;
      background-position: center;
      background-size: contain;
      background-repeat: no-repeat;
      background-color: #f8f9fa;
      position: relative;
    }
    .story-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 2;
    }
    .empty-state {
        padding: 80px 20px;
        text-align: center;
        background: rgba(0,0,0,0.02);
        border: 2px dashed rgba(0,0,0,0.05);
        border-radius: 20px;
    }
    .truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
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
            <div class="card bg-light-success shadow-none position-relative overflow-hidden mb-4">
              <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                  <div class="col-9">
                    <h4 class="fw-semibold mb-8 text-success">Success Stories Management</h4>
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted" href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Success Stories</li>
                      </ol>
                    </nav>
                  </div>
                  <div class="col-3 text-end">
                    <?php if (hasPermission('success_stories.create')): ?>
                    <button class="btn btn-success d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#storyModal" onclick="prepareAddModal()">
                      <i class="ti ti-plus me-1 fs-5"></i> Write New Story
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row" id="storiesContainer">
          <?php if (empty($stories)): ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="ti ti-award fs-9 text-muted mb-3 d-block"></i>
                    <h3>No Success Stories Yet</h3>
                    <p class="text-muted fs-4">Inspire others by adding your first success story.</p>
                    <button class="btn btn-success mt-3" data-bs-toggle="modal" data-bs-target="#storyModal" onclick="prepareAddModal()">Get Started</button>
                </div>
            </div>
          <?php else: ?>
            <?php foreach ($stories as $story): ?>
                <div class="col-md-6 col-lg-4 story-item-wrapper" id="story-<?= $story['id'] ?>">
                    <div class="card story-card h-100 bg-white">
                        <?php 
                            $imagePath = !empty($story['image']) ? '../' . $story['image'] : '../assets/images/products/s1.jpg';
                        ?>
                        <div class="story-img-container" style="background-image: url('<?= htmlspecialchars($imagePath) ?>');">
                            <span class="badge bg-primary story-badge rounded-pill px-3 py-2 shadow-sm"><?= htmlspecialchars($story['category']) ?></span>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <small class="text-muted fw-semibold">
                                    <i class="ti ti-calendar me-1"></i>
                                    <?= date('M d, Y', strtotime($story['story_date'])) ?>
                                </small>
                            </div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($story['title']) ?></h5>
                            <?php if (!empty($story['author_name'])): ?>
                                <p class="text-primary mb-2 small fw-semibold">
                                    By <?= htmlspecialchars($story['author_name']) ?>
                                    <?= !empty($story['author_position']) ? ' - <span class="text-muted">' . htmlspecialchars($story['author_position']) . '</span>' : '' ?>
                                </p>
                            <?php else: ?>
                                <div class="mb-2"></div>
                            <?php endif; ?>
                            <p class="text-muted fs-3 truncate-2 mb-4"><?= htmlspecialchars($story['excerpt']) ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                <?php if (hasPermission('success_stories.edit')): ?>
                                <button class="btn btn-sm btn-light-primary text-primary fw-bold px-3 rounded-pill" onclick="editStory(<?= $story['id'] ?>)">
                                    <i class="ti ti-edit fs-4 me-1"></i> Edit
                                </button>
                                <?php else: ?>
                                <span></span>
                                <?php endif; ?>
                                <div class="dropdown">
                                    <button class="btn btn-action dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                      <i class="ti ti-dots fs-5"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end modern-dropdown">
                                        <?php if (hasPermission('success_stories.edit')): ?>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="editStory(<?= $story['id'] ?>)"><i class="ti ti-eye me-2"></i>Preview</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <?php endif; ?>
                                        <?php if (hasPermission('success_stories.delete')): ?>
                                        <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteStoryConfirm(<?= $story['id'] ?>, '<?= addslashes($story['title']) ?>')"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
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

  <!-- Story Modal (Add/Edit) -->
  <div class="modal fade" id="storyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fw-bold" id="storyModalLabel">Write Success Story</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="storyForm" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="create_story">
            <input type="hidden" name="id" id="storyId" value="">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Story Title</label>
                        <input type="text" class="form-control" name="title" id="storyTitle" required placeholder="e.g. Scaling X to Millions">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Author/Founder Name</label>
                            <input type="text" class="form-control" name="author_name" id="storyAuthorName" placeholder="e.g. Sarah Jenkins">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Author Position</label>
                            <input type="text" class="form-control" name="author_position" id="storyAuthorPosition" placeholder="e.g. CTO, TechFlow Inc.">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Summary / Excerpt (Quote)</label>
                        <textarea class="form-control" name="excerpt" id="storyExcerpt" rows="3" placeholder="A brief hook for the story..."></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <select class="form-select" name="category" id="storyCategory">
                            <option value="FinTech">FinTech</option>
                            <option value="E-Commerce">E-Commerce</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Education">Education</option>
                            <option value="Technology">Technology</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Cover Image</label>
                        <input type="file" class="form-control" name="image" id="storyImage" accept="image/*" onchange="previewImage(this)">
                        <div id="imagePreview" class="mt-2 border rounded overflow-hidden d-none" style="height: 200px; background: #f8f9fa;">
                            <img src="" id="previewImg" class="w-100 h-100 object-fit-contain">
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Story Content</label>
                        <textarea class="form-control" name="content" id="storyContent" rows="8" placeholder="Tell the full journey..."></textarea>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold" id="submitBtn">Publish Story</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include('components/scripts.php'); ?>
  <script>
      function previewImage(input) {
          if (input.files && input.files[0]) {
              var reader = new FileReader();
              reader.onload = function(e) {
                  $('#imagePreview').removeClass('d-none');
                  $('#previewImg').attr('src', e.target.result);
              }
              reader.readAsDataURL(input.files[0]);
          }
      }

      function prepareAddModal() {
          $('#storyModalLabel').text('Write Success Story');
          $('#formAction').val('create_story');
          $('#storyId').val('');
          $('#storyForm')[0].reset();
          $('#imagePreview').addClass('d-none');
          $('#submitBtn').text('Publish Story');
      }

      function editStory(id) {
          Swal.fire({ title: 'Loading...', didOpen: () => { Swal.showLoading(); } });

          $.post('actions/admin_actions.php', { action: 'get_story', id: id }, function(response) {
              Swal.close();
              if (response.success) {
                  const story = response.story;
                  $('#storyModalLabel').text('Edit Success Story');
                  $('#formAction').val('update_story');
                  $('#storyId').val(story.id);
                  $('#storyTitle').val(story.title);
                  $('#storyAuthorName').val(story.author_name);
                  $('#storyAuthorPosition').val(story.author_position);
                  $('#storyExcerpt').val(story.excerpt);
                  $('#storyCategory').val(story.category);
                  $('#storyContent').val(story.content);
                  
                  if (story.image) {
                      $('#imagePreview').removeClass('d-none');
                      $('#previewImg').attr('src', '../' + story.image);
                  } else {
                      $('#imagePreview').addClass('d-none');
                  }
                  
                  $('#submitBtn').text('Save Changes');
                  $('#storyModal').modal('show');
              } else {
                  Swal.fire('Error', response.message, 'error');
              }
          }, 'json');
      }

      function deleteStoryConfirm(id, title) {
          Swal.fire({
              title: 'Delete Story?',
              text: `Are you sure you want to remove "${title}"?`,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#f8f9fa',
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: '<span class="text-dark">Cancel</span>'
          }).then((result) => {
              if (result.isConfirmed) {
                  $.post('actions/admin_actions.php', { action: 'delete_story', id: id }, function(response) {
                      if (response.success) {
                          Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message, timer: 1500, showConfirmButton: false })
                            .then(() => {
                                $(`#story-${id}`).fadeOut(400, function() { $(this).remove(); if ($('.story-item-wrapper').length === 0) location.reload(); });
                            });
                      } else {
                          Swal.fire('Error', response.message, 'error');
                      }
                  }, 'json');
              }
          });
      }

      $(document).ready(function() {
          $('#storyForm').on('submit', function(e) {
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
                          $('#submitBtn').prop('disabled', false).text($('#formAction').val() === 'create_story' ? 'Publish Story' : 'Save Changes');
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
