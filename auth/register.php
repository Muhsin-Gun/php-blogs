<?php

// auth/register.php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($username === "" || $email === "" || $password === "") {
        $error = "All fields are required.";
    } else {
        require __DIR__ . "/../db.php";
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
        $chk->execute([":e"=>$email]);
        if ($chk->fetch()) {
            $error = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (username,email,password) VALUES (:u,:e,:p)");
            $ins->execute([":u"=>$username,":e"=>$email,":p"=>$hash]);
            $success = "Registration successful. <a href='../index.php?page=login'>Login here</a>.";
        }
    }
}
?>
<div class="card" style="max-width:520px;margin:18px auto">
  <h2>Register</h2>
  <?php if(!empty($error)) echo '<div style="color:#b00020">'.htmlspecialchars($error).'</div>'; ?>
  <?php if(!empty($success)) echo '<div style="color:green">'.$success.'</div>'; ?>
  <form method="POST" action="../index.php?page=register">
    <label>Username</label><br>
    <input name="username" required style="width:100%;padding:8px;margin:8px 0"><br>
    <label>Email</label><br>
    <input name="email" type="email" required style="width:100%;padding:8px;margin:8px 0"><br>
    <label>Password</label><br>
    <input name="password" type="password" required style="width:100%;padding:8px;margin:8px 0"><br>
    <button type="submit" style="padding:10px 16px;background:linear-gradient(90deg,#ff4e50,#1fddff);color:#fff;border:0;border-radius:8px">Register</button>
  </form>
</div>
