<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['student_name'] ?? 'Student';
$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM submissions WHERE student_id = ? ORDER BY submission_date DESC";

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
    <title>Submission History</title>

    <link rel="stylesheet" href="dash.css">
<style>
    
/* Main background */
.main-content {
    position: relative;
    min-height: 100vh;
    background: linear-gradient(135deg, #e9e5ff, #d8d0ff);
    overflow: hidden;
    isolation: isolate;
}

/* Background image */
.main-content::before {
    content: "";
    position: fixed;
    inset: 0 0 0 250px;
    background: url("https://images.unsplash.com/photo-1498050108023-c5249f4df085") center/cover no-repeat;
    filter: blur(8px);
    opacity: 0.15;
    z-index: -2;
}

.main-content::after {
    content: "";
    position: fixed;
    inset: 0 0 0 250px;
    background: linear-gradient(135deg, rgba(231,225,255,0.90), rgba(210,204,255,0.82));
    z-index: -1;
}

/* Header */
.topbar {
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.6);
    border-radius: 18px;
    padding: 20px 25px;
    margin-bottom: 28px;
    box-shadow: 0 8px 30px rgba(76,55,140,0.08);
}

/* Main history card */
.history-card {
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.7);
    padding: 30px;
    border-radius: 24px;
    margin-top: 20px;
    box-shadow: 0 15px 40px rgba(76,55,140,0.12);
    overflow-x: auto;
}

.history-card h2 {
    color: #30215f;
    font-size: 23px;
    margin-bottom: 25px;
}

/* Table */
.history-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
    min-width: 700px;
}

.history-table th {
    padding: 16px;
    text-align: left;
    color: #5b4b91;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    background: #eee9ff;
}

.history-table td {
    padding: 17px 16px;
    background: rgba(255,255,255,0.85);
    color: #44415c;
    border-top: 1px solid #eeeaff;
    border-bottom: 1px solid #eeeaff;
}

.history-table tbody tr {
    transition: 0.25s ease;
}

.history-table tbody tr:hover {
    transform: translateY(-3px);
}

.history-table tbody tr:hover td {
    background: #f8f5ff;
}

.history-table th:first-child,
.history-table td:first-child {
    border-radius: 12px 0 0 12px;
}

.history-table th:last-child,
.history-table td:last-child {
    border-radius: 0 12px 12px 0;
}

/* Status */
.status-badge {
    display: inline-block;
    background: #dcfce7;
    color: #15803d;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
}

/* File button */
.file-link {
    display: inline-block;
    background: #ede9fe;
    color: #6d28d9;
    padding: 8px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.2s;
}

.file-link:hover {
    background: #ddd6fe;
    transform: scale(1.04);
}

/* Empty state */
.empty-message {
    text-align: center;
    padding: 50px 20px;
    color: #77708f;
    background: rgba(255,255,255,0.55);
    border-radius: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .history-card {
        padding: 18px;
    }

    .topbar {
        padding: 16px;
    }
}
.main-content {
    padding: 30px !important;
    flex: 1 !important;
    min-width: 0 !important;
}
</style>
</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Acadify</h2>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="assignments.php">My Assignments</a>
            <a href="submit_assignment.php">Submit Assignment</a>
            <a href="submission_history.php" class="active">Submission History</a>
            <a href="performance.php">My Performance</a>
            <a href="profile.php">My Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <div class="topbar">
            <h1>Submission History</h1>

            <div class="student-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($student_name, 0, 1)); ?>
                </div>
                <span><?php echo htmlspecialchars($student_name); ?></span>
            </div>
        </div>

        <div class="history-card">

            <h2>My Submitted Assignments</h2>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>Assignment Title</th>
                            <th>Subject</th>
                            <th>Submission Date</th>
                            <th>File</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['assignment_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['subject']); ?>
                            </td>

                            <td>
                                <?php echo date("d M Y, h:i A", strtotime($row['submission_date'])); ?>
                            </td>

                            <td>
                                <a class="file-link"
                                   href="uploads/<?php echo rawurlencode($row['file_name']); ?>"
                                   target="_blank">
                                    View File
                                </a>
                            </td>

                            <td>
                                <span class="status-badge">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>
                </table>

            <?php } else { ?>

                <div class="empty-message">
                    <h3>No submissions yet</h3>
                    <p>You haven't submitted any assignments yet.</p>
                </div>

            <?php } ?>

        </div>

    </main>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>