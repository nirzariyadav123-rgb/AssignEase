
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$message = "";

// Delete assignment
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST['delete_assignment'])) {

    $assignment_id = (int)$_POST['assignment_id'];

    $delete = mysqli_prepare(
        $conn,
        "DELETE FROM assignments
         WHERE assignment_id = ? AND teacher_id = ?"
    );

    mysqli_stmt_bind_param($delete, "ii", $assignment_id, $teacher_id);

    if (mysqli_stmt_execute($delete) && mysqli_stmt_affected_rows($delete) > 0) {
        $message = "Assignment deleted successfully!";
    } else {
        $message = "Unable to delete assignment.";
    }

    mysqli_stmt_close($delete);
}

// Fetch teacher assignments
$sql = "SELECT assignment_id, title, subject, description,
               course, due_date, created_at
        FROM assignments
        WHERE teacher_id = ?
        ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Assignments | Acadify</title>

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f2fc;
        color: #29204d;
    }

    .layout {
        display: flex;
        min-height: 100vh;
    }

    .sidebar {
        width: 270px;
        min-width: 270px;
        background: linear-gradient(160deg, #171039, #30205e);
        padding: 30px 20px;
        color: white;
    }

    .logo {
        text-align: center;
        margin-bottom: 45px;
    }

    .logo h2 {
        font-size: 27px;
    }

    .logo span {
        color: #bd8cff;
    }

    .logo p {
        color: #c5b8e6;
        font-size: 12px;
    }

    .menu-title {
        color: #a99acb;
        font-size: 11px;
        letter-spacing: 2px;
        margin: 20px 10px;
    }

    .sidebar a {
        display: block;
        padding: 13px;
        margin-bottom: 8px;
        border-radius: 12px;
        color: #ded5f5;
        text-decoration: none;
        font-size: 13px;
        transition: .3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: linear-gradient(110deg, #7136d9, #9855e9);
        color: white;
    }

    .logout {
        margin-top: 35px;
        border: 1px solid #7944c7;
        text-align: center;
    }

    .main {
        flex: 1;
        min-width: 0;
        padding: 35px;
    }

    .topbar {
        margin-bottom: 28px;
    }

    .topbar h1 {
        font-size: 28px;
        color: #291653;
    }

    .topbar p {
        color: #8b819e;
        font-size: 13px;
        margin-top: 5px;
    }

    .welcome {
        background: linear-gradient(110deg, #6230c8, #a16be9);
        color: white;
        padding: 27px;
        border-radius: 20px;
        margin-bottom: 25px;
        box-shadow: 0 10px 25px #8d56d633;
    }

    .welcome h2 {
        font-size: 22px;
        margin-bottom: 7px;
    }

    .welcome p {
        font-size: 12px;
        color: #eee3ff;
    }

    .summary {
        background: white;
        padding: 22px;
        border-radius: 17px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px #5c399810;
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .summary-icon {
        background: #eee4ff;
        color: #8043d5;
        border-radius: 13px;
        padding: 15px;
        font-size: 23px;
    }

    .summary h3 {
        font-size: 25px;
    }

    .summary p {
        font-size: 12px;
        color: #89809c;
    }

    .assignments-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 8px 28px #5c399810;
    }

    .card-heading {
        margin-bottom: 20px;
    }

    .card-heading h2 {
        font-size: 19px;
    }

    .card-heading p {
        color: #9388a5;
        font-size: 11px;
        margin-top: 4px;
    }

    .message {
        padding: 13px;
        background: #e7f8ef;
        color: #16834b;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    th {
        background: #f2eaff;
        color: #68449c;
        text-align: left;
        padding: 14px;
        font-size: 11px;
    }

    td {
        padding: 15px 14px;
        border-bottom: 1px solid #eee9f5;
        font-size: 12px;
        color: #514668;
    }

    tr:hover td {
        background: #fcfaff;
    }

    .subject {
        background: #eee5ff;
        color: #743ec7;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }

    .delete-btn {
        border: none;
        background: #ffe8e8;
        color: #c63c3c;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
    }

    .delete-btn:hover {
        background: #ffd4d4;
    }

    .empty {
        text-align: center;
        padding: 40px 15px;
        color: #9388a5;
        font-size: 13px;
    }

    .empty span {
        display: block;
        font-size: 40px;
        margin-bottom: 10px;
    }

    @media(max-width: 800px) {
        .layout {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
        }

        .main {
            padding: 20px;
        }
    }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">
            <h2>Acad<span>ify</span></h2>
            <p>Teacher Portal</p>
        </div>

        <p class="menu-title">MAIN MENU</p>

        <a href="teacher_dashboard.php">▦ Dashboard</a>
        <a href="create_assignment.php">＋ Create Assignment</a>
        <a href="manage_assignments.php" class="active">📚 Manage Assignments</a>
        <a href="teacher_submissions.php">📤 Student Submissions</a>
        <a href="review_marks.php">📝 Review & Marks</a>
        <a href="student_performance.php">📊 Student Performance</a>
        <a href="student_management.php">👥 Student Management</a>
        <a href="teacher_profile.php">👤 My Profile</a>

        <a href="teacher_logout.php" class="logout">↪ Logout</a>

    </aside>

    <main class="main">

        <header class="topbar">
            <h1>Manage Assignments</h1>
            <p>View and manage all your created assignments.</p>
        </header>

        <section class="welcome">
            <h2>Your Assignments 📚</h2>
            <p>Manage your assignments and keep track of deadlines.</p>
        </section>

        <section class="summary">
            <div class="summary-icon">📚</div>
            <div>
                <h3><?php echo $total; ?></h3>
                <p>Total Assignments Created</p>
            </div>
        </section>

        <section class="assignments-card">

            <div class="card-heading">
                <h2>All Assignments</h2>
                <p>Assignment details and available actions</p>
            </div>

            <?php if ($message != ""): ?>
                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($total > 0): ?>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Assignment Title</th>
                            <th>Subject</th>
                            <th>Course</th>
                            <th>Due Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?php echo (int)$row['assignment_id']; ?></td>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </strong>
                            </td>

                            <td>
                                <span class="subject">
                                    <?php echo htmlspecialchars($row['subject']); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['course'] ?? 'All'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['due_date']); ?>
                            </td>

                            <td>
                                <form method="POST" action="manage_assignments.php"
                                      onsubmit="return confirm('Are you sure you want to delete this assignment?');">

                                    <input type="hidden" name="assignment_id"
                                           value="<?php echo (int)$row['assignment_id']; ?>">

                                    <button type="submit" name="delete_assignment"
                                            class="delete-btn">
                                        🗑 Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                    </tbody>
                </table>

            </div>

            <?php else: ?>

                <div class="empty">
                    <span>📂</span>
                    No assignments created yet.
                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
