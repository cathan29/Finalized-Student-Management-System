<header class="p-4 pb-3 d-flex justify-content-between align-items-center">
  <div>
    <h4 class="fw-bold" style="color: var(--primary); margin: 0;">Curriculum Management</h4>
    <p class="text-muted mb-0" style="margin-top: 0.3rem;">Manage course subjects and learning paths</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <div class="input-group" style="width: 280px;">
      <input type="text" id="curriculum-search" class="form-control" placeholder="Search subject...">
      <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
    </div>
    <button class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#filterPanel" title="Advanced Filters">
      <i class="bi bi-funnel"></i> Filters
    </button>
    <button id="export-csv-btn" class="btn btn-outline-secondary" title="Export to CSV">
      <i class="bi bi-file-earmark-csv"></i> CSV
    </button>
    <button id="add-row-btn" class="btn btn-primary d-flex align-items-center">
      <i class="bi bi-plus-lg me-2"></i>Add Subject
    </button>
  </div>
</header>

<!-- Advanced Filters Panel -->
<div class="p-4 pb-0">
  <div class="collapse" id="filterPanel">
    <div class="glass-card mb-3 p-3">
      <div class="row g-2">
        <div class="col-md-3">
          <label class="form-label small mb-1" style="font-weight: 600;">Course</label>
          <select id="filter-course" class="form-select form-select-sm">
            <option value="">All Courses</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1" style="font-weight: 600;">Year Level</label>
          <select id="filter-year" class="form-select form-select-sm">
            <option value="">All Years</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1" style="font-weight: 600;">Semester</label>
          <select id="filter-semester" class="form-select form-select-sm">
            <option value="">All Semesters</option>
            <option value="1st Sem">1st Sem</option>
            <option value="2nd Sem">2nd Sem</option>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button id="apply-filters-btn" class="btn btn-sm btn-primary w-100">
            <i class="bi bi-check-circle me-1"></i>Apply Filters
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<main class="p-4">
  <div class="glass-card table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <th>Subject Name</th>
          <th>Course</th>
          <th>Level / Sem</th>
          <th>Status</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="5" class="text-center p-3">Loading data...</td></tr>
      </tbody>
    </table>
  </div>
</main>

