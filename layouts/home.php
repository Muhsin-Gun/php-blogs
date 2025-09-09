<?php

// layouts/home.php
?>
<div class="hero" style="background:linear-gradient(90deg,rgba(0,0,0,0.15),rgba(0,0,0,0.05))">
  <div class="hero-text">
    <h1>Cars that move the world</h1>
    <p>Reviews, news, and deep dives on the latest cars — from EVs to supercars.</p>
    <a class="cta" href="index.php?page=blogs">Browse latest</a>
  </div>
  <div style="width:360px">
    <img src="assets/images/hero.svg" alt="Hero" style="width:100%;border-radius:10px">
  </div>
</div>

<div class="main-grid">
  <section>
    <div class="card">
      <h2>Featured</h2>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start">
        <article style="grid-column:1/span1">
          <img src="assets/images/featured.svg" alt="Featured" style="width:100%;border-radius:8px;margin-bottom:8px">
          <div class="tag">Reviews</div>
          <h3 class="post-title">Lamborghini Aventador: The Ultimatum</h3>
          <div class="meta">By Admin • 8 min read</div>
          <p>Experience the roar and design that define hypercars. A deep look at speed, tech and art.</p>
          <p><a href="index.php?page=blogs">Read more →</a></p>
        </article>
        <div style="display:flex;flex-direction:column;gap:12px">
          <article style="padding:10px;border-radius:8px;background:#fff">
            <div class="tag">EV</div>
            <h4 class="post-title">Top Electric Cars 2025</h4>
            <div class="meta">By Aisha</div>
          </article>
          <article style="padding:10px;border-radius:8px;background:#fff">
            <div class="tag">Tips</div>
            <h4 class="post-title">Buying a used sports car</h4>
            <div class="meta">By Muhsin</div>
          </article>
        </div>
      </div>
    </div>

    <section class="card" style="margin-top:18px">
      <h2>Latest posts</h2>
      <div class="grid">
        <?php
        try {
          require __DIR__ . "/../db.php";
          $rows = $pdo->query("SELECT id,title,excerpt,author,created_at,category FROM posts ORDER BY created_at DESC LIMIT 9")->fetchAll();
          if ($rows) {
            foreach ($rows as $r) {
              echo '<article class="card">';
              echo '<div class="tag">' . htmlspecialchars($r["category"] ?? "Post") . '</div>';
              echo '<h3 class="post-title">' . htmlspecialchars($r["title"]) . '</h3>';
              echo '<div class="meta">By ' . htmlspecialchars($r["author"]) . ' • ' . htmlspecialchars(substr($r["created_at"],0,10)) . '</div>';
              echo '<p>' . htmlspecialchars(substr($r["excerpt"],0,120)) . '...</p>';
              echo '<p><a href="index.php?page=blogs">Read more →</a></p>';
              echo '</article>';
            }
          } else {
            echo "<p>No posts yet. Run init_db.php to insert a sample post.</p>";
          }
        } catch (Exception $e) {
          echo "<p>DB not ready — run <code>init_db.php</code> first.</p>";
        }
        ?>
      </div>
    </section>

  </section>

  <aside class="sidebar">
    <div class="card">
      <h3>Categories</h3>
      <div><span class="chip">Reviews</span> <span class="chip">EV</span> <span class="chip">Guides</span></div>
    </div>

    <div class="card" style="margin-top:12px">
      <h3>Subscribe</h3>
      <form method="POST" action="index.php?page=contact">
        <input name="email" type="email" placeholder="Email" style="width:100%;padding:8px;margin:8px 0"><br>
        <button type="submit" style="padding:10px 12px;background:linear-gradient(90deg,#ff4e50,#1fddff);color:#fff;border:0;border-radius:8px">Subscribe</button>
      </form>
    </div>
  </aside>
</div>