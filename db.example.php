<?php

$host = "localhost";
$username = "your_database_username";
$password = "your_database_password";
$database = "online_assignment";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>