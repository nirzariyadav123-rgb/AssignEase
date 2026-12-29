
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Get student's course
$studentQuery = mysqli_prepare(
    $conn,
    "SELECT course FROM students WHERE student_id = ?"
);

mysqli_stmt_bind_param($studentQuery, "i", $student_id);
mysqli_stmt_execute($studentQuery);

$studentResult = mysqli_stmt_get_result($studentQuery);
$student = mysqli_fetch_assoc($studentResult);

$course = $student['course'] ?? '';

mysqli_stmt_close($studentQuery);

// Fetch assignments for student's course or all students
$sql = "
    SELECT a.*,
    (
        SELECT COUNT(*)
        FROM submissions s
        WHERE s.student_id = ?
        AND s.assignment_title = a.title
        AND s.subject = a.subject
    ) AS submitted
    FROM assignments a
    WHERE a.course = 'ALL' OR a.course = ?
    ORDER BY a.due_date ASC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "is", $student_id, $course);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$total = mysqli_num_rows($result);
$submitted = 0;

$assignments = [];

while ($row = mysqli_fetch_assoc($result)) {
    $assignments[] = $row;

    if ($row['submitted'] > 0) {
        $submitted++;
    }
}

$pending = $total - $submitted;
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Assignments | AssignEase</title>

<link rel="stylesheet" href="dash.css">
<link rel="stylesheet" href="assignments.css">

</head>

<body>

<div class="dashboard-container">

    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">📚</div>
            <div>
                <h2>Assign<span>Ease</span></h2>
                <p>Student Portal</p>
            </div>
        </div>

        <p class="nav-heading">MENU</p>

        <nav>
            <a href="dashboard.php">▦ Dashboard</a>
            <a href="assignments.php" class="active">📚 My Assignments</a>
            <a href="submit_assignment.php">📤 Submit Assignment</a>
            <a href="submission_history.php">🕒 Submission History</a>
            <a href="performance.php">📊 My Performance</a>
            <a href="profile.php">👤 My Profile</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-btn">↪ Logout</a>
        </div>

    </aside>


    <main class="main-content">

        <header class="topbar">

            <div>
                <h1>My Assignments 📚</h1>
                <p>View and complete your teacher-assigned tasks.</p>
            </div>

            <div class="student-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($student_name, 0, 1)); ?>
                </div>

                <div class="student-details">
                    <strong>
                        <?php echo htmlspecialchars($student_name); ?>
                    </strong>
                    <small>Student</small>
                </div>
            </div>

        </header>


        <section class="assignment-stats">

            <div class="assignment-stat-card purple-stat">
                <div class="assignment-stat-icon">📚</div>
                <p>Total Assignments</p>
                <h2><?php echo $total; ?></h2>
                <span>Assigned tasks</span>
            </div>

            <div class="assignment-stat-card orange-stat">
                <div class="assignment-stat-icon">⏳</div>
                <p>Pending</p>
                <h2><?php echo $pending; ?></h2>
                <span>Not submitted yet</span>
            </div>

            <div class="assignment-stat-card green-stat">
                <div class="assignment-stat-icon">✔️</div>
                <p>Submitted</p>
                <h2><?php echo $submitted; ?></h2>
                <span>Successfully uploaded</span>
            </div>

        </section>


        <section class="assignment-content-box">

            <div class="assignment-content-header">
                <div>
                    <h2>Assignments From Teachers</h2>
                    <p>Complete your assignments before the due date.</p>
                </div>
            </div>

            <div class="teacher-assignment-list">

                <?php if ($total > 0) { ?>

                    <?php foreach ($assignments as $assignment) { ?>

                        <div class="teacher-assignment-card">

                            <div class="assignment-card-top">
                                <span class="assignment-book">📚</span>

                                <span class="assignment-status">
                                    <?php
                                    echo $assignment['submitted'] > 0
                                        ? 'Submitted'
                                        : 'Pending';
                                    ?>
                                </span>
                            </div>

                            <h3>
                                <?php echo htmlspecialchars($assignment['title']); ?>
                            </h3>

                            <p class="assignment-subject">
                                📖 <?php echo htmlspecialchars($assignment['subject']); ?>
                            </p>

                            <p class="assignment-description">
                                <?php
                                echo nl2br(htmlspecialchars(
                                    $assignment['description'] ?? ''
                                ));
                                ?>
                            </p>

                            <div class="assignment-due">
                                📅 Due Date:
                                <?php echo htmlspecialchars($assignment['due_date']); ?>
                            </div>

                            <?php if ($assignment['submitted'] == 0) { ?>

                                <a
                                    href="submit_assignment.php?assignment_id=<?php
                                    echo (int)$assignment['assignment_id'];
                                    ?>"
                                    class="assignment-submit-btn">
                                    Submit Assignment →
                                </a>

                            <?php } else { ?>

                                <span class="already-submitted">
                                    ✓ Already Submitted
                                </span>

                            <?php } ?>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="assignment-empty-state">
                        <div class="empty-illustration">📂</div>

                        <h2>No assignments yet!</h2>

                        <p>
                            Your teacher has not published any assignments
                            for your course yet.
                        </p>
                    </div>

                <?php } ?>

            </div>

        </section>

        <footer>
            © 2026 AssignEase | Online Assignment Submission System
        </footer>

    </main>

</div>

</body>
</html>

<?php mysqli_stmt_close($stmt); ?>
