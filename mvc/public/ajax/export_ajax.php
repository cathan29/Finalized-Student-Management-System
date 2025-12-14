<?php
require_once '../../app/core/DbHelper.php';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        // EXPORT STUDENTS TO CSV
        case 'export_students_csv':
            $course_id = $_GET['course_id'] ?? '';
            $year_level = $_GET['year_level'] ?? '';
            $enrollment_status = $_GET['enrollment_status'] ?? '';

            $query = "SELECT s.student_id, s.first_name, s.middle_name, s.last_name, s.suffix,
                             c.code as course, s.year_level, s.phone, s.address, s.enrollment_status,
                             s.created_at
                      FROM students s
                      LEFT JOIN courses c ON s.course_id = c.id
                      WHERE 1=1";

            if ($course_id) $query .= " AND s.course_id = " . intval($course_id);
            if ($year_level) $query .= " AND s.year_level = '" . DbHelper::escape($year_level) . "'";
            if ($enrollment_status) $query .= " AND s.enrollment_status = '" . DbHelper::escape($enrollment_status) . "'";

            $query .= " ORDER BY s.created_at DESC";

            $result = DbHelper::query($query);

            // Set headers for CSV download
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="students_' . date('Y-m-d_H-i-s') . '.csv"');

            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Write header row
            fputcsv($output, ['Student ID', 'First Name', 'Middle Name', 'Last Name', 'Suffix', 'Course', 'Year Level', 'Phone', 'Address', 'Status', 'Date Enrolled']);

            // Write data rows
            while ($row = $result->fetch_assoc()) {
                fputcsv($output, [
                    $row['student_id'],
                    $row['first_name'],
                    $row['middle_name'] ?? '',
                    $row['last_name'],
                    $row['suffix'] ?? '',
                    $row['course'] ?? 'Unassigned',
                    $row['year_level'] ?? '',
                    $row['phone'] ?? '',
                    $row['address'] ?? '',
                    $row['enrollment_status'],
                    $row['created_at']
                ]);
            }

            fclose($output);
            exit;

        // EXPORT COURSES TO CSV
        case 'export_courses_csv':
            $department_id = $_GET['department_id'] ?? '';

            $query = "SELECT c.code, c.description, d.name as department, c.created_at
                      FROM courses c
                      LEFT JOIN departments d ON c.department_id = d.id
                      WHERE 1=1";

            if ($department_id) $query .= " AND c.department_id = " . intval($department_id);

            $query .= " ORDER BY c.code ASC";

            $result = DbHelper::query($query);

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="courses_' . date('Y-m-d_H-i-s') . '.csv"');

            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($output, ['Course Code', 'Description', 'Department', 'Date Created']);

            while ($row = $result->fetch_assoc()) {
                fputcsv($output, [
                    $row['code'],
                    $row['description'] ?? '',
                    $row['department'] ?? 'Unassigned',
                    $row['created_at']
                ]);
            }

            fclose($output);
            exit;

        // EXPORT CURRICULUM TO CSV
        case 'export_curriculum_csv':
            $course_id = $_GET['course_id'] ?? '';
            $year_level = $_GET['year_level'] ?? '';
            $semester = $_GET['semester'] ?? '';

            $query = "SELECT cu.name, c.code as course, cu.year_level, cu.semester, 
                             cu.description, cu.status, cu.created_at
                      FROM curriculums cu
                      LEFT JOIN courses c ON cu.course_id = c.id
                      WHERE 1=1";

            if ($course_id) $query .= " AND cu.course_id = " . intval($course_id);
            if ($year_level) $query .= " AND cu.year_level = '" . DbHelper::escape($year_level) . "'";
            if ($semester) $query .= " AND cu.semester = '" . DbHelper::escape($semester) . "'";

            $query .= " ORDER BY cu.year_level ASC, cu.semester ASC";

            $result = DbHelper::query($query);

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="curriculum_' . date('Y-m-d_H-i-s') . '.csv"');

            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($output, ['Subject Name', 'Course', 'Year Level', 'Semester', 'Description', 'Status', 'Date Created']);

            while ($row = $result->fetch_assoc()) {
                fputcsv($output, [
                    $row['name'],
                    $row['course'] ?? 'Unassigned',
                    $row['year_level'],
                    $row['semester'],
                    $row['description'] ?? '',
                    $row['status'],
                    $row['created_at']
                ]);
            }

            fclose($output);
            exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
