<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    $dbHelper = new DbHelper($pdo);
    
    $action = $_GET['action'] ?? 'get_stats';
    
    if ($action === 'get_stats') {
        // Get totals
        $totalStudents = $dbHelper->fetch("SELECT COUNT(*) as total FROM students")['total'] ?? 0;
        $activeStudents = $dbHelper->fetch("SELECT COUNT(*) as total FROM students WHERE enrollment_status IS NULL OR enrollment_status = 'Active'")['total'] ?? 0;
        $totalCourses = $dbHelper->fetch("SELECT COUNT(*) as total FROM courses")['total'] ?? 0;
        $totalSubjects = $dbHelper->fetch("SELECT COUNT(*) as total FROM curriculums WHERE status = 'Active'")['total'] ?? 0;
        
        // Course breakdown
        $courseBreakdown = $dbHelper->fetchAll("
            SELECT c.code as course_code, COUNT(s.id) as count
            FROM courses c 
            LEFT JOIN students s ON c.id = s.course_id
            GROUP BY c.id, c.code
            ORDER BY count DESC
        ") ?? [];
        
        // Calculate percentages
        $totalStudentsCount = $totalStudents > 0 ? $totalStudents : 1;
        foreach ($courseBreakdown as &$cb) {
            $cb['percentage'] = round(($cb['count'] / $totalStudentsCount) * 100, 1);
            $cb['count'] = (int)$cb['count'];
        }
        
        // Year breakdown
        $yearBreakdown = $dbHelper->fetchAll("
            SELECT year_level, COUNT(*) as count
            FROM students
            GROUP BY year_level
            ORDER BY CASE 
                WHEN year_level = '1st Year' THEN 1
                WHEN year_level = '2nd Year' THEN 2
                WHEN year_level = '3rd Year' THEN 3
                WHEN year_level = '4th Year' THEN 4
                ELSE 5
            END
        ") ?? [];
        
        foreach ($yearBreakdown as &$yb) {
            $yb['percentage'] = round(($yb['count'] / $totalStudentsCount) * 100, 1);
            $yb['count'] = (int)$yb['count'];
        }
        
        echo json_encode([
            'status' => 'success',
            'data' => [
                'total_students' => (int)$totalStudents,
                'active_students' => (int)$activeStudents,
                'total_courses' => (int)$totalCourses,
                'total_subjects' => (int)$totalSubjects,
                'course_breakdown' => $courseBreakdown,
                'year_breakdown' => $yearBreakdown
            ]
        ]);
    }
    
    else if ($action === 'get_recent_students') {
        $recent = $dbHelper->fetchAll("
            SELECT s.student_id, s.first_name, s.middle_name, s.last_name,
                   CONCAT(s.first_name, ' ', COALESCE(s.middle_name, ''), ' ', s.last_name) as full_display_name,
                   s.year_level, s.course_id, s.enrollment_status, s.created_at,
                   c.code as course_code
            FROM students s
            LEFT JOIN courses c ON s.course_id = c.id
            ORDER BY s.id DESC LIMIT 5
        ") ?? [];
        
        echo json_encode([
            'status' => 'success',
            'data' => $recent
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>