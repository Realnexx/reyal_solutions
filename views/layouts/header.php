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
              <li class="pc-h-item d-md-none">
  <a href="javascript:void(0);" class="pc-head-link" data-bs-toggle="modal" data-bs-target="#mobileSearchModal">
    <i class="ti ti-search"></i>
  </a>
</li>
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

<!-- ================= MOBILE SEARCH MODAL ================= -->
<div class="modal fade" id="mobileSearchModal" tabindex="-1">
  <div class="modal-dialog modal-fullscreen-sm-down modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="ti ti-search"></i> Search Student
        </h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <!-- Search Input -->
        <div class="search-box position-relative mb-3">
         
          <input
            type="search"
            id="studentSearchMobile"
            class="form-control"
            placeholder="Search student ID or name..."
            autocomplete="off"
          />
          <div id="studentSuggestionsMobile" class="dropdown-menu w-100"></div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between gap-2">
          <button id="btnInfoMobile" class="btn btn-outline-primary w-100">
            <i class="ti ti-info-circle"></i> Info
          </button>
          <button id="btnEnrollMobile" class="btn btn-outline-success w-100">
            <i class="ti ti-school"></i> Enroll
          </button>
        </div>

        <div class="d-flex justify-content-between gap-2 mt-2">
          <button id="btnPaymentMobile" class="btn btn-outline-warning w-100">
            <i class="ti ti-cash"></i> Payment
          </button>
          <button id="btnRefreshMobile" class="btn btn-outline-secondary w-100">
            <i class="ti ti-refresh"></i> Clear
          </button>
        </div>

      </div>
    </div>
  </div>
</div>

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
/* ===== MOBILE SEARCH ===== */
const searchMobile = document.getElementById("studentSearchMobile");
const suggestionMobile = document.getElementById("studentSuggestionsMobile");

/* Show all on focus */
searchMobile.addEventListener("focus", () => renderMobileSuggestions(students));

searchMobile.addEventListener("input", () => {
  const key = searchMobile.value.toLowerCase();
  renderMobileSuggestions(
    students.filter(s =>
      s.name.toLowerCase().includes(key) ||
      s.id.toLowerCase().includes(key)
    )
  );
});

function renderMobileSuggestions(list) {
  suggestionMobile.innerHTML = "";
  if (!list.length) {
    suggestionMobile.innerHTML =
      `<div class="dropdown-item text-muted">No student found</div>`;
  } else {
    list.forEach(s => {
      suggestionMobile.innerHTML += `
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
  suggestionMobile.classList.add("show");
}

/* Select student (shared) */
document.addEventListener("click", e => {
  const item = e.target.closest(".student-item");
  if (!item) return;

  e.preventDefault();
  selectedStudent = {
    id: item.dataset.id,
    name: item.dataset.name,
    course: item.dataset.course,
    year: item.dataset.year
  };

  if (searchMobile) {
    searchMobile.value = `${selectedStudent.name} (${selectedStudent.id})`;
    suggestionMobile.classList.remove("show");
  }

  if (searchInput) {
    searchInput.value = `${selectedStudent.name} (${selectedStudent.id})`;
    suggestionBox.classList.remove("show");
  }
});

/* Mobile Buttons */
btnInfoMobile.onclick = () => {
  if (!requireStudent()) return;
  alert(`INFO\n${selectedStudent.name}`);
};
btnEnrollMobile.onclick = () => {
  if (!requireStudent()) return;
  alert(`Enroll ${selectedStudent.name}`);
};
btnPaymentMobile.onclick = () => {
  if (!requireStudent()) return;
  alert(`Payment for ${selectedStudent.name}`);
};
btnRefreshMobile.onclick = () => {
  selectedStudent = null;
  searchMobile.value = "";
  alert("Selection cleared");
};
</script>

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
