<?php
mysqli_report(MYSQLI_REPORT_OFF); // recent PHP versions: lets "or die" show its own message
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];
    $role = $_POST["role"];
    if ($username == "" || $email == "" || $password == "" || $confirm == "") {
        $errors[] = "All fields are required.";
    } elseif ($password != $confirm) {
        $errors[] = "The passwords do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
    if (count($errors) == 0) {
        $result = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE username = '$username'")
            or die("Problem reading table: " . mysqli_error($dbLocalhost));

        if (mysqli_num_rows($result) > 0) {
            $errors[] = "This username is already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO user_account (username, password, email, role)
                    VALUES ('$username', '$hash', '$email', '$role')";
            if (mysqli_query($dbLocalhost, $sql)) {
                $success = "Account created. You can now log in.";
            } else {
                $errors[] = "Could not create the account: " . mysqli_error($dbLocalhost);
            }
        }
    }
}
foreach ($errors as $error) {
    echo "<p>$error</p>";
}
echo "<p>$success</p>";
?>
