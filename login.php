<?php
session_start();
include "config.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $res = $conn->query("SELECT * FROM users WHERE email='$email'");
  $user = $res->fetch_assoc();
  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['categories'] = $user['categories'];
    header("Location: home.php");
  } else {
    echo "<p style='color:red;'>Invalid login</p>";
  }
}
?>
<link rel="stylesheet" href="css/style.css">
<form method="POST">
  <h2>Login</h2>
  <input name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>