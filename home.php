<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: register.php");
  exit;
}
$cats = explode(",", $_SESSION['categories']);
?>
<link rel="stylesheet" href="css/style.css">
<h2>Your News Dashboard</h2>
<?php
foreach ($cats as $cat) {
  echo "<a href='news.php?cat=$cat'>$cat News</a><br><br>";
}
?>
<a href="logout.php">Logout</a>