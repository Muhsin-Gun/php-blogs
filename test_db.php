<?php
require __DIR__ . "/db.php";

// Run a quick test query
$stmt = $pdo->query("SHOW TABLES");
$tables = $stmt->fetchAll();

echo "✅ Connected to database 'mydb'<br>";
echo "Tables:<br>";
foreach ($tables as $table) {
    echo "- " . $table[array_key_first($table)] . "<br>";
}
