<?php
// init_db.php - run once in browser to create DB and tables
error_reporting(E_ALL);
ini_set("display_errors",1);

$host = "127.0.0.1";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS cars_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE cars_blog");

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      username VARCHAR(100) NOT NULL,
      email VARCHAR(150) NOT NULL UNIQUE,
      password VARCHAR(255) NOT NULL,
      role ENUM('admin','blogger','user') NOT NULL DEFAULT 'user',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS posts (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      title VARCHAR(255) NOT NULL,
      slug VARCHAR(255) NOT NULL UNIQUE,
      excerpt TEXT,
      body TEXT,
      featured TINYINT(1) DEFAULT 0,
      category VARCHAR(100),
      author VARCHAR(100),
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // insert sample post if none exists
    $count = $pdo->query(\"SELECT COUNT(*) FROM posts\")->fetchColumn();
    if ($count == 0) {
        $ins = $pdo->prepare(\"INSERT INTO posts (title,slug,excerpt,body,featured,category,author) VALUES (:t,:s,:x,:b,:f,:c,:a)\");
        $ins->execute([
            ':t' => 'Top 10 Cars to Watch in 2025',
            ':s' => 'top-10-cars-2025',
            ':x' => 'From EVs to hypercars — the cars that will define the year.',
            ':b' => 'Full article body placeholder — replace with real content in the posts table.',
            ':f' => 1,
            ':c' => 'Reviews',
            ':a' => 'Admin'
        ]);
    }

    echo \"✅ Database & tables created. Sample post added if empty.<br>\";
    echo \"Now open <a href='index.php?page=home'>index.php?page=home</a> to view the site.<br>\";
    echo \"If DB connection fails, edit config.php and re-run this script.\";
} catch (PDOException $e) {
    echo \"❌ Error: \" . htmlspecialchars($e->getMessage());
}
