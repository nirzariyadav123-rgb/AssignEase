
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT student_id, full_name, email, roll_no, course
        FROM students WHERE student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student profile not found.");
}

$student_name = $student['full_name'];
$initial = strtoupper(substr($student_name, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Acadify</title>
    <link rel="stylesheet" href="profile.css">
</head>

<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">🎓</div>
            <h2>Assign<span>Ease</span></h2>
            <p>Student Portal</p>
        </div>

        <p class="nav-heading">MENU</p>

        <nav>
            <a href="dashboard.php"><span>▦</span> Dashboard</a>
            <a href="assignments.php"><span>📚</span> My Assignments</a>
            <a href="submit_assignment.php"><span>📤</span> Submit Assignment</a>
            <a href="submission_history.php"><span>🕒</span> Submission History</a>
            <a href="performance.php"><span>📊</span> My Performance</a>
            <a href="profile.php" class="active"><span>👤</span> My Profile</a>
        </nav>

        <div class="sidebar-art">
            <div class="art-glow"></div>
            <div class="art-books">📚</div>
            <p>Learn. Grow. Achieve.</p>
        </div>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-btn">↪ &nbsp; Logout</a>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div class="page-title">
                <h1>My Profile</h1>
                <p>View and manage your personal & academic information</p>
            </div>

            <div class="student-info">
                <div class="avatar"><?php echo htmlspecialchars($initial); ?></div>
                <div>
                    <strong><?php echo htmlspecialchars($student_name); ?></strong>
                    <small>Student</small>
                </div>
            </div>
        </header>

        <div class="profile-layout">

            <!-- Left Profile Card -->
            <section class="identity-card">

                <div class="identity-cover">
                    <div class="cover-circle one"></div>
                    <div class="cover-circle two"></div>
                </div>

                <div class="identity-content">

                    <div class="large-avatar">
                        <?php echo htmlspecialchars($initial); ?>
                    </div>

                    <h2><?php echo htmlspecialchars($student_name); ?></h2>

                    <span class="student-label">🎓 Student Account</span>

                    <span class="active-label">
                        <i></i> Active Student
                    </span>

                    <div class="identity-divider"></div>

                    <div class="identity-detail">
                        <span>👤</span>
                        <div>
                            <small>Student ID</small>
                            <strong><?php echo htmlspecialchars((string)$student['student_id']); ?></strong>
                        </div>
                    </div>

                    <div class="identity-detail">
                        <span>🎓</span>
                        <div>
                            <small>Course</small>
                            <strong><?php echo htmlspecialchars($student['course']); ?></strong>
                        </div>
                    </div>

                    <div class="identity-detail">
                        <span>📅</span>
                        <div>
                            <small>Roll Number</small>
                            <strong><?php echo htmlspecialchars($student['roll_no']); ?></strong>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Right Content -->
            <div class="profile-right">

                <section class="welcome-banner">
                    <div class="welcome-text">
                        <span class="welcome-tag">YOUR STUDENT SPACE</span>
                        <h2>Welcome, <?php echo htmlspecialchars($student_name); ?>! 👋</h2>
                        <p>Here is your registered profile information.</p>
                        <a href="edit_profile.php" class="edit-profile-btn">
    ✏️ Edit Profile
</a>
                    </div>
                    <div class="welcome-art">💻</div>
                    <div class="banner-decoration"></div>
                </section>

                <section class="information-card">

                    <div class="section-heading">
                        <div class="heading-icon">♙</div>
                        <div>
                            <h2>Personal Information</h2>
                            <p>Your registered account details</p>
                        </div>
                    </div>

                    <div class="details-grid">

                        <div class="detail-box">
                            <div class="detail-icon purple">👤</div>
                            <div>
                                <span>Full Name</span>
                                <h3><?php echo htmlspecialchars($student['full_name']); ?></h3>
                            </div>
                        </div>

                        <div class="detail-box">
                            <div class="detail-icon pink">✉</div>
                            <div>
                                <span>Email Address</span>
                                <h3><?php echo htmlspecialchars($student['email']); ?></h3>
                            </div>
                        </div>

                        <div class="detail-box">
                            <div class="detail-icon blue">#</div>
                            <div>
                                <span>Roll Number</span>
                                <h3><?php echo htmlspecialchars($student['roll_no']); ?></h3>
                            </div>
                        </div>

                        <div class="detail-box">
                            <div class="detail-icon violet">🎓</div>
                            <div>
                                <span>Course</span>
                                <h3><?php echo htmlspecialchars($student['course']); ?></h3>
                            </div>
                        </div>

                    </div>
                </section>

                <section class="summary-grid">

                    <div class="summary-card account-card">
                        <div class="summary-icon">▣</div>
                        <div>
                            <span>Account Type</span>
                            <h3>Student</h3>
                        </div>
                    </div>

                    <div class="summary-card status-card">
                        <div class="summary-icon">✓</div>
                        <div>
                            <span>Account Status</span>
                            <h3>Active</h3>
                        </div>
                    </div>

                    <div class="summary-card id-card">
                        <div class="summary-icon">▦</div>
                        <div>
                            <span>Student ID</span>
                            <h3><?php echo htmlspecialchars((string)$student['student_id']); ?></h3>
                        </div>
                    </div>

                </section>

                <div class="security-note">
                    <span>🔒</span>
                    <p>Your account information is securely stored and protected.</p>
                </div>

            </div>
        </div>

        <footer>
            © 2026 Acadify | Online Assignment Submission System
        </footer>

    </main>
</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
