<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reyal Solutions - Blog</title>
<?php
include('components/links.php');
require_once '../models/blog_model.php';
require_once '../core/auth/auth.php';
require_once '../core/helpers/functions.php';

// Check if user is logged in
requireLogin();

// Check if user has permission to view blog
if (!hasPermission('blog.view')) {
    header("Location: index.php");
    exit();
}

// Get users for the blog author dropdown
$users = getAllUsersForBlogAuthor();

// Distinct categories currently in use (for the filter dropdown)
$existingCategories = [];
$conn = getDBConnection();
$catResult = $conn->query("SELECT DISTINCT category FROM blog_posts WHERE is_deleted = 0 AND category IS NOT NULL AND category <> '' ORDER BY category ASC");
if ($catResult) {
    while ($c = $catResult->fetch_assoc()) {
        $existingCategories[] = $c['category'];
    }
}
$conn->close();

// Default category options for create/edit forms
$categoryOptions = ['Technology', 'Business', 'Design', 'Marketing', 'Other'];
foreach ($existingCategories as $ec) {
    if (!in_array($ec, $categoryOptions, true)) {
        $categoryOptions[] = $ec;
    }
}
sort($categoryOptions);
?>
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
    .status-badge {
      font-size: 0.75rem;
      padding: 0.5em 0.75em;
    }
    .user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
    }
    .blog-thumb {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      object-fit: cover;
    }
    .action-icon {
      margin-right: 0.5rem;
    }

    /* Fix dropdown z-index issue */
    .dropdown-menu {
      z-index: 99999 !important;
    }
    .card-body {
      overflow: visible;
    }
    .dataTables_wrapper {
      overflow: visible;
      z-index: 1;
    }
    .table-responsive {
      overflow: visible;
    }

    /* Responsive table on small screens */
    @media (max-width: 768px) {
      #blogTable {
        font-size: 0.85em;
      }
      #blogTable th,
      #blogTable td {
        padding: 0.5rem 0.25rem;
      }
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      #blogTable,
      #blogTable thead,
      #blogTable tbody,
      #blogTable th,
      #blogTable td,
      #blogTable tr {
        display: block;
      }

      #blogTable thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
      }

      #blogTable tr {
        border: 1px solid #ccc;
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }

      #blogTable tr:last-child {
        margin-bottom: 0;
      }

      #blogTable td {
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50% !important;
        text-align: left;
      }

      #blogTable td:last-child {
        border-bottom: none;
      }

      #blogTable td:before {
        position: absolute;
        left: 12px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        content: attr(data-label);
        font-weight: bold;
        color: #666;
      }

      /* Actions column */
      #blogTable td:last-child {
        padding-left: 12px !important;
      }
      #blogTable td:last-child:before {
        display: none;
      }
    }

    @media (max-width: 576px) {
      #blogTable {
        font-size: 0.75em;
      }
      #blogTable th,
      #blogTable td {
        padding: 0.25rem;
      }
    }

    /* ===== Edit Blog Modal – Quill Rich Text Editor ===== */
    #editBlogModal .modal-dialog { max-width: 1100px; }

    /* Word-document pasteboard container */
    #editBlogModal .word-document-container {
      background: #f1f5f9;
      border: 1px solid rgba(14,165,233,0.12);
      border-radius: 10px;
      padding: 16px;
    }
    /* The white "sheet" inside the pasteboard */
    #editBlogModal .word-document-page {
      background: #fff;
      border-radius: 4px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.07);
      overflow: hidden;
    }
    /* Quill toolbar */
    #editBlogModal .ql-toolbar.ql-snow {
      border: none;
      border-bottom: 1px solid #e8f0fe;
      border-radius: 4px 4px 0 0;
      background: #f8fafc;
      padding: 8px 12px;
    }
    /* Quill editor body */
    #editBlogModal .ql-container.ql-snow {
      border: none;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14.5px;
      line-height: 1.75;
    }
    #editBlogModal .ql-editor {
      min-height: 340px;
      padding: 20px 24px;
      color: #334155;
    }
    #editBlogModal .ql-editor.ql-blank::before {
      color: #94a3b8;
      font-style: normal;
    }
    #editBlogModal .ql-toolbar .ql-stroke { stroke: #475569; }
    #editBlogModal .ql-toolbar .ql-fill  { fill:   #475569; }
    #editBlogModal .ql-toolbar button:hover .ql-stroke { stroke: #0ea5e9; }
    #editBlogModal .ql-toolbar button:hover .ql-fill  { fill:   #0ea5e9; }
    #editBlogModal .ql-toolbar .ql-active .ql-stroke { stroke: #0ea5e9; }
    #editBlogModal .ql-toolbar .ql-active .ql-fill  { fill:   #0ea5e9; }
  </style>
  <!-- Quill Rich Text Editor -->
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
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
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                  <div>
                    <h3 class="card-title mb-0">Blog Management</h3>
                    <p class="text-muted mb-0">Manage your blog posts and content</p>
                  </div>
                  <div class="d-flex flex-column flex-md-row gap-2">
                    <?php if (hasPermission('blog.print')): ?>
                    <a href="print_blog.php" target="_blank" class="btn btn-outline-primary">
                      <i class="ti ti-printer me-1"></i> Print
                    </a>
                    <?php endif; ?>
                    <?php if (hasPermission('blog.export')): ?>
                    <button class="btn btn-outline-secondary" id="exportBlogBtn">
                      <i class="ti ti-download me-1"></i> Export
                    </button>
                    <?php endif; ?>
                    <?php if (hasPermission('blog.create')): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBlogModal">
                      <i class="ti ti-plus me-1"></i> Create New Post
                    </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Blog Filters -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusFilter">
                      <option value="">All Status</option>
                      <option value="published">Published</option>
                      <option value="draft">Draft</option>
                      <option value="scheduled">Scheduled</option>
                      <option value="archived">Archived</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select class="form-select" id="categoryFilter">
                      <option value="">All Categories</option>
                      <?php foreach ($categoryOptions as $cat): ?>
                      <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Author</label>
                    <select class="form-select" id="authorFilter">
                      <option value="">All Authors</option>
                      <?php foreach ($users as $user): ?>
                      <option value="<?= $user['id'] ?>"><?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn btn-outline-secondary flex-grow-1" id="resetFilter">
                      <i class="ti ti-refresh me-1"></i> Reset
                    </button>
                    <button class="btn btn-primary flex-grow-1" id="applyFilter">
                      <i class="ti ti-filter me-1"></i> Apply
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Blog Data Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="blogTable" class="table table-hover align-middle table-modern" style="width:100%">
                    <thead>
                      <tr>
                        <th>Post Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Author</th>
                        <th>Published Date</th>
                        <th>Views</th>
                        <th>Comments</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Data will be loaded via AJAX -->
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Create Blog Modal — Enhanced Layout -->
      <div class="modal fade" id="createBlogModal" tabindex="-1" aria-labelledby="createBlogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
          <div class="modal-content border-0 overflow-hidden" style="border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">

            <!-- Gradient Modal Header -->
            <div class="modal-header border-0 px-4 py-3" style="background:linear-gradient(135deg,#0ea5e9 0%,#0d9488 100%);">
              <div class="d-flex align-items-center gap-3">
                <div style="width:38px;height:38px;background:rgba(255,255,255,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                  <i class="ti ti-pencil-plus text-white fs-5"></i>
                </div>
                <div>
                  <h5 class="modal-title fw-bold text-white mb-0" id="createBlogModalLabel">Create New Blog Post</h5>
                  <small class="text-white opacity-75">Write and publish your new blog content</small>
                </div>
              </div>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
              <form id="createBlogForm" enctype="multipart/form-data">

                <div class="p-4">
                  <div class="row g-4">

                    <!-- LEFT COLUMN: Content Editor -->
                    <div class="col-lg-8">
                      <div class="mb-3">
                        <label for="blogTitle" class="form-label fw-semibold small text-dark mb-1">Post Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="blogTitle" name="title" required
                               placeholder="Enter post title"
                               style="border-radius:10px;border:1px solid rgba(14,165,233,0.2);padding:9px 12px;font-size:13.5px;">
                      </div>
                      <div class="mb-3">
                        <label for="blogExcerpt" class="form-label fw-semibold small text-dark mb-1">Excerpt</label>
                        <textarea class="form-control" id="blogExcerpt" name="excerpt" rows="2"
                                  placeholder="Enter a brief excerpt of the post"
                                  style="border-radius:10px;border:1px solid rgba(14,165,233,0.2);padding:9px 12px;resize:none;font-size:13.5px;"></textarea>
                      </div>

                      <!-- Quill Rich Text Content Area -->
                      <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark mb-1">
                          <i class="ti ti-writing me-1 text-primary"></i>Content
                        </label>
                        <!-- hidden field synced with Quill for form submission -->
                        <textarea id="blogContent" name="content" style="display:none;"></textarea>
                        <div class="word-document-container">
                          <div class="word-document-page">
                            <div id="createBlogQuill"></div>
                          </div>
                        </div>
                      </div>
                    </div><!-- /col-lg-8 -->

                    <!-- RIGHT COLUMN: Settings -->
                    <div class="col-lg-4">
                      <div class="p-3 rounded-3" style="background:#f8fbff;border:1px solid rgba(14,165,233,0.1);">
                        <p class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#94b8cc;">
                          <i class="ti ti-adjustments-horizontal me-1"></i>Post Settings
                        </p>

                        <div class="mb-3">
                          <label for="blogCategory" class="form-label fw-semibold small text-dark mb-1">Category</label>
                          <select class="form-select py-1 px-2" id="blogCategory" name="category"
                                  style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                            <?php foreach ($categoryOptions as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="blogAuthor" class="form-label fw-semibold small text-dark mb-1">Author</label>
                          <select class="form-select py-1 px-2" id="blogAuthor" name="user_id"
                                  style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                            <option value="">Select author</option>
                            <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>"><?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="blogStatus" class="form-label fw-semibold small text-dark mb-1">Status</label>
                          <select class="form-select py-1 px-2" id="blogStatus" name="status"
                                  style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="archived">Archived</option>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="blogTags" class="form-label fw-semibold small text-dark mb-1">Tags</label>
                          <input type="text" class="form-control py-1 px-2" id="blogTags" name="tags"
                                 placeholder="Tags separated by commas"
                                 style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                        </div>

                        <!-- Featured Image with preview -->
                        <div class="mb-3 p-2 bg-white rounded-3 border" style="border-color:rgba(14,165,233,0.12) !important;">
                          <label class="form-label fw-semibold small text-dark mb-1">Featured Image</label>
                          <input type="file" class="form-control py-1 px-2" id="blogImage" name="featured_image" accept="image/*"
                                 style="border-radius:8px;font-size:12px;" onchange="previewCreateBlogImage(this)">

                          <div id="createBlogImagePreviewContainer" class="mt-2 d-none text-center">
                            <img src="" id="createBlogPreviewImg"
                                 style="max-height:100px;max-width:100%;object-fit:contain;border-radius:6px;border:1px solid rgba(14,165,233,0.15);padding:3px;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                          </div>
                        </div>

                        <!-- SEO Metadata -->
                        <div class="mt-3 pt-2 border-top" style="border-color:rgba(14,165,233,0.08) !important;">
                          <div class="mb-2">
                            <label for="blogMetaTitle" class="form-label fw-semibold small text-dark mb-1">Meta Title</label>
                            <input type="text" class="form-control py-1 px-2" id="blogMetaTitle" name="meta_title"
                                   placeholder="SEO meta title"
                                   style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                          </div>
                          <div class="mb-0">
                            <label for="blogMetaDesc" class="form-label fw-semibold small text-dark mb-1">Meta Description</label>
                            <textarea class="form-control py-1 px-2" id="blogMetaDesc" name="meta_description" rows="2"
                                      placeholder="SEO meta description"
                                      style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;resize:none;"></textarea>
                          </div>
                        </div>

                      </div>
                    </div><!-- /col-lg-4 -->

                  </div>
                </div>

                <!-- Action Buttons — flow with the content, not pinned to bottom -->
                <div class="d-flex justify-content-end gap-2 mt-0 px-4 pb-4">
                  <button type="button" class="btn btn-light fw-semibold px-4" data-bs-dismiss="modal"
                          style="border-radius:10px;border:1px solid rgba(14,165,233,0.15);color:#64748b;padding:8px 20px;font-size:13.5px;">
                    Cancel
                  </button>
                  <button type="button" class="btn fw-bold py-2 px-4" id="saveBlog"
                          style="border-radius:10px;background:linear-gradient(135deg,#0ea5e9,#0d9488);color:#fff;border:none;box-shadow:0 4px 14px rgba(14,165,233,0.25);font-size:13.5px;min-width:160px;">
                    <i class="ti ti-send me-2"></i>Create Post
                  </button>
                </div>

              </form>
            </div><!-- /modal-body -->

          </div>
        </div>
      </div>

      <!-- Edit Blog Modal — Enhanced Word Document Layout -->
      <div class="modal fade" id="editBlogModal" tabindex="-1" aria-labelledby="editBlogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
          <div class="modal-content border-0 overflow-hidden" style="border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            
            <!-- Gradient Modal Header -->
            <div class="modal-header border-0 px-4 py-3" style="background:linear-gradient(135deg,#0ea5e9 0%,#0d9488 100%);">
              <div class="d-flex align-items-center gap-3">
                <div style="width:38px;height:38px;background:rgba(255,255,255,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                  <i class="ti ti-edit text-white fs-5"></i>
                </div>
                <div>
                  <h5 class="modal-title fw-bold text-white mb-0" id="editBlogModalLabel">Edit Blog Post</h5>
                  <small class="text-white opacity-75">Modify and update your blog content</small>
                </div>
              </div>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
              <form id="editBlogForm" enctype="multipart/form-data">
                <input type="hidden" id="editBlogId" name="id">
                
                <div class="p-4">
                  <div class="row g-4">
                    
                    <!-- LEFT COLUMN: Content Editor -->
                    <div class="col-lg-8">
                      <div class="mb-3">
                        <label for="editBlogTitle" class="form-label fw-semibold small text-dark mb-1">Post Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editBlogTitle" name="title" required
                               placeholder="Enter post title"
                               style="border-radius:10px;border:1px solid rgba(14,165,233,0.2);padding:9px 12px;font-size:13.5px;">
                      </div>
                      <div class="mb-3">
                        <label for="editBlogExcerpt" class="form-label fw-semibold small text-dark mb-1">Excerpt</label>
                        <textarea class="form-control" id="editBlogExcerpt" name="excerpt" rows="2"
                                  placeholder="Enter a brief excerpt of the post"
                                  style="border-radius:10px;border:1px solid rgba(14,165,233,0.2);padding:9px 12px;resize:none;font-size:13.5px;"></textarea>
                      </div>
                      
                      <!-- Quill Rich Text Content Area -->
                      <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark mb-1">
                          <i class="ti ti-writing me-1 text-primary"></i>Content
                        </label>
                        <!-- hidden field that will hold the HTML from Quill for form submission -->
                        <textarea id="editBlogContent" name="content" style="display:none;"></textarea>
                        <div class="word-document-container">
                          <div class="word-document-page">
                            <div id="editBlogQuill"></div>
                          </div>
                        </div>
                      </div>
                    </div><!-- /col-lg-8 -->

                    <!-- RIGHT COLUMN: Settings -->
                    <div class="col-lg-4">
                      <div class="p-3 rounded-3" style="background:#f8fbff;border:1px solid rgba(14,165,233,0.1);">
                        <p class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#94b8cc;">
                          <i class="ti ti-adjustments-horizontal me-1"></i>Post Settings
                        </p>

                        <div class="mb-3">
                          <label for="editBlogCategory" class="form-label fw-semibold small text-dark mb-1">Category</label>
                          <select class="form-select py-1 px-2" id="editBlogCategory" name="category"
                                  style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                            <?php foreach ($categoryOptions as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="editBlogAuthor" class="form-label fw-semibold small text-dark mb-1">Author</label>
                          <select class="form-select py-1 px-2" id="editBlogAuthor" name="user_id"
                                  style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                            <option value="">Select author</option>
                            <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>"><?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="editBlogStatus" class="form-label fw-semibold small text-dark mb-1">Status</label>
                          <select class="form-select py-1 px-2" id="editBlogStatus" name="status"
                                  style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="archived">Archived</option>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="editBlogTags" class="form-label fw-semibold small text-dark mb-1">Tags</label>
                          <input type="text" class="form-control py-1 px-2" id="editBlogTags" name="tags"
                                 placeholder="Tags separated by commas"
                                 style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                        </div>

                        <!-- Featured Image with preview -->
                        <div class="mb-3 p-2 bg-white rounded-3 border" style="border-color:rgba(14,165,233,0.12) !important;">
                          <label class="form-label fw-semibold small text-dark mb-1">Featured Image</label>
                          <input type="file" class="form-control py-1 px-2" id="editBlogImage" name="featured_image" accept="image/*"
                                 style="border-radius:8px;font-size:12px;" onchange="previewBlogImage(this)">
                          
                          <div id="editBlogImagePreviewContainer" class="mt-2 d-none text-center">
                            <img src="" id="editBlogPreviewImg"
                                 style="max-height: 100px; max-width: 100%; object-fit: contain; border-radius: 6px; border: 1px solid rgba(14,165,233,0.15); padding: 3px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                          </div>
                          
                          <small class="text-muted d-block mt-1" id="editBlogImageCurrent" style="font-size:11px; word-break:break-all;"></small>
                        </div>

                        <!-- SEO Metadata -->
                        <div class="mt-3 pt-2 border-top" style="border-color:rgba(14,165,233,0.08) !important;">
                          <div class="mb-2">
                            <label for="editBlogMetaTitle" class="form-label fw-semibold small text-dark mb-1">Meta Title</label>
                            <input type="text" class="form-control py-1 px-2" id="editBlogMetaTitle" name="meta_title"
                                   placeholder="SEO meta title"
                                   style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;">
                          </div>
                          <div class="mb-0">
                            <label for="editBlogMetaDesc" class="form-label fw-semibold small text-dark mb-1">Meta Description</label>
                            <textarea class="form-control py-1 px-2" id="editBlogMetaDesc" name="meta_description" rows="2"
                                      placeholder="SEO meta description"
                                      style="border-radius:8px;border:1px solid rgba(14,165,233,0.2);font-size:13px;resize:none;"></textarea>
                          </div>
                        </div>

                      </div>
                    </div><!-- /col-lg-4 -->

                  </div>
                </div>

                <!-- Action Buttons — flow with the content, not pinned to bottom -->
                <div class="d-flex justify-content-end gap-2 mt-3 px-4 pb-4">
                  <button type="button" class="btn btn-light fw-semibold px-4" data-bs-dismiss="modal"
                          style="border-radius:10px;border:1px solid rgba(14,165,233,0.15);color:#64748b;padding:8px 20px;font-size:13.5px;">
                    Cancel
                  </button>
                  <button type="button" class="btn fw-bold py-2 px-4" id="updateBlog"
                          style="border-radius:10px;background:linear-gradient(135deg,#0ea5e9,#0d9488);color:#fff;border:none;box-shadow:0 4px 14px rgba(14,165,233,0.25);font-size:13.5px;min-width:160px;">
                    <i class="ti ti-device-floppy me-2"></i>Update Post
                  </button>
                </div>

              </form>
            </div><!-- /modal-body -->

          </div>
        </div>
      </div>


      <!-- View Blog Modal -->
      <div class="modal fade" id="viewBlogModal" tabindex="-1" aria-labelledby="viewBlogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="viewBlogModalLabel">View Blog Post</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewBlogBody">
              <!-- Populated dynamically -->
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-danger" data-bs-dismiss="modal">Close</button>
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
  <!-- Quill.js -->
  <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
 <script>
    // Global helper – edit modal featured image preview
    function previewBlogImage(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#editBlogPreviewImg').attr('src', e.target.result);
          $('#editBlogImagePreviewContainer').removeClass('d-none');
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    // Global helper – create modal featured image preview
    function previewCreateBlogImage(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#createBlogPreviewImg').attr('src', e.target.result);
          $('#createBlogImagePreviewContainer').removeClass('d-none');
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    // ── Shared Quill toolbar config ─────────────────────────────────────────
    var quillToolbarOptions = [
      [{ 'header': [1, 2, 3, 4, false] }],
      ['bold', 'italic', 'underline', 'strike'],
      [{ 'color': [] }, { 'background': [] }],
      [{ 'list': 'ordered' }, { 'list': 'bullet' }],
      [{ 'indent': '-1' }, { 'indent': '+1' }],
      [{ 'align': [] }],
      ['blockquote', 'code-block'],
      ['link', 'image'],
      ['clean']
    ];

    // ── Quill for Edit Blog modal ───────────────────────────────────────────
    var editQuill = new Quill('#editBlogQuill', {
      theme: 'snow',
      placeholder: 'Start writing your blog post here...',
      modules: { toolbar: quillToolbarOptions }
    });

    // Keep edit hidden textarea in sync
    editQuill.on('text-change', function() {
      $('#editBlogContent').val(editQuill.root.innerHTML);
    });

    // ── Quill for Create Blog modal ─────────────────────────────────────────
    var createQuill = new Quill('#createBlogQuill', {
      theme: 'snow',
      placeholder: 'Start writing your blog post here...',
      modules: { toolbar: quillToolbarOptions }
    });

    // Keep create hidden textarea in sync
    createQuill.on('text-change', function() {
      $('#blogContent').val(createQuill.root.innerHTML);
    });

    $(document).ready(function() {

     // Track the active filters so they get sent to the server
     var activeFilters = {
       status_filter: '',
       category_filter: '',
       author_filter: ''
     };

     // Initialize DataTable with server-side processing
     var table = $('#blogTable').DataTable({
       "processing": true,
       "serverSide": true,
       "ajax": {
         "url": "actions/blog_datatable.php",
         "type": "POST",
         "data": function (d) {
           d.status_filter = activeFilters.status_filter;
           d.category_filter = activeFilters.category_filter;
           d.author_filter = activeFilters.author_filter;
           return d;
         }
       },
       "columns": [
         { "data": 0, "orderable": true },  // Post Title
         { "data": 1, "orderable": true },  // Category
         { "data": 2, "orderable": true },  // Status
         { "data": 3, "orderable": true },  // Author
         { "data": 4, "orderable": true },  // Published Date
         { "data": 5, "orderable": true },  // Views
         { "data": 6, "orderable": true },  // Comments
         { "data": 7, "orderable": false }  // Actions
       ],
       "pageLength": 25,
       "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
       "order": [[4, "desc"]],
       "language": {
         "search": "Search blog posts:",
         "lengthMenu": "Show _MENU_ posts per page",
         "info": "Showing _START_ to _END_ of _TOTAL_ posts",
         "infoEmpty": "No posts available",
         "infoFiltered": "(filtered from _MAX_ total posts)",
         "paginate": {
           "first": "First",
           "last": "Last",
           "next": "Next",
           "previous": "Previous"
         },
         "zeroRecords": "No matching blog posts found"
       },
       "createdRow": function(row, data, dataIndex) {
         // data-label attributes power the responsive (stacked) layout
         $(row).find('td').each(function(index) {
           let header = $('#blogTable thead th').eq(index).text();
           $(this).attr('data-label', header);
         });
       }
     });

     /* ---------- Filters ---------- */
     function applyFilters() {
       activeFilters.status_filter = $('#statusFilter').val();
       activeFilters.category_filter = $('#categoryFilter').val();
       activeFilters.author_filter = $('#authorFilter').val();
       table.ajax.reload();
     }

     $('#applyFilter').on('click', applyFilters);

     $('#resetFilter').on('click', function() {
       $('#statusFilter').val('');
       $('#categoryFilter').val('');
       $('#authorFilter').val('');
       activeFilters = { status_filter: '', category_filter: '', author_filter: '' };
       table.ajax.reload();
     });

     /* ---------- Create post ---------- */
     $('#saveBlog').on('click', function() {
       var $form = $('#createBlogForm')[0];
       var title = $('#blogTitle').val().trim();

       if (!title) {
         Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter a post title' });
         return;
       }

       var saveBtn = $(this);
       var originalText = saveBtn.html();
       saveBtn.html('<div class="spinner-border spinner-border-sm" role="status"></div> Saving...').prop('disabled', true);

       // Sync Quill HTML to hidden textarea before submitting
       $('#blogContent').val(createQuill.root.innerHTML);

       var formData = new FormData($form);
       formData.append('action', 'create_blog');

       $.ajax({
         url: 'actions/blog_actions.php',
         type: 'POST',
         data: formData,
         processData: false,
         contentType: false,
         success: function(response) {
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           if (result.success) {
             Swal.fire({ icon: 'success', title: 'Success!', text: result.message, showConfirmButton: false, timer: 1500 });
             $('#createBlogForm')[0].reset();
             createQuill.setText('');
             $('#blogContent').val('');
             $('#createBlogImagePreviewContainer').addClass('d-none');
             $('#createBlogModal').modal('hide');
             table.ajax.reload();
           } else {
             Swal.fire({ icon: 'error', title: 'Error!', text: result.message });
           }
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred while saving the post. Please try again.' });
         },
         complete: function() {
           saveBtn.html(originalText).prop('disabled', false);
         }
       });
     });

     /* ---------- Edit post (load data) ---------- */
     $(document).on('click', '.edit-blog', function(e) {
       e.preventDefault();
       var blogId = $(this).data('id');

       // Reset & show loading state
       $('#editBlogForm')[0].reset();
       editQuill.setText('');
       $('#editBlogContent').val('');
       $('#editBlogImageCurrent').html('');
       $('#editBlogTitle').val('Loading...');
       $('#editBlogModal').modal('show');

       $.ajax({
         url: 'actions/blog_actions.php',
         type: 'POST',
         data: { action: 'get_blog', id: blogId },
         success: function(response) {
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           if (result.success && result.blog) {
             var b = result.blog;
             $('#editBlogId').val(b.id);
             $('#editBlogTitle').val(b.title);
             $('#editBlogExcerpt').val(b.excerpt || '');
             // Load content into Quill editor
             var rawContent = b.content || '';
             editQuill.root.innerHTML = rawContent;
             $('#editBlogContent').val(rawContent);
             $('#editBlogCategory').val(b.category);
             $('#editBlogAuthor').val(b.user_id || '');
             $('#editBlogTags').val(b.tags || '');
             $('#editBlogMetaTitle').val(b.meta_title || '');
             $('#editBlogMetaDesc').val(b.meta_description || '');

             $('#editBlogStatus').val(b.status || 'published');

             if (b.featured_image) {
                $('#editBlogPreviewImg').attr('src', b.featured_image);
                $('#editBlogImagePreviewContainer').removeClass('d-none');
                $('#editBlogImageCurrent').html('Current: <span class="text-muted">' + b.featured_image + '</span>');
              } else {
                $('#editBlogImagePreviewContainer').addClass('d-none');
                $('#editBlogImageCurrent').html('');
              }
           } else {
             Swal.fire({ icon: 'error', title: 'Error!', text: result.message || 'Failed to load blog post' });
             $('#editBlogModal').modal('hide');
           }
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load blog post details.' });
           $('#editBlogModal').modal('hide');
         }
       });
     });

     /* ---------- Update post ---------- */
     $('#updateBlog').on('click', function() {
       var blogId = $('#editBlogId').val();
       var title = $('#editBlogTitle').val().trim();

       if (!blogId) {
         Swal.fire({ icon: 'warning', title: 'Error', text: 'Blog post ID is required' });
         return;
       }
       if (!title) {
         Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter a post title' });
         return;
       }

       var updateBtn = $(this);
       var originalText = updateBtn.html();
       updateBtn.html('<div class="spinner-border spinner-border-sm" role="status"></div> Updating...').prop('disabled', true);

       // Sync Quill HTML to hidden textarea before submitting
       $('#editBlogContent').val(editQuill.root.innerHTML);

       var formData = new FormData($('#editBlogForm')[0]);
       formData.append('action', 'update_blog');

       $.ajax({
         url: 'actions/blog_actions.php',
         type: 'POST',
         data: formData,
         processData: false,
         contentType: false,
         success: function(response) {
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           if (result.success) {
             Swal.fire({ icon: 'success', title: 'Success!', text: result.message, showConfirmButton: false, timer: 1500 });
             $('#editBlogModal').modal('hide');
             table.ajax.reload();
           } else {
             Swal.fire({ icon: 'error', title: 'Error!', text: result.message });
           }
         },
         error: function() {
           Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred while updating the post.' });
         },
         complete: function() {
           updateBtn.html(originalText).prop('disabled', false);
         }
       });
     });

     /* ---------- Delete post ---------- */
     $(document).on('click', '.delete-blog', function(e) {
       e.preventDefault();
       var blogId = $(this).data('id');
       var blogTitle = $(this).closest('tr').find('td:first').text().trim();

       Swal.fire({
         title: 'Are you sure?',
         text: 'You are about to delete "' + blogTitle + '". You can restore it later.',
         icon: 'warning',
         showCancelButton: true,
         confirmButtonColor: '#3085d6',
         cancelButtonColor: '#d33',
         confirmButtonText: 'Yes, delete it!'
       }).then((result) => {
         if (result.isConfirmed) {
           $.ajax({
             url: 'actions/blog_actions.php',
             type: 'POST',
             data: { action: 'delete_blog', id: blogId },
             success: function(response) {
               var result = typeof response === 'string' ? JSON.parse(response) : response;
               if (result.success) {
                 Swal.fire({ icon: 'success', title: 'Deleted!', text: result.message, showConfirmButton: false, timer: 1500 });
                 table.ajax.reload();
               } else {
                 Swal.fire({ icon: 'error', title: 'Error!', text: result.message });
               }
             },
             error: function() {
               Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred while deleting the post.' });
             }
           });
         }
       });
     });

     /* ---------- Duplicate post ---------- */
     $(document).on('click', '.duplicate-blog', function(e) {
       e.preventDefault();
       var blogId = $(this).data('id');

       Swal.fire({
         title: 'Duplicate this post?',
         text: 'A copy will be created as a draft.',
         icon: 'question',
         showCancelButton: true,
         confirmButtonColor: '#3085d6',
         cancelButtonColor: '#d33',
         confirmButtonText: 'Yes, duplicate it!'
       }).then((result) => {
         if (result.isConfirmed) {
           $.ajax({
             url: 'actions/blog_actions.php',
             type: 'POST',
             data: { action: 'duplicate_blog', id: blogId },
             success: function(response) {
               var result = typeof response === 'string' ? JSON.parse(response) : response;
               if (result.success) {
                 Swal.fire({ icon: 'success', title: 'Duplicated!', text: result.message, showConfirmButton: false, timer: 1500 });
                 table.ajax.reload();
               } else {
                 Swal.fire({ icon: 'error', title: 'Error!', text: result.message });
               }
             },
             error: function() {
               Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred while duplicating the post.' });
             }
           });
         }
       });
     });

     /* ---------- View post ---------- */
     $(document).on('click', '.view-blog', function(e) {
       e.preventDefault();
       var blogId = $(this).data('id');

       $('#viewBlogBody').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
       $('#viewBlogModal').modal('show');

       $.ajax({
         url: 'actions/blog_actions.php',
         type: 'POST',
         data: { action: 'get_blog', id: blogId },
         success: function(response) {
           var result = typeof response === 'string' ? JSON.parse(response) : response;
           if (result.success && result.blog) {
             var b = result.blog;
             var authorName = 'N/A';
             if (b.first_name || b.last_name) {
               authorName = (b.first_name || '') + ' ' + (b.last_name || '');
             } else if (b.username) {
               authorName = b.username;
             }
             var dateValue = b.published_at || b.created_at;
             var html = '';
             if (b.featured_image) {
               html += '<img src="' + b.featured_image + '" class="img-fluid rounded mb-3" alt="featured">';
             }
             html += '<span class="badge bg-light-info text-info mb-2">' + escapeHtml(b.category || 'General') + '</span> ';
             html += '<span class="badge bg-light-success text-success mb-2">' + escapeHtml(b.status || 'draft') + '</span>';
             html += '<h4>' + escapeHtml(b.title) + '</h4>';
             html += '<p class="text-muted small mb-3"><i class="ti ti-user me-1"></i>' + escapeHtml(authorName) +
                     ' &nbsp;|&nbsp; <i class="ti ti-calendar me-1"></i>' + (dateValue ? dateValue : 'Not published') +
                     ' &nbsp;|&nbsp; <i class="ti ti-eye me-1"></i>' + (b.views_count || 0) + ' views</p>';
             if (b.excerpt) {
               html += '<p class="fw-semibold text-secondary">' + escapeHtml(b.excerpt) + '</p>';
             }
             html += '<hr><p style="white-space: pre-wrap;">' + escapeHtml(b.content || '') + '</p>';
             if (b.tags) {
               html += '<hr><p class="small"><strong>Tags:</strong> ' + escapeHtml(b.tags) + '</p>';
             }
             if (b.meta_title || b.meta_description) {
               html += '<details class="mt-3"><summary class="small text-muted">SEO details</summary>';
               if (b.meta_title) html += '<p class="small mt-2 mb-1"><strong>Meta Title:</strong> ' + escapeHtml(b.meta_title) + '</p>';
               if (b.meta_description) html += '<p class="small"><strong>Meta Description:</strong> ' + escapeHtml(b.meta_description) + '</p>';
               html += '</details>';
             }
             $('#viewBlogBody').html(html);
           } else {
             $('#viewBlogBody').html('<div class="text-danger">Failed to load blog post.</div>');
           }
         },
         error: function() {
           $('#viewBlogBody').html('<div class="text-danger">Failed to load blog post.</div>');
         }
       });
     });

     /* ---------- Export CSV ---------- */
     $('#exportBlogBtn').on('click', function() {
       // Build export URL with current active filters
       var params = $.param(activeFilters);
       window.location.href = 'actions/export_blog.php?' + params;
     });

     // Simple HTML escape for the view modal
     function escapeHtml(str) {
       if (str === null || str === undefined) return '';
       return String(str)
         .replace(/&/g, '&amp;')
         .replace(/</g, '&lt;')
         .replace(/>/g, '&gt;')
         .replace(/"/g, '&quot;')
         .replace(/'/g, '&#039;');
     }
   });
 </script>
</body>

</html>
