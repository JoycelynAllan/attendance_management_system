<?php
require_once '../includes/auth_check.php';
checkRole('student');
require_once '../config/database.php';

$student_id = $_SESSION['user_id'];
$pdo = getDBConnection();

// Get enrolled courses
$stmt = $pdo->prepare("
    SELECT c.*, e.role as enrollment_role, e.joined_at
    FROM courses c
    INNER JOIN Enrollment e ON c.course_id = e.course_id
    WHERE e.student_id = ? AND e.role = 'student'
    ORDER BY e.joined_at DESC
");
$stmt->execute([$student_id]);
$enrolled_courses = $stmt->fetchAll();

// Get available courses
$stmt = $pdo->prepare("
    SELECT c.*, u.first_name, u.last_name
    FROM courses c
    INNER JOIN faculty f ON c.faculty_id = f.faculty_id
    INNER JOIN users u ON f.faculty_id = u.user_id
    WHERE c.course_id NOT IN (
        SELECT course_id FROM Enrollment WHERE student_id = ?
    )
    ORDER BY c.course_name
");
$stmt->execute([$student_id]);
$available_courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Attendance Manager</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar">
            <h2>Student Portal</h2>
            <ul>
                <li><a href="#my-courses">My Courses</a></li>
                <li><a href="#join-course">Join Course</a></li>
                <li><a href="#" class="logout-btn">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <header>
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?></h1>
            </header>
            
            <section id="my-courses">
                <h2>My Enrolled Courses</h2>
                <div class="courses-grid">
                    <?php if (empty($enrolled_courses)): ?>
                        <p>You are not enrolled in any courses yet.</p>
                    <?php else: ?>
                        <?php foreach ($enrolled_courses as $course): ?>
                            <div class="course-card">
                                <h3><?php echo htmlspecialchars($course['course_name']); ?></h3>
                                <p class="course-code"><?php echo htmlspecialchars($course['course_code']); ?></p>
                                <p><?php echo htmlspecialchars($course['description']); ?></p>
                                <p><strong>Credits:</strong> <?php echo $course['credit_hours']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
            
            <section id="join-course">
                <h2>Available Courses</h2>
                <div class="courses-grid">
                    <?php if (empty($available_courses)): ?>
                        <p>No available courses to join.</p>
                    <?php else: ?>
                        <?php foreach ($available_courses as $course): ?>
                            <div class="course-card">
                                <h3><?php echo htmlspecialchars($course['course_name']); ?></h3>
                                <p class="course-code"><?php echo htmlspecialchars($course['course_code']); ?></p>
                                <p><?php echo htmlspecialchars($course['description']); ?></p>
                                <p><strong>Instructor:</strong> <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name']); ?></p>
                                <button class="btn-primary join-course-btn" data-course-id="<?php echo $course['course_id']; ?>">
                                    Request to Join
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
    
    <script src="/assets/js/logout.js"></script>
    <script src="/assets/js/student_dashboard.js"></script>
</body>
</html>