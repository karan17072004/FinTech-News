<?php
$cat = $_GET['cat'] ?? 'finance';
$apiKey = 'YOUR_NEWSAPI_KEY';
$url = "https://newsapi.org/v2/everything?q=$cat&apiKey=$apiKey";
echo file_get_contents($url);
?>