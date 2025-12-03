<?php
include "config.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $categories = implode(",", $_POST['categories']);
  $stmt = $conn->prepare("INSERT INTO users (name, email, password, categories) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $pass, $categories);
  $stmt->execute();
  header("Location: login.php");
}
?>
<link rel="stylesheet" href="css/style.css">
<form method="POST">
  <h2>Register</h2>
  <input name="name" placeholder="Name" required><br>
  <input name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <label>Select Your Interests:</label><br>
  <input type="checkbox" name="categories[]" value="crypto"> Crypto<br>
  <input type="checkbox" name="categories[]" value="stock"> Stock<br>
  <input type="checkbox" name="categories[]" value="blockchain"> Blockchain<br>
  <button type="submit">Register</button>
</form>