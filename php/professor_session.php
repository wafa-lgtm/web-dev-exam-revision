<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] != "prof") {
    header("Location: index.php");
    exit;
}
?>
<h1>Welcome professor <?php echo $_SESSION["username"]; ?></h1>
