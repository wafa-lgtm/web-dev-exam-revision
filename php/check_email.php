<?php
mysqli_report(MYSQLI_REPORT_OFF); // recent PHP versions: lets "or die" show its own message
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));
header("Content-Type: application/json");
$email = $_POST["email"];
$result = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE email = '$email'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));
if (mysqli_num_rows($result) > 0) {
    echo json_encode(["available" => false, "message" => "This email is already used."]);
} else {
    echo json_encode(["available" => true, "message" => "This email is available."]);
}
?>
