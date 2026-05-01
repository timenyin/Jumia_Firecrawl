<?php
require_once __DIR__ . '/../config/database.php';

echo "SMTP_USER: " . getenv('SMTP_USER') . "\n";
echo "SMTP_PASS: " . getenv('SMTP_PASS') . "\n";
echo "DB_NAME: " . getenv('DB_NAME') . "\n";
