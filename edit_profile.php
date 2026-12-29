
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";
$error = "";

$sql = "SELECT full_name, email, roll_no, course
        FROM students WHERE student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$student) {
    die("Student not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $roll_no = trim($_POST['roll_no'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($full_name === '' || $email === '' ||
        $roll_no === '' || $course === '') {

        $error = "Please fill all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Check whether email is already used by another student
        $check = mysqli_prepare(
            $conn,
            "SELECT student_id FROM students
             WHERE email = ? AND student_id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $email, $student_id);
        mysqli_stmt_execute($check);
        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "This email is already registered.";

        } else {

            $update = mysqli_prepare(
                $conn,
                "UPDATE students
                 SET full_name = ?, email = ?, roll_no = ?, course = ?
                 WHERE student_id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "ssssi",
                $full_name,
                $email,
                $roll_no,
                $course,
                $student_id
            );

            if (mysqli_stmt_execute($update)) {
                $_SESSION['student_name'] = $full_name;
                mysqli_stmt_close($update);
                mysqli_stmt_close($check);
                mysqli_close($conn);

                header("Location: profile.php?updated=1");
                exit();

            } else {
                $error = "Unable to update profile. Please try again.";
            }

            mysqli_stmt_close($update);
        }

        mysqli_stmt_close($check);
    }

    // Keep entered values in the form if validation fails
    $student['full_name'] = $full_name;
    $student['email'] = $email;
    $student['roll_no'] = $roll_no;
    $student['course'] = $course;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Acadify</title>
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
            <a href="dashboard.php">▦ Dashboard</a>
            <a href="assignments.php">📚 My Assignments</a>
            <a href="submit_assignment.php">📤 Submit Assignment</a>
            <a href="submission_history.php">🕒 Submission History</a>
            <a href="performance.php">📊 My Performance</a>
            <a href="profile.php" class="active">👤 My Profile</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-btn">↪ Logout</a>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div class="page-title">
                <h1>Edit Profile</h1>
                <p>Update your personal and academic information.</p>
            </div>
        </header>

        <section class="information-card edit-form-card">

            <div class="section-heading">
                <div class="heading-icon">✏️</div>
                <div>
                    <h2>Edit Your Information</h2>
                    <p>Make changes to your registered details</p>
                </div>
            </div>

            <?php if ($error !== ""): ?>
                <div class="form-message error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="edit_profile.php">

                <div class="edit-form-grid">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name"
                            value="<?php echo htmlspecialchars($student['full_name']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email"
                            value="<?php echo htmlspecialchars($student['email']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Roll Number</label>
                        <input type="text" name="roll_no"
                            value="<?php echo htmlspecialchars($student['roll_no']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Course</label>
                        <input type="text" name="course"
                            value="<?php echo htmlspecialchars($student['course']); ?>"
                            required>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="profile.php" class="cancel-btn">Cancel</a>
                    <button type="submit" class="save-btn">💾 Save Changes</button>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
