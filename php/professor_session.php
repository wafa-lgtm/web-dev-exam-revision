<?php
session_start();
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] !== "prof") {
    if ($_SESSION["role"] === "student") {
        header("Location: student.php");
    } else {
        header("Location: admin.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><title>Session page</title></head>
<body>
  <h1>Welcome <?php echo htmlspecialchars($_SESSION["username"]); ?></h1>
</body>
</html>
