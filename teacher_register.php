
<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $password = $_POST['password'];

    if ($full_name == "" || $email == "" ||
        $subject == "" || $password == "") {

        $message = "Please fill all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email address.";

    } elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT teacher_id FROM teachers WHERE email = ?"
        );

        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $message = "Email is already registered.";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO teachers
                    (full_name, email, subject, password)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $full_name,
                $email,
                $subject,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check);
                header("Location: teacher_register.php?success=1");
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration | Acadify</title>
    <link rel="stylesheet" href="teacher_auth.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <div class="auth-icon">🎓</div>

        <h1>Teacher Registration</h1>
        <p class="subtitle">Create your Acadify teacher account</p>

        <?php if ($message != ""): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Full Name</label>
            <input type="text" name="full_name"
                   placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Subject</label>
            <input type="text" name="subject"
                   placeholder="Enter your subject" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Create password"
                   minlength="6" required>

            <button type="submit">Create Teacher Account</button>

        </form>

        <p class="login-link">
            Already registered?
            <a href="teacher_login.php">Login Here</a>
        </p>

        <a href="login.php" class="back-link">
            ← Back to Student Login
        </a>

    </div>

</div>

</body>
</html>
