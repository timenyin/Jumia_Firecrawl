<?php
require_once __DIR__ . '/../config/database.php';

echo "PHP Time: " . date('Y-m-d H:i:s') . "\n";
$stmt = $pdo->query("SELECT NOW() as mysql_time");
$row = $stmt->fetch();
echo "MySQL Time: " . $row['mysql_time'] . "\n";
