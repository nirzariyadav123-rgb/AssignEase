<?php
include 'db.php';

// Enter your registered email
$email = "yadavnirzari@gmail.com";

// Choose your new password
$new_password = "nirzari123";

$hashed_password = password_hash(
    $new_password,
    PASSWORD_DEFAULT
);

$sql = "UPDATE students SET password = ? WHERE email = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $email);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo "Password updated successfully!";
} else {
    echo "No password changed. Check your email or current password.";
}

mysqli_stmt_close($stmt);
?>