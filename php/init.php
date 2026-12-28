<?php
mysqli_report(MYSQLI_REPORT_OFF); // recent PHP versions: lets "or die" show its own message
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
$sql = "CREATE DATABASE IF NOT EXISTS attendance";
mysqli_query($dbLocalhost, $sql)
    or die("Error creating database: " . mysqli_error($dbLocalhost));
echo "<p>Database created (or already exists).</p>";

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));
$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role ENUM('student','prof','admin') NOT NULL
)";
mysqli_query($dbLocalhost, $sql)
    or die("Error creating user_account: " . mysqli_error($dbLocalhost));
echo "<p>Table user_account created (or already exists).</p>";
?>
