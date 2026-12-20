<?php
require_once("db.php");

$email = mysqli_real_escape_string($conn, trim($_GET["email"]));
$result = mysqli_query($conn, "SELECT * FROM user_account WHERE email = '$email'")
    or die("error");
if (mysqli_num_rows($result) > 0) {
    echo "used";
} else {
    echo "available";
}
?>
