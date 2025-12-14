<header class="p-4 pb-3 d-flex justify-content-between align-items-start">
  <div>
    <h4 class="fw-bold" style="color: var(--primary); margin: 0;">Dashboard</h4>
    <p class="text-muted mb-0">System Overview & Statistics</p>
  </div>
  <div style="color: var(--muted); font-size: 0.9rem;">
    <i class="bi bi-calendar-event me-2"></i><span id="current-date"></span>
  </div>
</header>

<main class="p-4">
  <!-- STATS CARDS ROW -->
  <div class="row g-3 mb-4">
    <!-- Total Students Card -->
    <div class="col-md-3">
      <div class="glass-card p-3 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(79,98,87,0.05), rgba(79,98,87,0.02)); border-left: 4px solid var(--primary) !important;">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted text-uppercase small fw-bold mb-2" style="letter-spacing: 0.5px; font-size: 0.7rem;">Total Students</p>
            <h2 class="fw-bold mb-1" id="total-students" style="color: var(--ink);">0</h2>
            <p class="text-muted small mb-0" id="active-count">0 Active</p>
          </div>
          <div class="text-primary" style="font-size: 2rem; opacity: 0.15;">
            <i class="bi bi-people-fill"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Courses Card -->
    <div class="col-md-3">
      <div class="glass-card p-3 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(116,140,130,0.05), rgba(116,140,130,0.02)); border-left: 4px solid var(--mint) !important;">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted text-uppercase small fw-bold mb-2" style="letter-spacing: 0.5px; font-size: 0.7rem;">Total Courses</p>
            <h2 class="fw-bold mb-1" id="total-courses" style="color: var(--ink);">0</h2>
            <p class="text-muted small mb-0">Programs Available</p>
          </div>
          <div class="text-success" style="font-size: 2rem; opacity: 0.15;">
            <i class="bi bi-book-fill"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Active Subjects Card -->
    <div class="col-md-3">
      <div class="glass-card p-3 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(220,53,69,0.05), rgba(220,53,69,0.02)); border-left: 4px solid #dc3545 !important;">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted text-uppercase small fw-bold mb-2" style="letter-spacing: 0.5px; font-size: 0.7rem;">Active Subjects</p>
            <h2 class="fw-bold mb-1" id="total-subjects" style="color: var(--ink);">0</h2>
            <p class="text-muted small mb-0">Curriculum Items</p>
          </div>
          <div style="color: #dc3545; font-size: 2rem; opacity: 0.15;">
            <i class="bi bi-collection-fill"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Enrollment Rate Card -->
    <div class="col-md-3">
      <div class="glass-card p-3 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(13,110,253,0.05), rgba(13,110,253,0.02)); border-left: 4px solid #0d6efd !important;">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted text-uppercase small fw-bold mb-2" style="letter-spacing: 0.5px; font-size: 0.7rem;">Enrollment Rate</p>
            <h2 class="fw-bold mb-1" id="enrollment-rate" style="color: var(--ink);">0%</h2>
            <p class="text-muted small mb-0">Active Enrollment</p>
          </div>
          <div class="text-info" style="font-size: 2rem; opacity: 0.15;">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <!-- Students by Course -->
    <div class="col-md-6">
      <div class="glass-card">
        <h5 class="fw-bold mb-3" style="color: var(--primary);">Students by Course</h5>
        <div id="course-breakdown" class="course-list">
          <p class="text-muted text-center py-3">Loading...</p>
        </div>
      </div>
    </div>

    <!-- Students by Year Level -->
    <div class="col-md-6">
      <div class="glass-card">
        <h5 class="fw-bold mb-3" style="color: var(--primary);">Students by Year Level</h5>
        <div id="year-breakdown" class="year-list">
          <p class="text-muted text-center py-3">Loading...</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Students -->
  <div class="row g-3 mt-1">
    <div class="col-12">
      <div class="glass-card">
        <h5 class="fw-bold mb-3" style="color: var(--primary);">Recently Added Students</h5>
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead>
              <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Year</th>
                <th>Status</th>
                <th>Added Date</th>
              </tr>
            </thead>
            <tbody id="recent-students">
              <tr><td colspan="6" class="text-center p-3 text-muted">Loading students...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="row g-3 mt-1">
    <div class="col-md-4">
      <div class="quick-action-card" onclick="navigateTo('students')">
        <i class="bi bi-person-plus-fill"></i>
        <h6>Manage Students</h6>
        <p>Add, edit, or view students</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="quick-action-card" onclick="navigateTo('courses')">
        <i class="bi bi-book-fill"></i>
        <h6>Manage Courses</h6>
        <p>View all courses offered</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="quick-action-card" onclick="navigateTo('curriculum')">
        <i class="bi bi-collection-fill"></i>
        <h6>Manage Curriculum</h6>
        <p>Configure subjects & courses</p>
      </div>
    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async () => {
  const dashUrl = "/mvc/public/ajax/dashboard_ajax.php";

  async function loadDashboard() {
    try {
      const res = await fetch(dashUrl + "?action=get_stats").then(r => r.json());
      console.log('Dashboard Stats Response:', res);
      
      if (res.status === 'error') {
        console.error('Dashboard error:', res.message);
        return;
      }
      
      if (res.data) {
        document.getElementById('total-students').textContent = res.data.total_students || 0;
        document.getElementById('active-count').textContent = (res.data.active_students || 0) + ' Active';
        document.getElementById('total-courses').textContent = res.data.total_courses || 0;
        document.getElementById('total-subjects').textContent = res.data.total_subjects || 0;
        
        const enrollmentRate = res.data.total_students > 0 
          ? Math.round((res.data.active_students / res.data.total_students) * 100)
          : 0;
        document.getElementById('enrollment-rate').textContent = enrollmentRate + '%';

        if (res.data.course_breakdown) {
          const courseHtml = res.data.course_breakdown.map(c => `
            <div class="breakdown-item">
              <div class="breakdown-label">
                <span class="fw-bold">${c.course_code}</span>
                <span class="badge bg-primary">${c.count}</span>
              </div>
              <div class="breakdown-bar">
                <div class="breakdown-fill" style="width: ${c.percentage}%; background-color: var(--primary);"></div>
              </div>
            </div>
          `).join('');
          document.getElementById('course-breakdown').innerHTML = courseHtml;
        }

        if (res.data.year_breakdown) {
          const yearHtml = res.data.year_breakdown.map(y => `
            <div class="breakdown-item">
              <div class="breakdown-label">
                <span class="fw-bold">${y.year_level}</span>
                <span class="badge bg-secondary">${y.count}</span>
              </div>
              <div class="breakdown-bar">
                <div class="breakdown-fill" style="width: ${y.percentage}%; background-color: var(--mint);"></div>
              </div>
            </div>
          `).join('');
          document.getElementById('year-breakdown').innerHTML = yearHtml;
        }
      }
    } catch (e) {
      console.error('Dashboard error:', e);
    }
  }

  async function loadRecentStudents() {
    try {
      const res = await fetch(dashUrl + "?action=get_recent_students").then(r => r.json());
      console.log('Recent Students Response:', res);
      
      if (res.status === 'error') {
        console.error('Recent students error:', res.message);
        document.getElementById('recent-students').innerHTML = '<tr><td colspan="6" class="text-center p-3 text-danger">Error loading students</td></tr>';
        return;
      }
      
      if (res.data && res.data.length > 0) {
        const html = res.data.map(s => `
          <tr>
            <td><span class="badge bg-primary">${s.student_id || 'N/A'}</span></td>
            <td class="fw-bold">${s.full_display_name || 'Unknown'}</td>
            <td><span class="badge bg-secondary">${s.course_code || 'N/A'}</span></td>
            <td>${s.year_level}</td>
            <td>
              <span class="badge ${s.enrollment_status === 'Active' ? 'bg-success' : s.enrollment_status === 'Inactive' ? 'bg-warning' : 'bg-secondary'}">
                ${s.enrollment_status || 'Enrolled'}
              </span>
            </td>
            <td class="text-muted">${formatDate(s.created_at)}</td>
          </tr>
        `).join('');
        document.getElementById('recent-students').innerHTML = html;
      } else {
        document.getElementById('recent-students').innerHTML = '<tr><td colspan="6" class="text-center p-3 text-muted">No recent students found</td></tr>';
      }
    } catch (e) {
      console.error('Recent students error:', e);
      document.getElementById('recent-students').innerHTML = '<tr><td colspan="6" class="text-center p-3 text-danger">Error loading recent students</td></tr>';
    }
  }

  function formatDate(dateStr) {
    if (!dateStr) return 'N/A';
    try {
      const date = new Date(dateStr);
      return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    } catch (e) {
      return 'N/A';
    }
  }

  window.navigateTo = (page) => {
    window.location.href = `/mvc/public/index.php?view=${page}`;
  };

  // Set current date
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  const today = new Date().toLocaleDateString('en-US', options);
  document.getElementById('current-date').textContent = today;

  console.log('Dashboard initialized, loading data...');
  loadDashboard();
  loadRecentStudents();
  setInterval(loadDashboard, 30000);
});
</script>