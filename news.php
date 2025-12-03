<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$cat = $_GET['cat'] ?? "finance";
?>
<link rel="stylesheet" href="css/style.css">
<h2><?php echo ucfirst($cat); ?> News</h2>
<div id="news-box" class="news-box"></div>
<?php if (!$is_logged_in): ?>
  <p style="color:red;">* You must register to read full articles</p>
<?php endif; ?>
<script>
const isLoggedIn = <?php echo $is_logged_in ? 'true' : 'false'; ?>;
fetch("api/fetch_news.php?cat=<?php echo $cat; ?>")
.then(res => res.json())
.then(data => {
  let html = "";
  data.articles.forEach(n => {
    html += `<h3>${n.title}</h3><p>${n.description}</p>
             <a href="${isLoggedIn ? n.url : 'register.php'}" target="_blank">Read more</a><hr>`;
  });
  document.getElementById("news-box").innerHTML = html;
});
</script>