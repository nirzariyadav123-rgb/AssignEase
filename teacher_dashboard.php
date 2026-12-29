
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$teacher_name = $_SESSION['teacher_name'] ?? 'Teacher';

// Total students
$studentQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$totalStudents = mysqli_fetch_assoc($studentQuery)['total'];

// Total assignments created by this teacher
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM assignments WHERE teacher_id = ?");
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$totalAssignments = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
mysqli_stmt_close($stmt);

// Total submissions
$submissionQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM submissions");
$totalSubmissions = mysqli_fetch_assoc($submissionQuery)['total'];

// Pending reviews
$pendingQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM submissions WHERE status = 'Pending'");
$pendingReviews = mysqli_fetch_assoc($pendingQuery)['total'];

// Recent submissions
$recentQuery = mysqli_query($conn, "
    SELECT s.assignment_title, s.subject, s.submission_date,
           s.status, st.full_name
    FROM submissions s
    LEFT JOIN students st ON s.student_id = st.student_id
    ORDER BY s.submission_date DESC
    LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Teacher Dashboard | AssignEase</title>

<link rel="stylesheet" href="teacher_dashboard.css">

</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">📚</div>
            <div>
                <h2>Assign<span>Ease</span></h2>
                <p>Teacher Portal</p>
            </div>
        </div>

        <p class="nav-heading">MAIN MENU</p>

        <nav>
            <a href="teacher_dashboard.php" class="active">▦ Dashboard</a>
            <a href="create_assignment.php">✚ Create Assignment</a>
            <a href="manage_assignments.php">📚 Manage Assignments</a>
           <a href="student_submissions.php">
    Student Submissions
</a>
           <a href="review_marks.php">
    📝 Review & Marks
</a>
        
           <a href="student_management.php">
    Student Management
</a>
            <a href="teacher_profile.php">👤 My Profile</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-quote">
                <span>🎓</span>
                <h3>Inspire & Educate</h3>
                <p>Great teachers create great futures.</p>
            </div>

            <a href="logout.php" class="logout-btn">↪ Logout</a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <span class="top-tag">TEACHER WORKSPACE</span>
                <h1>Dashboard</h1>
                <p>Manage your classroom and track student progress.</p>
            </div>

            <div class="teacher-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($teacher_name, 0, 1)); ?>
                </div>

                <div>
                    <strong><?php echo htmlspecialchars($teacher_name); ?></strong>
                    <small>Teacher</small>
                </div>
            </div>

        </header>


        <!-- WELCOME BANNER -->
        <section class="welcome-banner">

            <div class="welcome-content">

                <span class="welcome-badge">✨ YOUR TEACHING SPACE</span>

                <h2>
                    Welcome back,
                    <?php echo htmlspecialchars($teacher_name); ?>!
                </h2>

                <p>
                    Empower students, manage assignments and inspire
                    learning. Your classroom starts here!
                </p>

                <a href="create_assignment.php" class="create-btn">
                    + Create New Assignment
                </a>

            </div>

            <div class="welcome-decoration">
                <span>💻</span>
                <span>📚</span>
                <span>✏️</span>
                <span>🌿</span>
            </div>

        </section>


        <!-- STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card purple">
                <div class="stat-icon">👥</div>
                <p>Total Students</p>
                <h2><?php echo $totalStudents; ?></h2>
                <small>Registered students</small>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">📚</div>
                <p>Assignments</p>
                <h2><?php echo $totalAssignments; ?></h2>
                <small>Created by you</small>
            </div>

            <div class="stat-card green">
                <div class="stat-icon">📤</div>
                <p>Submissions</p>
                <h2><?php echo $totalSubmissions; ?></h2>
                <small>Student uploads</small>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">⏳</div>
                <p>Pending Reviews</p>
                <h2><?php echo $pendingReviews; ?></h2>
                <small>Awaiting review</small>
            </div>

        </section>


        <!-- RECENT SUBMISSIONS -->
        <section class="content-card">

            <div class="section-heading">
                <div>
                    <h2>Recent Student Submissions</h2>
                    <p>Latest assignments submitted by students.</p>
                </div>

                <a href="student_submissions.php">View All →</a>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Assignment</th>
                            <th>Subject</th>
                            <th>Submission Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($recentQuery) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($recentQuery)) { ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row['full_name'] ?? 'Unknown'); ?></td>

                                <td><?php echo htmlspecialchars($row['assignment_title']); ?></td>

                                <td><?php echo htmlspecialchars($row['subject']); ?></td>

                                <td><?php echo htmlspecialchars($row['submission_date']); ?></td>

                                <td>
                                    <span class="status">
                                        <?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>
                                    </span>
                                </td>
                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="empty">
                                No student submissions yet.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>


        
<!-- QUICK ACTIONS -->
<section class="quick-section">

    <div class="section-heading">
        <div>
            <h2>Quick Actions</h2>
            <p>Manage your teaching activities.</p>
        </div>
    </div>

    <div class="quick-grid">

        <a href="create_assignment.php" class="quick-card">
            <span>✚</span>
            <div>
                <h3>Create Assignment</h3>
                <p>Publish a new task for students.</p>
            </div>
            <b>→</b>
        </a>

        <a href="student_submissions.php" class="quick-card">
            <span>📤</span>
            <div>
                <h3>Check Submissions</h3>
                <p>View uploaded student work.</p>
            </div>
            <b>→</b>
        </a>

        <a href="review_marks.php" class="quick-card">
            <span>📝</span>
            <div>
                <h3>Review & Marks</h3>
                <p>View student marks and subjects.</p>
            </div>
            <b>→</b>
        </a>

        <a href="student_management.php" class="quick-card">
            <span>👥</span>
            <div>
                <h3>Student Management</h3>
                <p>View and manage registered students.</p>
            </div>
            <b>→</b>
        </a>

    </div>

</section>



        <footer>
            © 2026 AssignEase | Teacher Management Portal
        </footer>

    </main>

</div>

</body>
</html>
