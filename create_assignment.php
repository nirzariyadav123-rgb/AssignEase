
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id = $_SESSION['teacher_id'];
    $title = trim($_POST['title']);
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);
    $course = $_POST['course'];
    $due_date = $_POST['due_date'];

    if ($title == "" || $subject == "" || $due_date == "") {
        $error = "Please fill all required fields.";
    } else {

        $sql = "INSERT INTO assignments
        (teacher_id, title, subject, description, course, due_date)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isssss",
            $teacher_id,
            $title,
            $subject,
            $description,
            $course,
            $due_date
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Assignment published successfully!";
        } else {
            $error = "Unable to publish assignment.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Assignment | AssignEase</title>

<link rel="stylesheet" href="create_assignment.css">
</head>

<body>

<div class="page-container">

    <div class="form-card">

        <a href="teacher_dashboard.php" class="back-link">
            ← Back to Dashboard
        </a>

        <div class="form-heading">
            <div class="heading-icon">📚</div>
            <span>TEACHER WORKSPACE</span>
            <h1>Create New Assignment</h1>
            <p>Share a new learning task with your students.</p>
        </div>

        <?php if ($message != "") { ?>
            <div class="success">
                ✅ <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Assignment Title *</label>
                <input type="text" name="title"
                placeholder="Enter assignment title" required>
            </div>

            <div class="form-group">
                <label>Subject *</label>
                <input type="text" name="subject"
                placeholder="Enter subject name" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4"
                placeholder="Describe the assignment..."></textarea>
            </div>

            <div class="form-group">
                <label>Assign To *</label>

                <select name="course" required>
                    <option value="ALL">All Students</option>
                    <option value="MCA">MCA</option>
                    <option value="BCA">BCA</option>
                    <option value="B.Tech">B.Tech</option>
                </select>
            </div>

            <div class="form-group">
                <label>Due Date *</label>
                <input type="date" name="due_date"
                min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <button type="submit" class="publish-btn">
                🚀 Publish Assignment
            </button>

        </form>

    </div>

</div>

</body>
</html>
