
<?php
session_start();

$page = isset($_GET["page"]) ? $_GET["page"] : "home";
$allowed = ["home","blogs","categories","about","contact","login","register"];

if (!in_array($page, $allowed)) {
    $page = "home";
}

// determine file: layouts or auth
$layouts = ["home","blogs","categories","about","contact"];
$auth = ["login","register"];

if (in_array($page, $auth)) {
    $file = __DIR__ . "/auth/{$page}.php";
} else {
    $file = __DIR__ . "/layouts/{$page}.php";
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cars Blog</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar">
  <div class="logo">🚗 CarsBlog</div>
  <button class="burger" onclick="document.getElementById('menu').classList.toggle('open')">☰</button>
  <ul id="menu" class="menu">
    <li><a href="index.php?page=home">Home</a></li>
    <li><a href="index.php?page=blogs">Blogs</a></li>
    <li><a href="index.php?page=categories">Categories</a></li>
    <li><a href="index.php?page=about">About</a></li>
    <li><a href="index.php?page=contact">Contact</a></li>
    <?php if (!empty($_SESSION["username"])): ?>
      <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION["username"]) ?>)</a></li>
    <?php else: ?>
      <li><a href="index.php?page=login">Login</a></li>
      <li><a href="index.php?page=register">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>

<main class="container">
<?php
if (file_exists($file)) {
    require $file;
} else {
    http_response_code(404);
    echo "<div class='card'><h2>404 - Page not found</h2><p>Expected file: " . htmlspecialchars($file) . "</p></div>";
}
?>
</main>

<footer class="site-footer">
  <div>© <?= date('Y') ?> CarsBlog</div>
</footer>

</body>
</html>