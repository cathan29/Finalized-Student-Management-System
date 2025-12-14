<header class="p-4 pb-3 d-flex justify-content-between align-items-center">
  <div>
    <h4 class="fw-bold" style="color: var(--primary); margin: 0;">Course Management</h4>
    <p class="text-muted mb-0" style="margin-top: 0.3rem;">Manage academic programs and courses</p>
  </div>
  
  <div class="d-flex gap-2 align-items-center">
      <div class="input-group" style="width: 280px;">
        <input type="text" id="course-search" class="form-control" placeholder="Search course code...">
        <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
      </div>

      <button class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#filterPanel" title="Filter by Department">
        <i class="bi bi-funnel"></i> Filters
      </button>

      <button id="export-csv-btn" class="btn btn-outline-secondary" title="Export to CSV">
        <i class="bi bi-file-earmark-csv"></i> CSV
      </button>

      <button id="add-row-btn" class="btn btn-primary d-flex align-items-center">
        <i class="bi bi-plus-lg me-2"></i>Add Course
      </button>
  </div>
</header>

<!-- Advanced Filters Panel -->
<div class="p-4 pb-0">
  <div class="collapse" id="filterPanel">
    <div class="glass-card mb-3 p-3">
      <div class="row g-2">
        <div class="col-md-9">
          <label class="form-label small mb-1" style="font-weight: 600;">Department</label>
          <select id="filter-department" class="form-select form-select-sm">
            <option value="">All Departments</option>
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
            <th>Code</th>
            <th>Description</th>
            <th>Department</th>
            <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="4" class="text-center p-3 text-secondary">Loading courses...</td></tr>
      </tbody>
    </table>
  </div>
</main>

