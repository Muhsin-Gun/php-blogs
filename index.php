<?php
// index.php — main router (full)
session_start();

// === PAGE ROUTING ===
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// allowed pages (expand this list if you add more layout/auth/dashboard files)
$allowed = [
    "home","blogs","categories","about","contact",
    "login","register",
    "admin_login","admin_register","admin_dashboard",
    "blogger_login","blogger_register","blogger_dashboard",
    // optional extra pages you may have
    "create_post","manage_users","all_posts","site_settings","edit_post"
];

// sanitize incoming page name
if (!preg_match('/^[a-z0-9_]+$/i', $page) || !in_array($page, $allowed)) {
    $page = 'home';
}

// map page to file path
if (strpos($page, 'admin_') === 0) {
    // admin_* maps to auth/admin/{login|register} or dashboards/admin_dashboard
    $suffix = substr($page, strlen('admin_'));
    if ($suffix === 'dashboard') {
        $file = __DIR__ . "/dashboards/admin_dashboard.php";
    } else {
        $file = __DIR__ . "/auth/admin/{$page}.php"; // e.g. auth/admin/admin_login.php
    }
} elseif (strpos($page, 'blogger_') === 0) {
    // blogger_* maps to auth/blogger/{login|register} or dashboards/blogger_dashboard
    $suffix = substr($page, strlen('blogger_'));
    if ($suffix === 'dashboard') {
        $file = __DIR__ . "/dashboards/blogger_dashboard.php";
    } else {
        $file = __DIR__ . "/auth/blogger/{$page}.php"; // e.g. auth/blogger/blogger_login.php
    }
} elseif (in_array($page, ['login','register'])) {
    $file = __DIR__ . "/auth/{$page}.php";
} elseif (in_array($page, ['admin_dashboard','blogger_dashboard'])) {
    $file = __DIR__ . "/dashboards/{$page}.php";
} else {
    $file = __DIR__ . "/layouts/{$page}.php";
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CarsBlog</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="topnav">
  <div class="nav-left">
    <a class="brand" href="index.php?page=home">🚗 CarsBlog</a>
    <nav class="nav-links">
      <a href="index.php?page=home">Home</a>
      <a href="index.php?page=blogs">Blogs</a>
      <a href="index.php?page=categories">Categories</a>
      <a href="index.php?page=about">About</a>
      <a href="index.php?page=contact">Contact</a>
    </nav>
  </div>

  <div class="nav-right">
    <div class="dropdown">
      <button class="dropbtn" aria-haspopup="true" aria-expanded="false">Dashboards ▾</button>
      <div class="dropdown-content" role="menu">
        <a role="menuitem" href="index.php?page=admin_dashboard">Admin Dashboard</a>
        <a role="menuitem" href="index.php?page=blogger_dashboard">Blogger Dashboard</a>
      </div>
    </div>

    <?php if (!empty($_SESSION['username'])): ?>
      <div class="user-area">
        <span class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
        <a class="btn small" href="logout.php">Logout</a>
      </div>
    <?php else: ?>
      <div class="auth-links">
        <a class="btn small" href="index.php?page=login">Login</a>
        <a class="btn outline small" href="index.php?page=register">Register</a>
      </div>
    <?php endif; ?>
  </div>
</header>

<main class="container">
  <?php
  if (file_exists($file)) {
      require $file;
  } else {
      http_response_code(404);
      echo "<div class='card'><h2>404 - Page not found</h2><p>Expected file: <code>" . htmlspecialchars($file) . "</code></p></div>";
  }
  ?>
</main>

<footer class="footer">
  <div>© <?= date('Y') ?> CarsBlog</div>
</footer>

<script>
  // small JS for dropdown keyboard/mouse accessibility and mobile toggle
  (function(){
    // dropdown show/hide (hover on desktop, click on mobile)
    const drop = document.querySelector('.dropdown');
    const btn = document.querySelector('.dropbtn');
    const content = document.querySelector('.dropdown-content');

    // open on hover (desktop)
    drop.addEventListener('mouseenter', () => {
      content.style.display = 'block';
      btn.setAttribute('aria-expanded','true');
    });
    drop.addEventListener('mouseleave', () => {
      content.style.display = '';
      btn.setAttribute('aria-expanded','false');
    });

    // also toggle on click (helpful for touch)
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (content.style.display === 'block') {
        content.style.display = '';
        btn.setAttribute('aria-expanded','false');
      } else {
        content.style.display = 'block';
        btn.setAttribute('aria-expanded','true');
      }
    });

    // close if clicked outside
    document.addEventListener('click', (e) => {
      if (!drop.contains(e.target)) {
        content.style.display = '';
        btn.setAttribute('aria-expanded','false');
      }
    });
  })();
</script>

</body>
</html>


