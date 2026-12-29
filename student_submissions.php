
<?php
session_start();
include "db.php";

// Teacher login check
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$message = "";

// Update marks and feedback
if (isset($_POST['update_marks'])) {

    $submission_id = $_POST['submission_id'];
    $marks = $_POST['marks'];
    $feedback = trim($_POST['teacher_feedback']);

    if ($marks < 0 || !is_numeric($marks)) {
        $message = "Please enter valid marks.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE submissions
             SET marks = ?, teacher_feedback = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "dsi",
            $marks,
            $feedback,
            $submission_id
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Marks and feedback updated successfully!";
        } else {
            $message = "Error updating marks.";
        }
    }
}

// Fetch student submissions
$sql = "SELECT 
            s.id,
            s.student_id,
            st.full_name,
            st.roll_no,
            s.assignment_title,
            s.subject,
            s.file_name,
            s.submission_date,
            s.status,
            s.marks,
            s.teacher_feedback
        FROM submissions s
        LEFT JOIN students st
        ON s.student_id = st.student_id
        ORDER BY s.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Submissions</title>


<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #eef0ff, #f8f7ff, #e9edff);
    margin: 0;
    padding: 45px 30px;
    color: #252b48;
}

.container {
    background: rgba(255,255,255,0.95);
    padding: 35px;
    border-radius: 22px;
    max-width: 1500px;
    margin: auto;
    box-shadow: 0 12px 40px rgba(65,75,150,0.10);
    border: 1px solid rgba(255,255,255,0.8);
}

h2 {
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #343b75;
    letter-spacing: -0.5px;
}

.subtitle {
    color: #858ba5;
    font-size: 14px;
    margin-bottom: 30px;
}

.message {
    color: #16865d;
    font-weight: 600;
    margin: 15px 0;
}

.table-container {
    overflow-x: auto;
    border-radius: 15px;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 1100px;
}

th {
    background: linear-gradient(135deg, #5968df, #8064e9);
    color: white;
    padding: 19px 13px;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    white-space: nowrap;
}

th:first-child {
    border-radius: 12px 0 0 12px;
}

th:last-child {
    border-radius: 0 12px 12px 0;
}

td {
    padding: 22px 12px;
    text-align: center;
    font-size: 13px;
    color: #515773;
    border-bottom: 1px solid #edf0fa;
    background: white;
}

tr:hover td {
    background: #f8f8ff;
}

input, textarea {
    width: 115px;
    padding: 11px;
    border: 1px solid #e0e3f2;
    border-radius: 9px;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #41486b;
    background: #fafaff;
    outline: none;
    transition: 0.3s;
}

input:focus, textarea:focus {
    border-color: #7568e8;
    box-shadow: 0 0 0 3px rgba(117,104,232,0.12);
    background: white;
}

textarea {
    height: 65px;
    resize: vertical;
}

button {
    background: linear-gradient(135deg, #5968df, #8064e9);
    color: white;
    padding: 11px 19px;
    border: none;
    border-radius: 9px;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 5px 12px rgba(89,104,223,0.2);
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(89,104,223,0.3);
}

a {
    color: #6269df;
    text-decoration: none;
    font-weight: 600;
}

a:hover {
    color: #8a57d8;
    text-decoration: underline;
}

.back {
    display: inline-block;
    margin-top: 30px;
    font-size: 14px;
    font-weight: 600;
    color: #6269df;
    transition: 0.3s;
}

.back:hover {
    transform: translateX(-4px);
}

@media (max-width: 768px) {
    body {
        padding: 15px;
    }

    .container {
        padding: 18px;
    }

    h2 {
        font-size: 23px;
    }
}
</style>


</head>

<body>

<div class="container">

<h2>Student Submissions</h2>

<p class="subtitle">
View submitted assignments and evaluate student performance.
</p>

<div class="message">
<?php echo htmlspecialchars($message); ?>
</div>

<div class="table-container">

<table>

<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Assignment</th>
    <th>Subject</th>
    <th>Submitted File</th>
    <th>Submission Date</th>
    <th>Status</th>
    <th>Marks</th>
    <th>Feedback</th>
    <th>Action</th>
</tr>

<?php

if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $formId = "grade_" . (int)$row['id'];

?>

<tr>

<td>
<?php echo (int)$row['id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['full_name'] ?? 'Unknown'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['roll_no'] ?? '-'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['assignment_title']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['subject']); ?>
</td>

<td>
<?php
if (!empty($row['file_name'])) {
    $file = basename($row['file_name']);
?>
<a href="uploads/<?php echo rawurlencode($file); ?>" target="_blank">
    View File
</a>
<?php
} else {
    echo "No File";
}
?>
</td>

<td>
<?php echo htmlspecialchars($row['submission_date'] ?? '-'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>
</td>

<td>
<input
    type="number"
    name="marks"
    form="<?php echo $formId; ?>"
    value="<?php echo htmlspecialchars((string)($row['marks'] ?? '')); ?>"
    min="0"
    step="0.01"
    required
>
</td>

<td>
<textarea
    name="teacher_feedback"
    form="<?php echo $formId; ?>"
><?php echo htmlspecialchars($row['teacher_feedback'] ?? ''); ?></textarea>
</td>

<td>

<form method="POST" id="<?php echo $formId; ?>">

<input
    type="hidden"
    name="submission_id"
    value="<?php echo (int)$row['id']; ?>"
>

<button type="submit" name="update_marks">
    Update
</button>

</form>

</td>

</tr>

<?php
    }

} else {

    echo "<tr><td colspan='11'>No student submissions found.</td></tr>";

}

?>

</table>

</div>

<a href="teacher_dashboard.php" class="back">
← Back to Teacher Dashboard
</a>

</div>

</body>
</html>
