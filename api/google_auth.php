<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/GoogleAuthService.php';

try {
    if (!isset($_GET['code'])) {
        header('Location: ../auth/login.php');
        exit;
    }

    $googleService = new GoogleAuthService();
    $userData = $googleService->handleCallback($_GET['code']);

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, name, role, google_id FROM users WHERE email = :email");
    $stmt->execute([':email' => $userData['email']]);
    $user = $stmt->fetch();

    if ($user) {
        // Log in existing user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // If user exists but hasn't linked Google ID yet, link it and send welcome email
        if (empty($user['google_id'])) {
            $stmt = $pdo->prepare("UPDATE users SET google_id = :google_id, is_verified = 1 WHERE id = :id");
            $stmt->execute([':google_id' => $userData['google_id'], ':id' => $user['id']]);

            // Send Welcome Email (Connecting existing account to Google)
            require_once __DIR__ . '/../src/NotificationService.php';
            NotificationService::sendWelcomeEmail($userData['email'], $userData['name']);
        }
    } else {
        // Create new user (automatically verified since they come from Google)
        $stmt = $pdo->prepare("INSERT INTO users (name, email, google_id, is_verified, role) VALUES (:name, :email, :google_id, 1, 'user')");
        $stmt->execute([
            ':name' => $userData['name'],
            ':email' => $userData['email'],
            ':google_id' => $userData['google_id']
        ]);
        
        $newUserId = $pdo->lastInsertId();
        
        $_SESSION['user_id'] = $newUserId;
        $_SESSION['user_name'] = $userData['name'];
        $_SESSION['user_role'] = 'user';

        // Send Welcome Email
        require_once __DIR__ . '/../src/NotificationService.php';
        NotificationService::sendWelcomeEmail($userData['email'], $userData['name']);
    }

    // Track last login method
    setcookie('last_login_method', 'google', time() + (30 * 24 * 60 * 60), '/');

    header('Location: ../index.php');
    exit;

} catch (Exception $e) {
    // Redirect back to login with error
    $_SESSION['auth_error'] = $e->getMessage();
    header('Location: ../auth/login.php');
    exit;
}
