<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Add google_id to users if not exists
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS google_id VARCHAR(255) UNIQUE AFTER is_verified");
    
    // Add source and last_price to products if not exists
    $pdo->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS source VARCHAR(50) AFTER source_url");
    $pdo->exec("ALTER TABLE products ADD COLUMN IF NOT EXISTS last_price VARCHAR(50) AFTER category");
    
    echo "Database upgrade successful.\n";
} catch (Exception $e) {
    echo "Database upgrade failed: " . $e->getMessage() . "\n";
}
