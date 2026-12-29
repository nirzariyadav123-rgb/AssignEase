<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $roll = trim($_POST['roll_no']);
    $course = trim($_POST['course']);
    $password = $_POST['password'];

    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (full_name, email, roll_no, course, password)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $roll, $course, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration successful! You can login now.";
    } else {
        if (mysqli_errno($conn) == 1062) {
            $message = "Email or Roll Number already exists!";
        } else {
            $message = "Registration failed. Please try again.";
        }
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="auth-container">
    <h2>Student Registration</h2>
    <p>Create your student account</p>

    <?php if ($message != "") { ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <form method="POST" action="">

        <input type="text" name="full_name"
               placeholder="Full Name" required>

        <input type="email" name="email"
               placeholder="Email Address" required>

        <input type="text" name="roll_no"
               placeholder="Roll Number" required>

        <input type="text" name="course"
               placeholder="Course (e.g. MCA)" required>

        <input type="password" name="password"
               placeholder="Password (minimum 6 characters)"
               minlength="6" required>

        <button type="submit" name="register">Register</button>

    </form>

    <div class="bottom-text">
        Already have an account?
        <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>