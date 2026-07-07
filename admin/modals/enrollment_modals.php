<!-- View Enrollment Modal -->
<div class="modal fade" id="view-enrollment-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5>Enrollment Details</h5><a href="#" class="btn-close" data-bs-dismiss="modal"></a></div>
      <div class="modal-body">
        <p><strong>Student:</strong> <span id="view-enroll-student"></span></p>
        <p><strong>Course:</strong> <span id="view-enroll-course"></span></p>
        <p><strong>Year:</strong> <span id="view-enroll-year"></span></p>
        <p><strong>Semester:</strong> <span id="view-enroll-semester"></span></p>
        <p><strong>Status:</strong> <span id="view-enroll-status"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Add Enrollment Modal -->
<div class="modal fade" id="add-enrollment-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5>Add Enrollment</h5><a href="#" class="btn-close" data-bs-dismiss="modal"></a></div>
      <div class="modal-body">
        <form id="add-enrollment-form">
          <div class="mb-3"><label>Student Name</label><input type="text" class="form-control" id="add-enroll-student" required></div>
          <div class="mb-3"><label>Course</label><input type="text" class="form-control" id="add-enroll-course" required></div>
          <div class="mb-3"><label>Year</label><input type="text" class="form-control" id="add-enroll-year" required></div>
          <div class="mb-3"><label>Semester</label><input type="text" class="form-control" id="add-enroll-semester" required></div>
          <div class="mb-3"><label>Status</label>
            <select class="form-select" id="add-enroll-status" required>
              <option value="Enrolled">Enrolled</option>
              <option value="Pending">Pending</option>
              <option value="Dropped">Dropped</option>
            </select>
          </div>
          <button class="btn btn-primary" type="submit">Add</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Edit Enrollment Modal -->
<div class="modal fade" id="edit-enrollment-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5>Edit Enrollment</h5><a href="#" class="btn-close" data-bs-dismiss="modal"></a></div>
      <div class="modal-body">
        <form id="edit-enrollment-form">
          <input type="hidden" id="edit-enroll-id">
          <div class="mb-3"><label>Student Name</label><input type="text" class="form-control" id="edit-enroll-student" required></div>
          <div class="mb-3"><label>Course</label><input type="text" class="form-control" id="edit-enroll-course" required></div>
          <div class="mb-3"><label>Year</label><input type="text" class="form-control" id="edit-enroll-year" required></div>
          <div class="mb-3"><label>Semester</label><input type="text" class="form-control" id="edit-enroll-semester" required></div>
          <div class="mb-3"><label>Status</label>
            <select class="form-select" id="edit-enroll-status" required>
              <option value="Enrolled">Enrolled</option>
              <option value="Pending">Pending</option>
              <option value="Dropped">Dropped</option>
            </select>
          </div>
          <button class="btn btn-success" type="submit">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</div>
