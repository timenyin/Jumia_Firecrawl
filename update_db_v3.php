<?php
require 'config/database.php';
try {
    $pdo->exec('ALTER TABLE users ADD COLUMN verification_expiry DATETIME;');
    echo "verification_expiry column added successfully";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
