<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/database.php';

// Check if user is logged in and is faculty
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['course_code']) || !isset($input['course_name'])) {
    echo json_encode(['success' => false, 'message' => 'Course code and name are required']);
    exit;
}

$course_code = trim($input['course_code']);
$course_name = trim($input['course_name']);
$description = isset($input['description']) ? trim($input['description']) : null;
$credit_hours = isset($input['credit_hours']) ? intval($input['credit_hours']) : null;
$faculty_id = $_SESSION['user_id'];

try {
    $pdo = getDBConnection();
    
    // Check if course code already exists
    $stmt = $pdo->prepare("SELECT course_id FROM courses WHERE course_code = ?");
    $stmt->execute([$course_code]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Course code already exists']);
        exit;
    }
    
    // Insert course
    $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_name, description, credit_hours, faculty_id) 
                          VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$course_code, $course_name, $description, $credit_hours, $faculty_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Course created successfully',
        'course_id' => $pdo->lastInsertId()
    ]);
    
} catch (PDOException $e) {
    error_log("Create Course Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while creating the course']);
}
?>