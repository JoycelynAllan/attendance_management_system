<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['first_name']) || !isset($input['last_name']) || 
    !isset($input['email']) || !isset($input['password']) || 
    !isset($input['username']) || !isset($input['role'])) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Sanitize inputs
$first_name = trim($input['first_name']);
$last_name = trim($input['last_name']);
$email = trim($input['email']);
$username = trim($input['username']);
$password = $input['password'];
$role = trim($input['role']);
$dob = isset($input['dob']) ? $input['dob'] : null;

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Validate role
if (!in_array($role, ['student', 'faculty', 'admin'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid role']);
    exit;
}

// Validate password strength
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit;
}

try {
    $pdo = getDBConnection();
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit;
    }
    
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, role, dob, username) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$first_name, $last_name, $email, $hashed_password, $role, $dob, $username]);
    
    $user_id = $pdo->lastInsertId();
    
    // Insert into appropriate table based on role
    if ($role === 'student') {
        $stmt = $pdo->prepare("INSERT INTO students (student_id) VALUES (?)");
        $stmt->execute([$user_id]);
    } else if ($role === 'faculty') {
        $stmt = $pdo->prepare("INSERT INTO faculty (faculty_id) VALUES (?)");
        $stmt->execute([$user_id]);
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Account created successfully',
        'user_id' => $user_id
    ]);
    
} catch (PDOException $e) {
    error_log("Signup Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred during signup']);
}
?>