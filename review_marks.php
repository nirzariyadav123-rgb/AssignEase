
<?php
session_start();
include "db.php";

$sql = "SELECT
            st.full_name,
            st.roll_no,
            s.subject,
            s.marks
        FROM submissions s
        LEFT JOIN students st
        ON s.student_id = st.student_id
        ORDER BY s.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Review & Marks</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#eef0ff,#f8f7ff);
    padding: 40px 20px;
    margin: 0;
}

.container {
    max-width: 1000px;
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
    margin-bottom: 30px;
    font-size: 14px;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

th {
    background: linear-gradient(135deg,#5968df,#8064e9);
    color: white;
    padding: 18px;
    text-align: left;
    font-size: 14px;
}

th:first-child {
    border-radius: 10px 0 0 10px;
}

th:last-child {
    border-radius: 0 10px 10px 0;
}

td {
    padding: 20px 18px;
    border-bottom: 1px solid #eee;
    color: #555;
    font-size: 14px;
}

tr:hover td {
    background: #f8f8ff;
}

.marks {
    display: inline-block;
    background: #e8f8ef;
    color: #168653;
    padding: 7px 17px;
    border-radius: 20px;
    font-weight: 600;
}

.pending {
    color: #e09b26;
    background: #fff5df;
    padding: 7px 15px;
    border-radius: 20px;
    font-size: 12px;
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
        overflow-x: auto;
    }

    table {
        min-width: 500px;
    }
}
</style>
</head>

<body>

<div class="container">

<h2>Review & Marks</h2>

<p class="subtitle">
View student details, subjects and marks awarded by teachers.
</p>

<table>

<tr>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Subject</th>
    <th>Marks</th>
</tr>

<?php
if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td>
        <?php echo htmlspecialchars($row['full_name'] ?? 'Unknown'); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['roll_no'] ?? '-'); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['subject'] ?? '-'); ?>
    </td>

    <td>
        <?php if ($row['marks'] !== null && $row['marks'] !== '') { ?>
            <span class="marks">
                <?php echo htmlspecialchars($row['marks']); ?>
            </span>
        <?php } else { ?>
            <span class="pending">Not Evaluated</span>
        <?php } ?>
    </td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='4'>No records found.</td></tr>";
}
?>

</table>

<a href="teacher_dashboard.php" class="back">
← Back to Dashboard
</a>

</div>

</body>
</html>
