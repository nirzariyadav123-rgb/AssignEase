
<?php
session_start();
include 'db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Performance Summary
$sql = "SELECT COUNT(*) AS total,
        COUNT(marks) AS evaluated,
        AVG(marks) AS average_marks
        FROM submissions
        WHERE student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$total = $summary['total'] ?? 0;
$evaluated = $summary['evaluated'] ?? 0;
$pending = $total - $evaluated;
$average = $summary['average_marks'] !== null
    ? number_format((float)$summary['average_marks'], 2)
    : "N/A";

mysqli_stmt_close($stmt);

// Individual Assignment Details
$sql = "SELECT assignment_title, subject, submission_date,
        marks, teacher_feedback
        FROM submissions
        WHERE student_id = ?
        ORDER BY submission_date DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Performance | Acadify</title>
    <link rel="stylesheet" href="performance.css">
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <h2 class="logo">Acadify</h2>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="assignments.php">My Assignments</a>
            <a href="submit_assignment.php">Submit Assignment</a>
            <a href="submission_history.php">Submission History</a>
            <a href="performance.php" class="active">My Performance</a>
            <a href="profile.php">My Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <h1>My Performance</h1>

            <div class="student-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($student_name, 0, 1)); ?>
                </div>
                <strong><?php echo htmlspecialchars($student_name); ?></strong>
            </div>
        </header>

        <section class="welcome-card">
            <h2>Academic Performance</h2>
            <p>Track your assignment marks and teacher feedback.</p>
        </section>

        <section class="stats-grid">

            <div class="stat-card purple">
                <span>Total Submissions</span>
                <h2><?php echo $total; ?></h2>
                <p>Assignments submitted</p>
            </div>

            <div class="stat-card green">
                <span>Evaluated</span>
                <h2><?php echo $evaluated; ?></h2>
                <p>Assignments checked</p>
            </div>

            <div class="stat-card blue">
                <span>Pending Evaluation</span>
                <h2><?php echo $pending; ?></h2>
                <p>Awaiting marks</p>
            </div>

            <div class="stat-card orange">
                <span>Average Marks</span>
                <h2><?php echo $average; ?></h2>
                <p>Average evaluated marks</p>
            </div>

        </section>

        <section class="performance-section">

            <div class="section-heading">
                <h2>Assignment Performance</h2>
                <p>Your marks and teacher feedback</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Subject</th>
                            <th>Submission Date</th>
                            <th>Marks</th>
                            <th>Teacher Feedback</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($row['assignment_title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['subject']); ?>
                                </td>

                                <td>
                                    <?php
                                    echo $row['submission_date']
                                        ? date("d M Y, h:i A", strtotime($row['submission_date']))
                                        : "N/A";
                                    ?>
                                </td>

                                <td>
                                    <?php if ($row['marks'] !== null) { ?>
                                        <span class="marks">
                                            <?php echo htmlspecialchars((string)$row['marks']); ?>
                                        </span>
                                    <?php } else { ?>
                                        <span class="pending">Not Evaluated</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php
                                    echo !empty($row['teacher_feedback'])
                                        ? htmlspecialchars($row['teacher_feedback'])
                                        : '<span class="pending">No Feedback Yet</span>';
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="no-data">
                                No assignment submissions found.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>
                </table>
            </div>

        </section>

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
