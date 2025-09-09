<?php

// layouts/contact.php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $msg = trim($_POST["msg"] ?? "");
    $sent = true;
}
?>
<div class="card">
  <h2>Contact</h2>
  <?php if (!empty($sent)) echo "<p style='color:green'>Thanks — message received.</p>"; ?>
  <form method="POST" action="index.php?page=contact">
    <label>Your name</label><br>
    <input name="name" style="width:100%;padding:8px;margin:6px 0"><br>
    <label>Your message</label><br>
    <textarea name="msg" style="width:100%;padding:8px;margin:6px 0"></textarea><br>
    <button type="submit" style="padding:10px 12px;background:linear-gradient(90deg,#ff4e50,#1fddff);color:#fff;border:0;border-radius:8px">Send</button>
  </form>
</div>