<?php
header('Content-Type: application/json');
require_once '../../app/core/DbHelper.php';

$action = $_GET['action'] ?? '';
$response = ['status' => 'error', 'message' => 'Invalid request'];

try {
    switch ($action) {
        // FILTER STUDENTS
        case 'filter_students':
            $course_id = $_GET['course_id'] ?? '';
            $year_level = $_GET['year_level'] ?? '';
            $enrollment_status = $_GET['enrollment_status'] ?? '';

            $query = "SELECT s.id, s.student_id, s.first_name, s.middle_name, s.last_name, 
                             s.course_id, s.year_level, s.phone, s.address, s.enrollment_status,
                             c.code as course_code
                      FROM students s
                      LEFT JOIN courses c ON s.course_id = c.id
                      WHERE 1=1";

            if ($course_id) $query .= " AND s.course_id = " . intval($course_id);
            if ($year_level) $query .= " AND s.year_level = '" . DbHelper::escape($year_level) . "'";
            if ($enrollment_status) $query .= " AND s.enrollment_status = '" . DbHelper::escape($enrollment_status) . "'";

            $query .= " ORDER BY s.created_at DESC";

            $result = DbHelper::query($query);
            $students = [];
            while ($row = $result->fetch_assoc()) {
                $fullName = $row['first_name'] . ' ' . $row['last_name'];
                $statusClass = match($row['enrollment_status']) {
                    'Active' => 'badge-success',
                    'Graduated' => 'badge-primary',
                    'Inactive' => 'badge-warning',
                    'Dropped' => 'badge-danger',
                    default => 'badge-secondary'
                };
                $students[] = [
                    'id' => $row['id'],
                    'student_id' => $row['student_id'],
                    'fullName' => $fullName,
                    'course_code' => $row['course_code'] ?? 'N/A',
                    'year_level' => $row['year_level'] ?? 'N/A',
                    'address' => $row['address'] ?? '',
                    'enrollment_status' => $row['enrollment_status'],
                    'statusClass' => $statusClass
                ];
            }
            $response = ['status' => 'success', 'data' => $students, 'count' => count($students)];
            break;

        // FILTER COURSES
        case 'filter_courses':
            $department_id = $_GET['department_id'] ?? '';

            $query = "SELECT c.id, c.code, c.description, c.department_id,
                             d.name as department_name
                      FROM courses c
                      LEFT JOIN departments d ON c.department_id = d.id
                      WHERE 1=1";

            if ($department_id) $query .= " AND c.department_id = " . intval($department_id);

            $query .= " ORDER BY c.code ASC";

            $result = DbHelper::query($query);
            $courses = [];
            while ($row = $result->fetch_assoc()) {
                $courses[] = [
                    'id' => $row['id'],
                    'code' => $row['code'],
                    'description' => $row['description'],
                    'department_name' => $row['department_name'] ?? 'Unassigned'
                ];
            }
            $response = ['status' => 'success', 'data' => $courses, 'count' => count($courses)];
            break;

        // FILTER CURRICULUM
        case 'filter_curriculum':
            $course_id = $_GET['course_id'] ?? '';
            $year_level = $_GET['year_level'] ?? '';
            $semester = $_GET['semester'] ?? '';

            $query = "SELECT cu.id, cu.name, cu.course_id, cu.year_level, cu.semester, 
                             cu.description, cu.status, c.code as course_code
                      FROM curriculums cu
                      LEFT JOIN courses c ON cu.course_id = c.id
                      WHERE 1=1";

            if ($course_id) $query .= " AND cu.course_id = " . intval($course_id);
            if ($year_level) $query .= " AND cu.year_level = '" . DbHelper::escape($year_level) . "'";
            if ($semester) $query .= " AND cu.semester = '" . DbHelper::escape($semester) . "'";

            $query .= " ORDER BY cu.year_level ASC, cu.semester ASC";

            $result = DbHelper::query($query);
            $curriculums = [];
            while ($row = $result->fetch_assoc()) {
                $statusClass = $row['status'] === 'Active' ? 'badge-success' : 'badge-secondary';
                $curriculums[] = [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'course_code' => $row['course_code'] ?? 'N/A',
                    'year_level' => $row['year_level'],
                    'semester' => $row['semester'],
                    'description' => $row['description'],
                    'status' => $row['status'],
                    'statusClass' => $statusClass
                ];
            }
            $response = ['status' => 'success', 'data' => $curriculums, 'count' => count($curriculums)];
            break;

        // GET COURSES FOR DROPDOWN
        case 'get_courses':
            $result = DbHelper::query("SELECT id, code FROM courses ORDER BY code ASC");
            $courses = [];
            while ($row = $result->fetch_assoc()) {
                $courses[] = $row;
            }
            $response = ['status' => 'success', 'data' => $courses];
            break;

        // GET DEPARTMENTS FOR DROPDOWN
        case 'get_departments':
            $result = DbHelper::query("SELECT id, name FROM departments ORDER BY name ASC");
            $departments = [];
            while ($row = $result->fetch_assoc()) {
                $departments[] = $row;
            }
            $response = ['status' => 'success', 'data' => $departments];
            break;
    }
} catch (Exception $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

echo json_encode($response);
?>