<div class="modal fade" id="currModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Curriculum Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="formError" class="alert alert-danger d-none" role="alert"></div>
        <form id="currForm" novalidate>
          <input type="hidden" id="edit_id">

          <div class="row mb-3">
              <div class="col-md-6">
                <label for="c_name">Subject Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="c_name" placeholder="e.g. Programming 1" pattern="^[a-zA-Z0-9\s'-]+$" title="Only letters, numbers, spaces, hyphens and apostrophes allowed" required>
                <div class="invalid-feedback">Subject name is required and can only contain letters, numbers, spaces, hyphens and apostrophes</div>
              </div>
              <div class="col-md-6">
                <label for="c_course">Course <span class="text-danger">*</span></label>
                <select class="form-select" name="course_id" id="c_course" required>
                    <option value="">Select a course</option>
                </select>
                <div class="invalid-feedback">Please select a course</div>
              </div>
          </div>

          <div class="row mb-3">
              <div class="col-md-6">
                <label for="c_year">Year Level</label>
                <select class="form-select" name="year_level" id="c_year">
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="c_sem">Semester</label>
                <select class="form-select" name="semester" id="c_sem">
                    <option value="1st Sem">1st Sem</option>
                    <option value="2nd Sem">2nd Sem</option>
                    <option value="Summer">Summer</option>
                </select>
              </div>
          </div>

          <div class="row mb-3">
              <div class="col-md-8">
                <label for="c_desc">Description</label>
                <input type="text" class="form-control" name="description" id="c_desc" placeholder="Subject Description">
              </div>
              <div class="col-md-4">
                <label for="c_status">Status</label>
                <select class="form-select" name="status" id="c_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
              </div>
          </div>

        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="saveBtn" class="btn btn-primary">Save Subject</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // FIX: Move modal to body
    const modalEl = document.getElementById('currModal');
    document.body.appendChild(modalEl);
    
    const url = "/mvc/public/ajax/curriculum_ajax.php";
    const modal = new bootstrap.Modal(modalEl);
    let isEditing = false;

    // 1. Load Courses Dropdown
    async function loadCourses() {
        try {
            const res = await fetch(url + "?get_courses=1").then(r => r.json());
            const select = document.getElementById('c_course');
            if (res.data && res.data.length > 0) {
                select.innerHTML = '<option value="" disabled selected>Select Course</option>' + 
                res.data.map(c => `<option value="${c.id}">${c.code} - ${c.description}</option>`).join('');
            } else {
                select.innerHTML = '<option value="" disabled>No Courses Found</option>';
            }
        } catch (e) { console.error(e); }
    }
    loadCourses();

    // 2. Load Table
    function loadTable() {
        fetch(url).then(r => r.json()).then(res => {
            if (!res.data) return;
            document.getElementById('tblBody').innerHTML = res.data.map(r => `
                <tr>
                    <td class="fw-bold text-white">${r.name}</td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary">${r.course_code}</span></td>
                    <td>${r.year_level} - ${r.semester}</td>
                    <td>
                        <span class="badge ${r.status === 'Active' ? 'bg-success' : 'bg-secondary'}">${r.status}</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit" data-r='${JSON.stringify(r)}'>Edit</button>
                        <button class="btn btn-sm btn-danger del" data-id="${r.id}">Del</button>
                    </td>
                </tr>`).join('');
        });
    }
    loadTable();

    function validateCurriculumForm() {
        const errors = [];
        
        // Validate subject name
        const name = document.getElementById('c_name').value.trim();
        if (!name) {
            errors.push('Subject name is required');
            document.getElementById('c_name').classList.add('is-invalid');
        } else if (!/^[a-zA-Z0-9\s'-]+$/.test(name)) {
            errors.push('Subject name can only contain letters, numbers, spaces, hyphens and apostrophes');
            document.getElementById('c_name').classList.add('is-invalid');
        } else {
            document.getElementById('c_name').classList.remove('is-invalid');
        }
        
        // Validate course selection
        const course = document.getElementById('c_course').value;
        if (!course) {
            errors.push('Please select a course');
            document.getElementById('c_course').classList.add('is-invalid');
        } else {
            document.getElementById('c_course').classList.remove('is-invalid');
        }
        
        // Validate description (optional but if filled must have min length)
        const desc = document.getElementById('c_desc').value.trim();
        if (desc && desc.length < 3) {
            errors.push('Description must be at least 3 characters if provided');
            document.getElementById('c_desc').classList.add('is-invalid');
        } else {
            document.getElementById('c_desc').classList.remove('is-invalid');
        }
        
        return errors;
    }

    // 3. Add Button
    document.getElementById('add-row-btn').onclick = () => { 
        isEditing = false; 
        document.getElementById('currForm').reset(); 
        document.getElementById('formError').classList.add('d-none');
        document.querySelector('.modal-title').innerText = "Add New Subject";
        loadCourses();
        modal.show(); 
    };

    // 4. Save Button
    document.getElementById('saveBtn').onclick = async () => {
        const errors = validateCurriculumForm();
        const errorDiv = document.getElementById('formError');
        
        if (errors.length > 0) {
            errorDiv.innerHTML = '<strong>Please fix the following errors:</strong><ul class="mb-0 mt-2">' + 
                                errors.map(e => `<li>${e}</li>`).join('') + 
                                '</ul>';
            errorDiv.classList.remove('d-none');
            return;
        }
        
        errorDiv.classList.add('d-none');

        const btn = document.getElementById('saveBtn');
        btn.disabled = true; 
        btn.innerText = "Saving...";
        
        const fd = new FormData(document.getElementById('currForm'));
        fd.append("action", isEditing ? "update" : "create");
        if (isEditing) fd.append("id", document.getElementById('edit_id').value);
        
        try {
            const res = await fetch(url, {method: "POST", body: fd}).then(r => r.json());
            if (res.status === 'success') {
                modal.hide(); 
                loadTable();
            } else {
                errorDiv.innerHTML = '<strong>Error:</strong> ' + (res.message || "Unable to save subject");
                errorDiv.classList.remove('d-none');
            }
        } catch (e) { 
            errorDiv.innerHTML = '<strong>Error:</strong> Network error occurred';
            errorDiv.classList.remove('d-none');
        } 
        finally { 
            btn.disabled = false; 
            btn.innerText = "Save Subject"; 
        }
    };

    // 5. Edit & Delete
    document.getElementById('tblBody').onclick = (e) => {
        if (e.target.classList.contains('del') && confirm("Delete?")) {
            const fd = new FormData(); fd.append("action", "delete"); fd.append("id", e.target.dataset.id);
            fetch(url, {method: "POST", body: fd}).then(() => loadTable());
        }
        if (e.target.classList.contains('edit')) {
            const d = JSON.parse(e.target.dataset.r);
            isEditing = true; 
            document.getElementById('edit_id').value = d.id;
            
            document.getElementById('c_name').value = d.name;
            document.getElementById('c_desc').value = d.description;
            document.getElementById('c_year').value = d.year_level;
            document.getElementById('c_sem').value = d.semester;
            document.getElementById('c_status').value = d.status;

            loadCourses().then(() => {
                document.getElementById('c_course').value = d.course_id; 
                document.querySelector('.modal-title').innerText = "Edit Subject";
                modal.show();
            });
        }
    }
});

