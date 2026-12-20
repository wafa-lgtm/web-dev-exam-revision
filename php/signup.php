<?php
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($conn, "attendance")
    or die("Could not select the database: " . mysqli_error($conn));
$username = trim($_POST["username"]);
$email    = trim($_POST["email"]);
$password = $_POST["password"];
$confirm  = $_POST["confirmPassword"];
$role     = $_POST["role"];
if (empty($username) || empty($email) || empty($password) || empty($confirm) || empty($role)) {
    echo "<p>All fields are required</p>";
} elseif ($password !== $confirm) {
    echo "<p>The two passwords are different</p>";
} else {
    $username = mysqli_real_escape_string($conn, $username);
    $email    = mysqli_real_escape_string($conn, $email);
    $role     = mysqli_real_escape_string($conn, $role);

    $result = mysqli_query($conn, "SELECT * FROM user_account WHERE username = '$username'");

    if (mysqli_num_rows($result) > 0) {
        echo "<p>This username already exists</p>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user_account (username, password, email, role)
                VALUES ('$username', '$hash', '$email', '$role')";
        if (mysqli_query($conn, $sql)) {
            echo "<p>Account created successfully</p>";
        } else {
            echo "<p>Account not created: " . mysqli_error($conn) . "</p>";
        }
    }
}

mysqli_close($conn);
?>
