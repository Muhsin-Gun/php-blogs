<?php

// layouts/blogs.php
?>
<div class="card">
  <h2>All Blogs</h2>
  <div class="grid">
    <?php
    try {
      require __DIR__ . "/../db.php";
      $rows = $pdo->query("SELECT id,title,excerpt,author,created_at,category FROM posts ORDER BY created_at DESC")->fetchAll();
      if ($rows) {
        foreach ($rows as $r) {
          echo "<article class='card'>";
          echo "<div class='tag'>" . htmlspecialchars($r['category'] ?? 'Post') . "</div>";
          echo "<h3 class='post-title'>" . htmlspecialchars($r['title']) . "</h3>";
          echo "<div class='meta'>By " . htmlspecialchars($r['author']) . " • " . htmlspecialchars(substr($r['created_at'],0,10)) . "</div>";
          echo "<p>" . htmlspecialchars(substr($r['excerpt'],0,140)) . "...</p>";
          echo "</article>";
        }
      } else {
        echo "<p>No posts found.</p>";
      }
    } catch (Exception $e) {
      echo "<p>DB error — run init_db.php</p>";
    }
    ?>
  </div>
</div>