<div class="modal fade" id="courseModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Course Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="formError" class="alert alert-danger d-none" role="alert"></div>
        <form id="courseForm" novalidate>
          <input type="hidden" id="edit_id">
          <div class="mb-3">
            <label for="c_code">Course Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="code" id="c_code" required placeholder="e.g., BSIT" pattern="^[a-zA-Z0-9\s-]+$" title="Only letters, numbers, spaces and hyphens allowed">
            <div class="invalid-feedback">Course code is required and must contain only letters, numbers, spaces, and hyphens</div>
          </div>
          <div class="mb-3">
            <label for="c_desc">Description <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="description" id="c_desc" required placeholder="e.g., Bachelor of Science in Information Technology">
            <div class="invalid-feedback">Description is required and must be at least 5 characters</div>
          </div>
          <div class="mb-3">
            <label for="c_dept">Department <span class="text-danger">*</span></label>
            <select class="form-select" name="department_id" id="c_dept" required>
                <option value="">Select a department</option>
            </select>
            <div class="invalid-feedback">Please select a department</div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="saveBtn" class="btn btn-primary">Save Course</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Fix Modal
    const modalEl = document.getElementById('courseModal'); document.body.appendChild(modalEl);
    const modal = new bootstrap.Modal(modalEl);
    
    const url = "/mvc/public/ajax/course_ajax.php";
    let isEditing = false, searchTimer;

    // SEARCH LOGIC
    document.getElementById('course-search').addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadTable(e.target.value), 300);
    });

    // LOAD TABLE
    function loadTable(keyword='') {
        fetch(url + "?search=" + keyword).then(r=>r.json()).then(res => {
            const tbody = document.getElementById('tblBody');
            if(!res.data || res.data.length===0) { 
                tbody.innerHTML='<tr><td colspan="4" class="text-center p-4 text-secondary fst-italic">No courses found matching your search.</td></tr>'; 
                return; 
            }
            tbody.innerHTML = res.data.map(r => `
                <tr>
                    <td><span class="badge bg-primary text-white border border-primary px-3 py-2">${r.code}</span></td>
                    <td class="fw-bold">${r.description}</td>
                    <td><span class="badge bg-secondary text-light">${r.dept_code || 'N/A'}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit me-1" data-r='${JSON.stringify(r)}'><i class="bi bi-pencil-fill"></i></button>
                        <button class="btn btn-sm btn-danger del" data-id="${r.id}"><i class="bi bi-trash-fill"></i></button>
                    </td>
                </tr>`).join('');
        });
    }
    loadTable();

    // LOAD DEPTS
    const depts = await fetch(url + "?get_depts=1").then(r=>r.json());
    if(depts.data) {
        document.getElementById('c_dept').innerHTML = '<option value="" disabled selected>Select Department</option>' + 
        depts.data.map(d=>`<option value="${d.id}">${d.name}</option>`).join('');
    }

    // CRUD EVENTS
    function validateCourseForm() {
        const errors = [];
        
        // Validate course code
        const code = document.getElementById('c_code').value.trim();
        if (!code) {
            errors.push('Course code is required');
            document.getElementById('c_code').classList.add('is-invalid');
        } else if (!/^[a-zA-Z0-9\s-]+$/.test(code)) {
            errors.push('Course code can only contain letters, numbers, spaces, and hyphens');
            document.getElementById('c_code').classList.add('is-invalid');
        } else {
            document.getElementById('c_code').classList.remove('is-invalid');
        }
        
        // Validate description
        const desc = document.getElementById('c_desc').value.trim();
        if (!desc) {
            errors.push('Description is required');
            document.getElementById('c_desc').classList.add('is-invalid');
        } else if (desc.length < 5) {
            errors.push('Description must be at least 5 characters long');
            document.getElementById('c_desc').classList.add('is-invalid');
        } else {
            document.getElementById('c_desc').classList.remove('is-invalid');
        }
        
        // Validate department
        const dept = document.getElementById('c_dept').value;
        if (!dept) {
            errors.push('Please select a department');
            document.getElementById('c_dept').classList.add('is-invalid');
        } else {
            document.getElementById('c_dept').classList.remove('is-invalid');
        }
        
        return errors;
    }

    document.getElementById('add-row-btn').onclick = () => { 
        isEditing=false; 
        document.getElementById('courseForm').reset(); 
        document.getElementById('formError').classList.add('d-none');
        document.querySelector('.modal-title').innerText = "Add New Course";
        modal.show(); 
    };

    document.getElementById('saveBtn').onclick = async () => {
        const errors = validateCourseForm();
        const errorDiv = document.getElementById('formError');
        
        if (errors.length > 0) {
            errorDiv.innerHTML = '<strong>Please fix the following errors:</strong><ul class="mb-0 mt-2">' + 
                                errors.map(e => `<li>${e}</li>`).join('') + 
                                '</ul>';
            errorDiv.classList.remove('d-none');
            return;
        }
        
        errorDiv.classList.add('d-none');
        
        const fd = new FormData(document.getElementById('courseForm'));
        fd.append("action", isEditing ? "update" : "create");
        if(isEditing) fd.append("id", document.getElementById('edit_id').value);
        
        const res = await fetch(url, {method:"POST", body:fd}).then(r=>r.json());
        if(res.status==='success'){ 
            modal.hide(); 
            loadTable(); 
        } else { 
            errorDiv.innerHTML = '<strong>Error:</strong> ' + (res.message || "Unable to save course");
            errorDiv.classList.remove('d-none');
        }
    };

    document.getElementById('tblBody').onclick = (e) => {
        if(e.target.closest('.del')) {
            if(confirm("Are you sure you want to delete this course?")) {
                const fd=new FormData(); fd.append("action","delete"); fd.append("id", e.target.closest('.del').dataset.id);
                fetch(url, {method:"POST", body:fd}).then(()=>loadTable());
            }
        }
        if(e.target.closest('.edit')) {
            const d = JSON.parse(e.target.closest('.edit').dataset.r);
            isEditing=true; 
            document.querySelector('.modal-title').innerText = "Edit Course";
            document.getElementById('edit_id').value=d.id;
            document.getElementById('c_code').value=d.code;
            document.getElementById('c_desc').value=d.description;
            document.getElementById('c_dept').value=d.department_id;
            modal.show();
        }
    }
});

// Load departments for filter dropdown
async function loadFilterDepartments() {
    try {
        const res = await fetch('/mvc/public/ajax/filter_ajax.php?action=get_departments').then(r => r.json());
        if (res.status === 'success') {
            const select = document.getElementById('filter-department');
            res.data.forEach(dept => {
                const option = document.createElement('option');
                option.value = dept.id;
                option.textContent = dept.name;
                select.appendChild(option);
            });
        }
    } catch (e) {
        console.error('Error loading departments:', e);
    }
}

// Apply filters
document.getElementById('apply-filters-btn')?.addEventListener('click', async function() {
    const deptId = document.getElementById('filter-department').value;

    const params = new URLSearchParams({
        action: 'filter_courses',
        department_id: deptId
    });

    try {
        const res = await fetch('/mvc/public/ajax/filter_ajax.php?' + params).then(r => r.json());
        if (res.status === 'success') {
            const tbody = document.getElementById('tblBody');
            tbody.innerHTML = '';

            if (res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center p-3 text-muted">No courses found matching filters</td></tr>';
                return;
            }

            res.data.forEach(course => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${course.code}</td>
                    <td>${course.description}</td>
                    <td>${course.department_name}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit" data-r='${JSON.stringify(course)}'><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger delete" data-id="${course.id}"><i class="bi bi-trash"></i></button>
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
    const deptId = document.getElementById('filter-department')?.value || '';

    const params = new URLSearchParams({
        action: 'export_courses_csv',
        department_id: deptId
    });

    window.location.href = '/mvc/public/ajax/export_ajax.php?' + params;
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    loadFilterDepartments();
});
</script>