<?php
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS attendance")
    or die("Could not create the database: " . mysqli_error($conn));

mysqli_select_db($conn, "attendance")
    or die("Could not select the database: " . mysqli_error($conn));

echo "<p>Database attendance is ready</p>";
$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL UNIQUE,
    role     ENUM('student', 'prof', 'admin') NOT NULL
)";
mysqli_query($conn, $sql)
    or die("Could not create the table: " . mysqli_error($conn));

echo "<p>Table user_account is ready</p>";

mysqli_close($conn);
?>