// Load courses for filter dropdown
async function loadFilterCourses() {
    try {
        const res = await fetch('/mvc/public/ajax/filter_ajax.php?action=get_courses').then(r => r.json());
        if (res.status === 'success') {
            const select = document.getElementById('filter-course');
            res.data.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.code;
                select.appendChild(option);
            });
        }
    } catch (e) {
        console.error('Error loading courses:', e);
    }
}

// Apply filters
document.getElementById('apply-filters-btn')?.addEventListener('click', async function() {
    const courseId = document.getElementById('filter-course').value;
    const yearLevel = document.getElementById('filter-year').value;
    const semester = document.getElementById('filter-semester').value;

    const params = new URLSearchParams({
        action: 'filter_curriculum',
        course_id: courseId,
        year_level: yearLevel,
        semester: semester
    });

    try {
        const res = await fetch('/mvc/public/ajax/filter_ajax.php?' + params).then(r => r.json());
        if (res.status === 'success') {
            const tbody = document.getElementById('tblBody');
            tbody.innerHTML = '';

            if (res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center p-3 text-muted">No subjects found matching filters</td></tr>';
                return;
            }

            res.data.forEach(curriculum => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${curriculum.name}</td>
                    <td>${curriculum.course_code}</td>
                    <td>${curriculum.year_level} / ${curriculum.semester}</td>
                    <td><span class="badge ${curriculum.statusClass}">${curriculum.status}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit" data-r='${JSON.stringify(curriculum)}'><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger delete" data-id="${curriculum.id}"><i class="bi bi-trash"></i></button>
                    </td>
                `;
                tbody.appendChild(row);
            });

            // Re-attach event listeners
            tblBody.addEventListener('click', tableEvents);
        }
    } catch (e) {
        console.error('Filter error:', e);
        alert('Error applying filters');
    }
});

// Export to CSV
document.getElementById('export-csv-btn')?.addEventListener('click', function() {
    const courseId = document.getElementById('filter-course')?.value || '';
    const yearLevel = document.getElementById('filter-year')?.value || '';
    const semester = document.getElementById('filter-semester')?.value || '';

    const params = new URLSearchParams({
        action: 'export_curriculum_csv',
        course_id: courseId,
        year_level: yearLevel,
        semester: semester
    });

    window.location.href = '/mvc/public/ajax/export_ajax.php?' + params;
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    loadFilterCourses();
});
</script>