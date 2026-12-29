
<?php
session_start();
include "db.php";

$message = "";

// Delete student
if (isset($_POST['delete_student'])) {
    $student_id = $_POST['student_id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM students WHERE student_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $student_id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Student deleted successfully!";
    } else {
        $message = "Unable to delete student.";
    }
}

// Fetch students
$sql = "SELECT student_id, full_name, roll_no, email, course
        FROM students
        ORDER BY student_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Management</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#eef0ff,#f8f7ff);
    margin: 0;
    padding: 40px 20px;
    color: #333;
}

.container {
    max-width: 1150px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 10px 35px rgba(60,70,150,0.10);
}

h2 {
    color: #4548a5;
    font-size: 28px;
    margin-bottom: 8px;
}

.subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 25px;
}

.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #f0efff;
    padding: 20px;
    border-radius: 13px;
    flex: 1;
}

.stat-card h3 {
    color: #6665c8;
    font-size: 14px;
    margin: 0;
}

.stat-card p {
    color: #4548a5;
    font-size: 27px;
    font-weight: 700;
    margin: 8px 0 0;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 750px;
}

th {
    background: linear-gradient(135deg,#5968df,#8064e9);
    color: white;
    padding: 17px;
    text-align: center;
    font-size: 13px;
}

th:first-child {
    border-radius: 10px 0 0 10px;
}

th:last-child {
    border-radius: 0 10px 10px 0;
}

td {
    padding: 17px 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
    font-size: 13px;
    color: #555;
}

tr:hover td {
    background: #f8f8ff;
}

.view-btn {
    background: #e9eaff;
    color: #5968df;
    padding: 8px 13px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
}

.delete-btn {
    background: #ffe9e9;
    color: #dc4545;
    border: none;
    padding: 8px 13px;
    border-radius: 7px;
    cursor: pointer;
    font-family: inherit;
    font-size: 12px;
}

.message {
    color: green;
    margin-bottom: 15px;
    font-weight: 600;
}

.back {
    display: inline-block;
    margin-top: 28px;
    color: #5968df;
    text-decoration: none;
    font-weight: 600;
}

@media(max-width:600px) {
    .container {
        padding: 18px;
    }

    .stats {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="container">

<h2>Student Management</h2>

<p class="subtitle">
View and manage all registered students.
</p>

<div class="stats">
    <div class="stat-card">
        <h3>Total Students</h3>
        <p>
            <?php echo ($result) ? mysqli_num_rows($result) : 0; ?>
        </p>
    </div>

    <div class="stat-card">
        <h3>Registered Students</h3>
        <p>
            <?php echo ($result) ? mysqli_num_rows($result) : 0; ?>
        </p>
    </div>
</div>

<div class="message">
    <?php echo htmlspecialchars($message); ?>
</div>

<div class="table-container">

<table>

<tr>
    <th>Student ID</th>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>

<td><?php echo htmlspecialchars($row['student_id']); ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['roll_no']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['course']); ?></td>

<td>

<a class="view-btn"
href="student_details.php?id=<?php echo urlencode($row['student_id']); ?>">
View
</a>

<form method="POST" style="display:inline;"
onsubmit="return confirm('Are you sure you want to delete this student?');">

<input type="hidden" name="student_id"
value="<?php echo htmlspecialchars($row['student_id']); ?>">

<button type="submit" name="delete_student"
class="delete-btn">
Delete
</button>

</form>

</td>

</tr>

<?php
    }

} else {
    echo "<tr><td colspan='6'>No students found.</td></tr>";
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
