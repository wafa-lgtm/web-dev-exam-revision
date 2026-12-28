<?php session_start(); ?>
<form action="check_login.php" method="POST">
  <label for="username">Username:</label>
  <input type="text" id="username" name="username">
  <label for="password">Password:</label>
  <input type="password" id="password" name="password">
  <input type="submit" value="Log in">
</form>
<?php
if (isset($_SESSION["login_error"])) {
    echo "<p>" . $_SESSION["login_error"] . "</p>";
    unset($_SESSION["login_error"]);
}
?>
