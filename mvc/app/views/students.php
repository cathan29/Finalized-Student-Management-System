<header class="p-4 pb-3 d-flex justify-content-between align-items-center">
  <div>
    <h4 class="fw-bold" style="color: var(--primary); margin: 0;">Student Management</h4>
    <p class="text-muted mb-0" style="margin-top: 0.3rem;">Manage student records and enrollments</p>
  </div>
  
  <div class="d-flex gap-2 align-items-center">
      <div class="input-group" style="width: 280px;">
          <input type="text" id="table-search" class="form-control" placeholder="Search by name or ID...">
          <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
      </div>
      
      <button class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#filterPanel" title="Advanced Filters">
        <i class="bi bi-funnel"></i> Filters
      </button>

      <button id="export-csv-btn" class="btn btn-outline-secondary" title="Export to CSV">
        <i class="bi bi-file-earmark-csv"></i> CSV
      </button>

      <button id="export-pdf-btn" class="btn btn-outline-secondary" title="Export to PDF">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </button>
      
      <button id="add-row-btn" class="btn btn-primary d-flex align-items-center">
        <i class="bi bi-plus-lg me-2"></i>Add Student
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
          <label class="form-label small mb-1" style="font-weight: 600;">Status</label>
          <select id="filter-status" class="form-select form-select-sm">
            <option value="">All Status</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
            <option value="Graduated">Graduated</option>
            <option value="Dropped">Dropped</option>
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
          <th>ID</th>
          <th>Full Name</th>
          <th>Course</th>
          <th>Year</th>
          <th>Status</th>
          <th>Address</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="6" class="text-center p-3 text-secondary">Loading data...</td></tr>
      </tbody>
    </table>
  </div>
</main>

