<?php
// db.php - include to get $pdo
$config = require __DIR__ . "/config.php";

try {
    $pdo = new PDO($config["dsn"], $config["user"], $config["pass"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    exit("DB connect error: " . htmlspecialchars($e->getMessage()));
}
