
<?php
session_start();
include 'db.php';

// Check whether student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Acadify</title>
    <link rel="stylesheet" href="dash.css">
</head>
<body>

<div class="dashboard-container">

    <!-- Sidebar -->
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
    <a href="dashboard.php" class="active">▦ Dashboard</a>
    <a href="assignments.php">📚 My Assignments</a>
    <a href="submit_assignment.php">📤 Submit Assignment</a>
    <a href="submission_history.php">🕒 Submission History</a>
    <a href="performance.php">📊 My Performance</a>
    <a href="profile.php">👤 My Profile</a>
</nav>
        <div class="sidebar-illustration">
            <div class="illustration-circle">🎓</div>
            <h3>Keep learning!</h3>
            <p>Small steps lead to big achievements.</p>
            <div class="books">📚 📖 📓</div>
        </div>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-btn">↪ &nbsp; Logout</a>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <!-- Header -->
        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back! Here's your academic overview.</p>
            </div>

            <div class="student-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($student_name, 0, 1)); ?>
                </div>
                <div class="student-details">
                    <strong><?php echo htmlspecialchars($student_name); ?></strong>
                    <small>Student</small>
                </div>
            </div>
        </header>


        <!-- Welcome Banner -->
        <section class="welcome-section">

            <div class="welcome-text">
                <span class="welcome-tag">STUDENT PORTAL</span>

                <h2>Hello, <?php echo htmlspecialchars($student_name); ?>! 👋</h2>

                <p>
                    Stay organized, complete your assignments on time,
                    and keep moving toward your academic goals.
                </p>

                <a href="#" class="submit-button">+ Submit Assignment</a>
            </div>

            <div class="welcome-art">
                <div class="art-circle"></div>
                <div class="art-laptop">💻</div>
                <div class="art-book">📚</div>
                <div class="art-plant">🪴</div>
                <div class="art-pencil">✏️</div>
            </div>

        </section>


        <!-- Statistics -->
        <section class="stats-section">

            <div class="stat-card total-card">
                <div class="stat-top">
                    <div class="stat-icon">📚</div>
                    <span class="stat-label">Assignments</span>
                </div>
                <h2>12</h2>
                <p>Total assignments</p>
            </div>

            <div class="stat-card pending-card">
                <div class="stat-top">
                    <div class="stat-icon">⏳</div>
                    <span class="stat-label">Pending</span>
                </div>
                <h2>3</h2>
                <p>Need your attention</p>
            </div>

            <div class="stat-card submitted-card">
                <div class="stat-top">
                    <div class="stat-icon">✅</div>
                    <span class="stat-label">Submitted</span>
                </div>
                <h2>9</h2>
                <p>Successfully completed</p>
            </div>

            <div class="stat-card performance-card">
                <div class="stat-top">
                    <div class="stat-icon">⭐</div>
                    <span class="stat-label">Performance</span>
                </div>
                <h2>75%</h2>
                <p>Overall progress</p>
            </div>

        </section>


        <!-- Lower Dashboard -->
        <section class="dashboard-lower">

            <!-- Recent Assignments -->
            <div class="assignment-section">

                <div class="section-heading">
                    <div>
                        <h2>Recent Assignments</h2>
                        <p>Keep track of your work</p>
                    </div>
                    <a href="#">View All →</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Assignment</th>
                                <th>Subject</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Cloud Computing</td>
                                <td>Cloud</td>
                                <td>12 Dec</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>

                            <tr>
                                <td>Database Design</td>
                                <td>DBMS</td>
                                <td>15 Dec</td>
                                <td><span class="status submitted">Submitted</span></td>
                            </tr>

                            <tr>
                                <td>Machine Learning</td>
                                <td>AIML</td>
                                <td>18 Dec</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>

                            <tr>
                                <td>Operating Systems</td>
                                <td>OS</td>
                                <td>20 Dec</td>
                                <td><span class="status submitted">Submitted</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>


            <!-- Assignment Overview -->
            <div class="overview-section">

                <div class="section-heading">
                    <div>
                        <h2>Assignment Overview</h2>
                        <p>Your submission progress</p>
                    </div>
                </div>

                <div class="chart-area">
                    <div class="donut-chart">
                        <div class="donut-inner">
                            <h2>75%</h2>
                            <p>Completed</p>
                        </div>
                    </div>
                </div>

                <div class="chart-legend">
                    <div><span class="legend-dot submitted-dot"></span> Submitted <strong>9</strong></div>
                    <div><span class="legend-dot pending-dot"></span> Pending <strong>3</strong></div>
                </div>

            </div>

        </section>


        <!-- Quick Actions -->
        <section class="quick-actions">

            <div class="section-heading">
                <div>
                    <h2>Quick Actions</h2>
                    <p>What would you like to do today?</p>
                </div>
            </div>

            <div class="action-grid">

                <a href="#" class="action-card">
                    <div class="action-icon purple">📤</div>
                    <div>
                        <h3>Submit Assignment</h3>
                        <p>Upload your completed work</p>
                    </div>
                    <span class="action-arrow">→</span>
                </a>

                <a href="#" class="action-card">
                    <div class="action-icon blue">📋</div>
                    <div>
                        <h3>View Assignments</h3>
                        <p>Check tasks and deadlines</p>
                    </div>
                    <span class="action-arrow">→</span>
                </a>

            </div>

        </section>


        <footer>
            © 2026 Acadify | Online Assignment Submission System
        </footer>

    </main>

</div>

</body>
</html>