<div class="modal fade" id="studentModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Student Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="formError" class="alert alert-danger d-none" role="alert"></div>
        <form id="studentForm" novalidate>
          <input type="hidden" id="edit_id">
          <div class="row mb-3">
              <div class="col-md-6">
                <label for="s_first_name">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="first_name" id="s_first_name" placeholder="Enter first name" pattern="^[a-zA-Z\s'-]+$" title="Only letters, spaces, hyphens and apostrophes allowed" required>
                <div class="invalid-feedback">First name is required and must contain only letters</div>
              </div>
              <div class="col-md-6">
                <label for="s_middle_name">Middle Name</label>
                <input type="text" class="form-control" name="middle_name" id="s_middle_name" placeholder="Enter middle name (optional)" pattern="^[a-zA-Z\s'-]*$">
                <div class="invalid-feedback">Middle name must contain only letters</div>
              </div>
          </div>
          <div class="row mb-3">
              <div class="col-md-8">
                <label for="s_last_name">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="last_name" id="s_last_name" placeholder="Enter last name" pattern="^[a-zA-Z\s'-]+$" title="Only letters, spaces, hyphens and apostrophes allowed" required>
                <div class="invalid-feedback">Last name is required and must contain only letters</div>
              </div>
              <div class="col-md-4">
                <label for="s_suffix">Suffix</label>
                <input type="text" class="form-control" name="suffix" id="s_suffix" placeholder="Jr., Sr., III (optional)" pattern="^[a-zA-Z.,\s]*$">
                <div class="invalid-feedback">Suffix format is invalid</div>
              </div>
          </div>
          <div class="row mb-3">
              <div class="col-md-6">
                <label for="s_course">Course <span class="text-danger">*</span></label>
                <select class="form-select" name="course_id" id="s_course" required>
                  <option value="">Select a course</option>
                </select>
                <div class="invalid-feedback">Please select a course</div>
              </div>
              <div class="col-md-6">
                <label for="s_year">Year Level</label>
                <select class="form-select" name="year_level" id="s_year">
                  <option value="1st Year">1st Year</option>
                  <option value="2nd Year">2nd Year</option>
                  <option value="3rd Year">3rd Year</option>
                  <option value="4th Year">4th Year</option>
                </select>
              </div>
          </div>
          <div class="row mb-3">
              <div class="col-md-4">
                <label for="s_phone">Phone</label>
                <input type="tel" class="form-control" name="phone" id="s_phone" placeholder="+63 or 09XXXXXXXXX (optional)" pattern="^[\d\s\-\+\(\)]*$">
                <div class="invalid-feedback">Phone number format is invalid</div>
              </div>
              <div class="col-md-8">
                <label for="s_address">Address <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="address" id="s_address" placeholder="Enter complete address" required>
                <div class="invalid-feedback">Address is required</div>
              </div>
          </div>
          <div class="row mb-3">
              <div class="col-md-12">
                <label for="s_enrollment">Enrollment Status</label>
                <select class="form-select" name="enrollment_status" id="s_enrollment">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                  <option value="Graduated">Graduated</option>
                  <option value="Dropped">Dropped</option>
                </select>
              </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="saveBtn" class="btn btn-primary">Save Student</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const modalEl = document.getElementById('studentModal');
    document.body.appendChild(modalEl); 
    const modal = new bootstrap.Modal(modalEl);
    
    const url = "/mvc/public/ajax/student_ajax.php";
    const courseUrl = "/mvc/public/ajax/course_ajax.php"; 
    let isEditing = false;
    let searchTimer;

    document.getElementById('table-search').addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadTable(e.target.value), 300);
    });

    function loadTable(keyword = '') {
        fetch(url + "?search=" + keyword).then(r => r.json()).then(res => {
            const tbody = document.getElementById('tblBody');
            if (!res.data || res.data.length === 0) {
                 tbody.innerHTML = '<tr><td colspan="7" class="text-center p-3 text-secondary">No records found.</td></tr>';
                 return;
            }
            tbody.innerHTML = res.data.map(r => {
                const status = r.enrollment_status || 'Active';
                let statusBadge = 'bg-success';
                if (status === 'Inactive') statusBadge = 'bg-warning';
                else if (status === 'Graduated') statusBadge = 'bg-info';
                else if (status === 'Dropped') statusBadge = 'bg-danger';
                
                return `
                <tr>
                    <td><span class="badge bg-primary">${r.student_id}</span></td>
                    <td class="fw-bold">${r.full_display_name}</td>
                    <td><span class="badge bg-secondary border border-secondary">${r.course_code || 'N/A'}</span></td>
                    <td>${r.year_level}</td>
                    <td><span class="badge ${statusBadge}">${status}</span></td>
                    <td class="text-truncate" style="max-width: 150px;">${r.address || ''}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit me-1" data-r='${JSON.stringify(r).replace(/'/g, "&#39;")}'><i class="bi bi-pencil-fill"></i></button>
                        <button class="btn btn-sm btn-danger del" data-id="${r.id}"><i class="bi bi-trash-fill"></i></button>
                    </td>
                </tr>`;
            }).join('');
        });
    }
    loadTable();

    async function loadCourses() {
        const res = await fetch(courseUrl + "?get_all=1").then(r => r.json());
        const select = document.getElementById('s_course');
        if (res.data) select.innerHTML = '<option value="" disabled selected>Select Course</option>' + res.data.map(c => `<option value="${c.id}">${c.code}</option>`).join('');
    }
    loadCourses();

    document.getElementById('add-row-btn').onclick = () => { 
        isEditing=false; 
        document.getElementById('studentForm').reset(); 
        document.getElementById('formError').classList.add('d-none');
        modal.show(); 
    };
    
    function validateForm() {
        const form = document.getElementById('studentForm');
        const errors = [];
        
        // Validate first name
        const firstName = document.getElementById('s_first_name').value.trim();
        if (!firstName) {
            errors.push('First name is required');
            document.getElementById('s_first_name').classList.add('is-invalid');
        } else if (!/^[a-zA-Z\s'-]+$/.test(firstName)) {
            errors.push('First name can only contain letters, spaces, hyphens, and apostrophes');
            document.getElementById('s_first_name').classList.add('is-invalid');
        } else {
            document.getElementById('s_first_name').classList.remove('is-invalid');
        }
        
        // Validate middle name (optional but if filled must be valid)
        const middleName = document.getElementById('s_middle_name').value.trim();
        if (middleName && !/^[a-zA-Z\s'-]+$/.test(middleName)) {
            errors.push('Middle name can only contain letters, spaces, hyphens, and apostrophes');
            document.getElementById('s_middle_name').classList.add('is-invalid');
        } else {
            document.getElementById('s_middle_name').classList.remove('is-invalid');
        }
        
        // Validate last name
        const lastName = document.getElementById('s_last_name').value.trim();
        if (!lastName) {
            errors.push('Last name is required');
            document.getElementById('s_last_name').classList.add('is-invalid');
        } else if (!/^[a-zA-Z\s'-]+$/.test(lastName)) {
            errors.push('Last name can only contain letters, spaces, hyphens, and apostrophes');
            document.getElementById('s_last_name').classList.add('is-invalid');
        } else {
            document.getElementById('s_last_name').classList.remove('is-invalid');
        }
        
        // Validate suffix (optional but if filled must be valid)
        const suffix = document.getElementById('s_suffix').value.trim();
        if (suffix && !/^[a-zA-Z.,\s]*$/.test(suffix)) {
            errors.push('Suffix format is invalid');
            document.getElementById('s_suffix').classList.add('is-invalid');
        } else {
            document.getElementById('s_suffix').classList.remove('is-invalid');
        }
        
        // Validate course selection
        const course = document.getElementById('s_course').value;
        if (!course) {
            errors.push('Please select a course');
            document.getElementById('s_course').classList.add('is-invalid');
        } else {
            document.getElementById('s_course').classList.remove('is-invalid');
        }
        
        // Validate phone (optional but if filled must be valid)
        const phone = document.getElementById('s_phone').value.trim();
        if (phone && !/^[\d\s\-\+\(\)]*$/.test(phone)) {
            errors.push('Phone number format is invalid');
            document.getElementById('s_phone').classList.add('is-invalid');
        } else {
            document.getElementById('s_phone').classList.remove('is-invalid');
        }
        
        // Validate address
        const address = document.getElementById('s_address').value.trim();
        if (!address) {
            errors.push('Address is required');
            document.getElementById('s_address').classList.add('is-invalid');
        } else if (address.length < 5) {
            errors.push('Address must be at least 5 characters long');
            document.getElementById('s_address').classList.add('is-invalid');
        } else {
            document.getElementById('s_address').classList.remove('is-invalid');
        }
        
        return errors;
    }
    
    document.getElementById('saveBtn').onclick = async () => {
        const errors = validateForm();
        const errorDiv = document.getElementById('formError');
        
        if (errors.length > 0) {
            errorDiv.innerHTML = '<strong>Please fix the following errors:</strong><ul class="mb-0 mt-2">' + 
                                errors.map(e => `<li>${e}</li>`).join('') + 
                                '</ul>';
            errorDiv.classList.remove('d-none');
            return;
        }
        
        errorDiv.classList.add('d-none');
        
        const fd = new FormData(document.getElementById('studentForm'));
        fd.append("action", isEditing ? "update" : "create");
        if(isEditing) fd.append("id", document.getElementById('edit_id').value);
        
        const res = await fetch(url, {method:"POST", body:fd}).then(r=>r.json());
        if(res.status === 'success') { 
            modal.hide(); 
            loadTable(); 
        }
        else { 
            errorDiv.innerHTML = '<strong>Error:</strong> ' + (res.message || "Unable to save student");
            errorDiv.classList.remove('d-none');
        }
    };

    document.getElementById('tblBody').onclick = (e) => {
        if(e.target.closest('.del')) {
            if(confirm("Delete?")) {
                const fd=new FormData(); fd.append("action","delete"); fd.append("id", e.target.closest('.del').dataset.id);
                fetch(url, {method:"POST", body:fd}).then(()=>loadTable());
            }
        }
        if(e.target.closest('.edit')) {
            const d = JSON.parse(e.target.closest('.edit').dataset.r);
            isEditing=true; document.getElementById('edit_id').value=d.id;
            document.getElementById('s_first_name').value=d.first_name;
            document.getElementById('s_last_name').value=d.last_name;
            document.getElementById('s_middle_name').value=d.middle_name||'';
            document.getElementById('s_suffix').value=d.suffix||'';
            document.getElementById('s_phone').value=d.phone;
            document.getElementById('s_address').value=d.address;
            document.getElementById('s_year').value=d.year_level;
            document.getElementById('s_course').value=d.course_id;
            document.getElementById('s_enrollment').value=d.enrollment_status||'Active';
            modal.show();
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
    const status = document.getElementById('filter-status').value;

    const params = new URLSearchParams({
        action: 'filter_students',
        course_id: courseId,
        year_level: yearLevel,
        enrollment_status: status
    });

    try {
        const res = await fetch('/mvc/public/ajax/filter_ajax.php?' + params).then(r => r.json());
        if (res.status === 'success') {
            const tbody = document.getElementById('tblBody');
            tbody.innerHTML = '';

            if (res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center p-3 text-muted">No students found matching filters</td></tr>';
                return;
            }

            res.data.forEach(student => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${student.student_id}</td>
                    <td>${student.fullName}</td>
                    <td>${student.course_code}</td>
                    <td>${student.year_level}</td>
                    <td><span class="badge ${student.statusClass}">${student.enrollment_status}</span></td>
                    <td>${student.address}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit-btn" data-id="${student.id}"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="${student.id}"><i class="bi bi-trash"></i></button>
                    </td>
                `;
                tbody.appendChild(row);
            });

            // Re-attach event listeners
            attachEventListeners();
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
    const status = document.getElementById('filter-status')?.value || '';

    const params = new URLSearchParams({
        action: 'export_students_csv',
        course_id: courseId,
        year_level: yearLevel,
        enrollment_status: status
    });

    window.location.href = '/mvc/public/ajax/export_ajax.php?' + params;
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    loadFilterCourses();
});
</script>