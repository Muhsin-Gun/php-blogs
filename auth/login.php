<?php

// auth/login.php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    require __DIR__ . "/../db.php";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :e LIMIT 1");
    $stmt->execute([":e"=>$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];
        header("Location: ../index.php?page=home");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<div class="card" style="max-width:520px;margin:18px auto">
  <h2>Login</h2>
  <?php if(!empty($error)) echo '<div style="color:#b00020">'.htmlspecialchars($error).'</div>'; ?>
  <form method="POST" action="../index.php?page=login">
    <label>Email</label><br>
    <input name="email" type="email" required style="width:100%;padding:8px;margin:8px 0"><br>
    <label>Password</label><br>
    <input name="password" type="password" required style="width:100%;padding:8px;margin:8px 0"><br>
    <button type="submit" style="padding:10px 16px;background:linear-gradient(90deg,#ff4e50,#1fddff);color:#fff;border:0;border-radius:8px">Login</button>
  </form>
  <p style="margin-top:10px">No account? <a href="../index.php?page=register">Register</a></p>
</div>
</div>
