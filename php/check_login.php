<?php
require_once("db.php");

$username = mysqli_real_escape_string($conn, trim($_POST["username"]));
$password = $_POST["password"];
$result = mysqli_query($conn, "SELECT * FROM user_account WHERE username = '$username'")
    or die("Problem reading table: " . mysqli_error($conn));
$user = mysqli_fetch_assoc($result);
if ($user && password_verify($password, $user["password"])) {
    session_start();
    session_regenerate_id(true);

    $_SESSION["user_id"]  = $user["user_id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"]     = $user["role"];
    if ($user["role"] === "student") {
        header("Location: student.php");
    } elseif ($user["role"] === "prof") {
        header("Location: professor.php");
    } else {
        header("Location: admin.php");
    }
    exit;
} else {
    echo "<p>Wrong username or password</p>";
}
?>
