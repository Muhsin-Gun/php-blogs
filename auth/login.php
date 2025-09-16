<?php
require __DIR__ . "/../db.php"; // DB connection

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errors[] = "Email and password required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            // Save user in session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // Redirect to home
            header("Location: ../index.php?page=home");
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>

<div class="card">
  <h2>Login</h2>

  <?php if ($errors): ?>
  <div class="alert error">
    <?php foreach ($errors as $err): ?>
      <p><?= htmlspecialchars($err) ?></p>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($_GET["registered"])): ?>
  <div class="alert success">
    ✅ Registration successful! Please log in.
  </div>
  <?php endif; ?>

  <form method="post" class="form">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn">Login</button>
  </form>
</div>

