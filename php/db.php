<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($conn, "attendance")
    or die("Could not select the database: " . mysqli_error($conn));
?>