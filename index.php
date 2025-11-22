<?php
session_start();

// If user is logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'faculty') {
        header('Location: /dashboard/faculty_dashboard.php');
    } else if ($_SESSION['role'] === 'student') {
        header('Location: /dashboard/student_dashboard.php');
    }
    exit;
}

// If not logged in, redirect to login page
header('Location: /login.html');
exit;
?>