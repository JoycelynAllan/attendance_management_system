<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/database.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['course_id'])) {
    echo json_encode(['success' => false, 'message' => 'Course ID is required']);
    exit;
}

$course_id = intval($input['course_id']);
$student_id = $_SESSION['user_id'];

try {
    $pdo = getDBConnection();
    
    // Check if course exists
    $stmt = $pdo->prepare("SELECT course_id FROM courses WHERE course_id = ?");
    $stmt->execute([$course_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        exit;
    }
    
    // Check if already enrolled or pending
    $stmt = $pdo->prepare("SELECT audit_id, role FROM Enrollment WHERE student_id = ? AND course_id = ?");
    $stmt->execute([$student_id, $course_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        if ($existing['role'] === 'student') {
            echo json_encode(['success' => false, 'message' => 'You are already enrolled in this course']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Your request is pending approval']);
        }
        exit;
    }
    
    // Insert enrollment request with pending status
    $stmt = $pdo->prepare("INSERT INTO Enrollment (student_id, course_id, role, joined_at) 
                          VALUES (?, ?, 'pending', NOW())");
    $stmt->execute([$student_id, $course_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Join request sent successfully. Waiting for faculty approval.'
    ]);
    
} catch (PDOException $e) {
    error_log("Join Course Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing your request']);
}
?>