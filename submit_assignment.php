<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['student_name'] ?? 'Student';

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["assignment_title"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (!isset($_FILES["assignment_file"]) || $_FILES["assignment_file"]["error"] !== UPLOAD_ERR_OK) {
        $error_message = "Please select a file to upload.";
    } else {

        $file = $_FILES["assignment_file"];
        $originalName = basename($file["name"]);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowedExtensions = ["pdf", "doc", "docx", "zip"];

        if (!in_array($extension, $allowedExtensions)) {
            $error_message = "Invalid file type. Upload PDF, DOC, DOCX or ZIP.";
        } elseif ($file["size"] > 10 * 1024 * 1024) {
            $error_message = "File size must be less than 10 MB.";
        } else {

            $uploadDir = __DIR__ . "/uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newFileName = uniqid("assignment_", true) . "." . $extension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($file["tmp_name"], $destination)) {

    $student_id = $_SESSION['student_id'];

    $sql = "INSERT INTO submissions 
    (student_id, assignment_title, subject, description, file_name) 
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issss",
        $student_id,
        $title,
        $subject,
        $description,
        $newFileName
    );

    if (mysqli_stmt_execute($stmt)) {
        $success_message = "Assignment submitted successfully!";
    } else {
        $error_message = "Database error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);

} else {
    $error_message = "Upload failed. Please try again.";
}
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Assignment - Acadify</title>

    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="submit.css">
</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">
            <h2>📚 Acadify</h2>
            <p>Student Portal</p>
        </div>

        <p class="menu-title">MENU</p>

        <nav>
            <a href="dashboard.php">▦ Dashboard</a>
            <a href="assignments.php">📚 My Assignments</a>
            <a href="submit_assignment.php" class="active">📤 Submit Assignment</a>
            <a href="submission_history.php">🕒 Submission History</a>
            <a href="performance.php">📊 My Performance</a>
            <a href="profile.php">👤 My Profile</a>
        </nav>

        <div class="sidebar-bottom">
            <p>Learn • Submit • Grow 🚀</p>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Header -->
        <header class="topbar">

            <div>
                <h1>Submit Assignment 📤</h1>
                <p>Upload your work and complete your tasks on time.</p>
            </div>

            <div class="student-info">

                <div class="avatar">
                    <?php echo strtoupper(substr($student_name, 0, 1)); ?>
                </div>

                <div>
                    <strong><?php echo htmlspecialchars($student_name); ?></strong>
                    <p>Student</p>
                </div>

            </div>

        </header>

        <!-- Assignment Submission Section -->
        <section class="submission-container">

            <div class="submission-heading">
                <h2>Submit Your Work ✨</h2>
                <p>Fill in the details below and upload your assignment file.</p>
            </div>
<?php if (!empty($success_message)) { ?>
    <div class="success-message">
        ✅ <?php echo $success_message; ?>
    </div>
<?php } ?>

<?php if (!empty($error_message)) { ?>
    <div class="error-message">
        ⚠️ <?php echo $error_message; ?>
    </div>
<?php } ?>
            <form action="#" method="POST" enctype="multipart/form-data">

                <!-- Assignment Title -->
                <div class="form-group">
                    <label for="assignment_title">Assignment Title</label>

                    <input
                        type="text"
                        id="assignment_title"
                        name="assignment_title"
                        placeholder="Enter assignment title"
                        required
                    >
                </div>

                <!-- Subject -->
                <div class="form-group">
                    <label for="subject">Subject</label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter subject name"
                        required
                    >
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Write a short description about your assignment..."
                        rows="4"
                    ></textarea>
                </div>

                <!-- File Upload -->
                <div class="form-group">
                    <label>Upload Assignment</label>

                    <div class="upload-box">

                        <div class="upload-icon">📁</div>

                        <h3>Select your assignment file</h3>

                        <p>PDF, DOC, DOCX or ZIP files</p>

                        <input
                            type="file"
                            name="assignment_file"
                            accept=".pdf,.doc,.docx,.zip"
                            required
                        >

                    </div>
                </div>

                <!-- Buttons -->
                <div class="form-buttons">

                    <button type="reset" class="reset-btn">
                        Clear Form
                    </button>

                    <button type="submit" class="submit-btn">
                        📤 Submit Assignment
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>