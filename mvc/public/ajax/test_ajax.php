<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/core/autoload.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    $dbHelper = new DbHelper($pdo);
    
    // Test queries
    $students = $dbHelper->fetch("SELECT COUNT(*) as total FROM students");
    $courses = $dbHelper->fetch("SELECT COUNT(*) as total FROM courses");
    $subjects = $dbHelper->fetch("SELECT COUNT(*) as total FROM curriculums");
    
    echo json_encode([
        'status' => 'success',
        'test' => [
            'students_count' => $students['total'] ?? 0,
            'courses_count' => $courses['total'] ?? 0,
            'subjects_count' => $subjects['total'] ?? 0
        ],
        'database' => 'Connected Successfully'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}
?>
