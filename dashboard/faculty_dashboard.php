<?php
require_once '../includes/auth_check.php';
checkRole('faculty');
require_once '../config/database.php';

$faculty_id = $_SESSION['user_id'];
$pdo = getDBConnection();

// Get faculty's courses
$stmt = $pdo->prepare("
    SELECT * FROM courses WHERE faculty_id = ? ORDER BY course_name
");
$stmt->execute([$faculty_id]);
$courses = $stmt->fetchAll();

// Get pending enrollment requests
$stmt = $pdo->prepare("
    SELECT e.*, c.course_name, u.first_name, u.last_name, u.email
    FROM Enrollment e
    INNER JOIN courses c ON e.course_id = c.course_id
    INNER JOIN users u ON e.student_id = u.user_id
    WHERE c.faculty_id = ? AND e.role = 'pending'
    ORDER BY e.joined_at DESC
");
$stmt->execute([$faculty_id]);
$pending_requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - Attendance Manager</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="dashboard">
        <nav class="sidebar">
            <h2>Faculty Portal</h2>
            <ul>
                <li><a href="#my-courses">My Courses</a></li>
                <li><a href="#create-course">Create Course</a></li>
                <li><a href="#pending-requests">Pending Requests</a></li>
                <li><a href="#" class="logout-btn">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <header>
                <h1>Welcome, Prof. <?php echo htmlspecialchars($_SESSION['last_name']); ?></h1>
            </header>
            
            <section id="create-course">
                <h2>Create New Course</h2>
                <form id="createCourseForm">
                    <div class="form-group">
                        <label for="course_code">Course Code</label>
                        <input type="text" id="course_code" name="course_code" required>
                    </div>
                    <div class="form-group">
                        <label for="course_name">Course Name</label>
                        <input type="text" id="course_name" name="course_name" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="credit_hours">Credit Hours</label>
                        <input type="number" id="credit_hours" name="credit_hours" min="1" max="6">
                    </div>
                    <button type="submit" class="btn-primary">Create Course</button>
                </form>
            </section>
            
            <section id="my-courses">
                <h2>My Courses</h2>
                <div class="courses-grid">
                    <?php if (empty($courses)): ?>
                        <p>You haven't created any courses yet.</p>
                    <?php else: ?>
                        <?php foreach ($courses as $course): ?>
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
            
            <section id="pending-requests">
                <h2>Pending Enrollment Requests</h2>
                <?php if (empty($pending_requests)): ?>
                    <p>No pending requests.</p>
                <?php else: ?>
                    <table class="requests-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Requested Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_requests as $request): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['email']); ?></td>
                                    <td><?php echo htmlspecialchars($request['course_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($request['joined_at'])); ?></td>
                                    <td>
                                        <button class="btn-success approve-btn" 
                                                data-audit-id="<?php echo $request['audit_id']; ?>"
                                                data-student-id="<?php echo $request['student_id']; ?>"
                                                data-course-id="<?php echo $request['course_id']; ?>">
                                            Approve
                                        </button>
                                        <button class="btn-danger reject-btn" 
                                                data-audit-id="<?php echo $request['audit_id']; ?>">
                                            Reject
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        </main>
    </div>
    
    <script src="/assets/js/logout.js"></script>
    <script src="/assets/js/faculty_dashboard.js"></script>
</body>
</html>