<!-- View Curriculum Modal -->
<div class="modal fade" id="view-curriculum-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5>Curriculum Details</h5><a href="#" class="btn-close" data-bs-dismiss="modal"></a></div>
      <div class="modal-body">
        <p><strong>Course:</strong> <span id="view-cur-course"></span></p>
        <p><strong>Year:</strong> <span id="view-cur-year"></span></p>
        <p><strong>Semester:</strong> <span id="view-cur-semester"></span></p>
        <p><strong>Status:</strong> <span id="view-cur-status"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Add Curriculum Modal -->
<div class="modal fade" id="add-curriculum-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5>Add Curriculum</h5><a href="#" class="btn-close" data-bs-dismiss="modal"></a></div>
      <div class="modal-body">
        <form id="add-curriculum-form">
          <div class="mb-3"><label>Course</label><input type="text" class="form-control" id="add-cur-course" required></div>
          <div class="mb-3"><label>Year</label><input type="text" class="form-control" id="add-cur-year" required></div>
          <div class="mb-3"><label>Semester</label><input type="text" class="form-control" id="add-cur-semester" required></div>
          <div class="mb-3"><label>Status</label>
            <select class="form-select" id="add-cur-status" required>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
          <button class="btn btn-primary" type="submit">Add</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Edit Curriculum Modal -->
<div class="modal fade" id="edit-curriculum-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5>Edit Curriculum</h5><a href="#" class="btn-close" data-bs-dismiss="modal"></a></div>
      <div class="modal-body">
        <form id="edit-curriculum-form">
          <input type="hidden" id="edit-cur-id">
          <div class="mb-3"><label>Course</label><input type="text" class="form-control" id="edit-cur-course" required></div>
          <div class="mb-3"><label>Year</label><input type="text" class="form-control" id="edit-cur-year" required></div>
          <div class="mb-3"><label>Semester</label><input type="text" class="form-control" id="edit-cur-semester" required></div>
          <div class="mb-3"><label>Status</label>
            <select class="form-select" id="edit-cur-status" required>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
          <button class="btn btn-success" type="submit">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</div>
