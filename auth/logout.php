<?php
session_start();
header('Content-Type: application/json');

try {
    // Clear all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy the session
    session_destroy();
    
    echo json_encode(['logout' => true, 'message' => 'Logged out successfully']);
} catch (Exception $e) {
    error_log("Logout Error: " . $e->getMessage());
    echo json_encode(['logout' => false, 'message' => 'An error occurred during logout']);
}
?>