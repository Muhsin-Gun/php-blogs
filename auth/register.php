<?php
require __DIR__ . "/../db.php"; // DB connection

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $email === "" || $password === "") {
        $errors[] = "All fields are required.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            // Hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user (default role = user)
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$username, $email, $hash]);

            // Redirect to login
            header("Location: ../index.php?page=login&registered=1");
            exit;
        }
    }
}
?>

<div class="card">
  <h2>Register</h2>

  <?php if ($errors): ?>
  <div class="alert error">
    <?php foreach ($errors as $err): ?>
      <p><?= htmlspecialchars($err) ?></p>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <form method="post" class="form">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn">Register</button>
  </form>
</div>
