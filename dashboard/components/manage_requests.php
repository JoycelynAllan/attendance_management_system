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
if (!isset($input['action']) || !isset($input['audit_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$action = $input['action']; // 'approve' or 'reject'
$audit_id = intval($input['audit_id']);
$faculty_id = $_SESSION['user_id'];

try {
    $pdo = getDBConnection();
    
    // Verify that this enrollment request is for a course owned by this faculty
    $stmt = $pdo->prepare("
        SELECT e.*, c.faculty_id 
        FROM Enrollment e
        INNER JOIN courses c ON e.course_id = c.course_id
        WHERE e.audit_id = ? AND e.role = 'pending'
    ");
    $stmt->execute([$audit_id]);
    $enrollment = $stmt->fetch();
    
    if (!$enrollment) {
        echo json_encode(['success' => false, 'message' => 'Enrollment request not found']);
        exit;
    }
    
    if ($enrollment['faculty_id'] != $faculty_id) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized to manage this request']);
        exit;
    }
    
    if ($action === 'approve') {
        // Update enrollment status to 'student'
        $stmt = $pdo->prepare("UPDATE Enrollment SET role = 'student' WHERE audit_id = ?");
        $stmt->execute([$audit_id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Student enrollment approved successfully'
        ]);
    } else if ($action === 'reject') {
        // Delete the enrollment request
        $stmt = $pdo->prepare("DELETE FROM Enrollment WHERE audit_id = ?");
        $stmt->execute([$audit_id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Enrollment request rejected'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (PDOException $e) {
    error_log("Manage Request Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing the request']);
}
?>