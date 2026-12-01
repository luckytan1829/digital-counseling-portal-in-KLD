<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
require_once __DIR__ . '/../app/Core/Database.php';

header('Content-Type: application/json');

try {
    $db = App\Core\Database::getInstance();
    
    // 1. Update any empty student_number strings to NULL so UNIQUE key allows them
    $db->query("UPDATE students SET student_number = NULL WHERE student_number = ''");
    
    // 2. Modify student_number column to be NULLable with DEFAULT NULL
    $db->query("ALTER TABLE students MODIFY student_number VARCHAR(30) NULL DEFAULT NULL");
    
    // Check results
    $cols = $db->fetchAll("SHOW COLUMNS FROM students LIKE 'student_number'");
    $nullStudents = $db->fetchAll("SELECT id, user_id, student_number, first_name, last_name FROM students WHERE student_number IS NULL");
    
    echo json_encode([
        'ok' => true,
        'column_def' => $cols,
        'null_students' => $nullStudents
    ], JSON_PRETTY_PRINT);
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
