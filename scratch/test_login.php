<?php
require_once __DIR__ . '/../config/database.php';

$email = 'timenyindonkunu@gmail.com';
$password = 'wrongpassword';

try {
    $stmt = $pdo->prepare("SELECT id, name, password, role, is_verified FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "User not found.\n";
    } else {
        echo "User found: " . $user['name'] . "\n";
        echo "Is Verified: " . ($user['is_verified'] ? 'Yes' : 'No') . "\n";
        if (password_verify($password, $user['password'])) {
            echo "Password matched.\n";
        } else {
            echo "Password did NOT match.\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
