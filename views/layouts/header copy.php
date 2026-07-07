<!-- ================= HEADER START ================= -->
<header class="pc-header">
  <div class="header-wrapper">

 <!-- [Mobile Media Block] start -->
<div class="me-auto pc-mob-drp">
  <ul class="list-unstyled">
    <li class="pc-h-item pc-sidebar-collapse">
      <a href="javascript:void(0);" class="pc-head-link ms-0" id="sidebar-hide">
        <i class="ti ti-menu-2"></i>
      </a>
    </li>
    <li class="pc-h-item pc-sidebar-popup">
      <a href="javascript:void(0);" class="pc-head-link ms-0" id="mobile-collapse">
        <i class="ti ti-menu-2"></i>
      </a>
    </li>
  </ul>
</div>
<!-- [Mobile Media Block end] -->

    <!-- ================= SEARCH + ACTIONS ================= -->
    <div class="pc-search d-none d-md-flex align-items-center ms-3 gap-2">

      <div class="search-box position-relative">
        <i class="ti ti-search search-icon"></i>
        <input
          type="search"
          id="studentSearch"
          class="form-control"
          placeholder="Search student ID or name..."
          autocomplete="off"
        />
        <div id="studentSuggestions" class="dropdown-menu w-100"></div>
      </div>

      <div class="btn-group">
        <button id="btnInfo" class="btn btn-light" title="Student Info">
          <i class="ti ti-info-circle"></i>
        </button>
        <button id="btnEnroll" class="btn btn-light" title="Enroll">
          <i class="ti ti-school"></i>
        </button>
        <button id="btnPayment" class="btn btn-light" title="Payment">
          <i class="ti ti-cash"></i>
        </button>
        <button id="btnRefresh" class="btn btn-light" title="Refresh">
          <i class="ti ti-refresh"></i>
        </button>
      </div>
    </div>

    <!-- ================= RIGHT HEADER ================= -->
    <div class="ms-auto">
      <ul class="list-unstyled">
        <li class="dropdown pc-h-item header-user-profile">
          <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown">
            <img src="assets/images/user/avatar-2.jpg" class="user-avtar">
            <span>Stebin Ben</span>
          </a>
          <div class="dropdown-menu dropdown-user-profile dropdown-menu-end">
            <a href="profile.php" class="dropdown-item">
              <i class="ti ti-user"></i> Profile
            </a>
            <a href="logout.php" class="dropdown-item">
              <i class="ti ti-power"></i> Logout
            </a>
          </div>
        </li>
      </ul>
    </div>

  </div>
</header>
<!-- ================= HEADER END ================= -->


<!-- ================= CSS ================= -->
<style>
.search-box {
  position: relative;
}
.search-icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #888;
}
#studentSearch {
  padding-left: 40px;
  min-width: 260px;
  border-radius: 8px;
}
#studentSuggestions {
  max-height: 260px;
  overflow-y: auto;
  border-radius: 8px;
}
.student-item:hover {
  background: #f4f6f9;
}
</style>

<!-- ================= JS (DUMMY LOGIC) ================= -->
<script>
/* ---------- Dummy Student Data ---------- */
const students = [
  { id: "2024-001", name: "Juan Dela Cruz", course: "BSIT", year: "1st Year" },
  { id: "2024-002", name: "Maria Santos", course: "BSCS", year: "2nd Year" },
  { id: "2024-003", name: "Pedro Reyes", course: "BSA", year: "3rd Year" },
  { id: "2024-004", name: "Ana Lim", course: "BSBA", year: "1st Year" }
];

let selectedStudent = null;

const searchInput = document.getElementById("studentSearch");
const suggestionBox = document.getElementById("studentSuggestions");

/* ---------- Show Suggestions ---------- */
searchInput.addEventListener("focus", () => renderSuggestions(students));

searchInput.addEventListener("input", () => {
  const keyword = searchInput.value.toLowerCase();
  const filtered = students.filter(s =>
    s.name.toLowerCase().includes(keyword) ||
    s.id.toLowerCase().includes(keyword)
  );
  renderSuggestions(filtered);
});

/* ---------- Render Dropdown ---------- */
function renderSuggestions(list) {
  suggestionBox.innerHTML = "";
  if (!list.length) {
    suggestionBox.innerHTML =
      `<div class="dropdown-item text-muted">No student found</div>`;
  } else {
    list.forEach(s => {
      suggestionBox.innerHTML += `
        <a href="#" class="dropdown-item student-item"
          data-id="${s.id}"
          data-name="${s.name}"
          data-course="${s.course}"
          data-year="${s.year}">
          <strong>${s.name}</strong><br>
          <small>${s.id} • ${s.course} • ${s.year}</small>
        </a>`;
    });
  }
  suggestionBox.classList.add("show");
}

/* ---------- Select Student ---------- */
document.addEventListener("click", e => {
  const item = e.target.closest(".student-item");
  if (item) {
    e.preventDefault();
    selectedStudent = {
      id: item.dataset.id,
      name: item.dataset.name,
      course: item.dataset.course,
      year: item.dataset.year
    };
    searchInput.value = `${selectedStudent.name} (${selectedStudent.id})`;
    suggestionBox.classList.remove("show");
  } else if (!e.target.closest(".search-box")) {
    suggestionBox.classList.remove("show");
  }
});

/* ---------- Button Actions ---------- */
function requireStudent() {
  if (!selectedStudent) {
    alert("Please select a student first.");
    return false;
  }
  return true;
}

btnInfo.onclick = () => {
  if (!requireStudent()) return;
  alert(`STUDENT INFO\n\n${selectedStudent.name}\n${selectedStudent.course}\n${selectedStudent.year}`);
};

btnEnroll.onclick = () => {
  if (!requireStudent()) return;
  alert(`Enroll ${selectedStudent.name}`);
};

btnPayment.onclick = () => {
  if (!requireStudent()) return;
  alert(`Payment for ${selectedStudent.name}`);
};

btnRefresh.onclick = () => {
  selectedStudent = null;
  searchInput.value = "";
  alert("Selection cleared");
};
</script>
