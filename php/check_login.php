<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF); // recent PHP versions: lets "or die" show its own message
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));
$username = $_POST["username"];
$password = $_POST["password"];
$result = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE username = '$username'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));
$row = mysqli_fetch_assoc($result);
if ($row && password_verify($password, $row["password"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $row["user_id"];
    $_SESSION["username"] = $row["username"];
    $_SESSION["role"] = $row["role"];
    if ($row["role"] == "prof") {
        header("Location: professor.php");
    } elseif ($row["role"] == "admin") {
        header("Location: admin.php");
    } else {
        header("Location: student.php");
    }
    exit;
} else {
    $_SESSION["login_error"] = "Invalid username or password.";
    header("Location: login.php");
    exit;
}
?>
