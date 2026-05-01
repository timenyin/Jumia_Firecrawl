<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
// We will require NotificationService when sending emails

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed. Use POST."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? null;

if (!$action) {
    http_response_code(400);
    echo json_encode(["error" => "Action is required."]);
    exit;
}

try {
    if ($action === 'register') {
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (!$name || !$email || !$password) {
            throw new Exception("All fields are required.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format.");
        }

        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters long.");
        }

        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            throw new Exception("Email is already registered.");
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Generate verification code
        $verificationCode = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = date('Y-m-d H:i:s', strtotime('+1 minute'));

        // Insert user (unverified)
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, verification_code, verification_expiry, is_verified) VALUES (:name, :email, :password, :code, :expiry, 0)");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':code' => $verificationCode,
            ':expiry' => $expiry
        ]);

        // Send verification email
        require_once __DIR__ . '/../src/NotificationService.php';
        NotificationService::sendVerificationEmail($email, $name, $verificationCode);

        echo json_encode(["success" => true, "message" => "Registration successful. Please check your email for a verification code."]);
        
    } elseif ($action === 'verify_email') {
        $email = trim($input['email'] ?? '');
        $code = trim($input['code'] ?? '');

        if (!$email || !$code) {
            throw new Exception("Email and verification code are required.");
        }

        $phpNow = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE email = :email AND verification_code = :code AND is_verified = 0 AND verification_expiry > :now");
        $stmt->execute([':email' => $email, ':code' => $code, ':now' => $phpNow]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception("Invalid, expired, or incorrect verification code.");
        }

        // Verify user
        $update = $pdo->prepare("UPDATE users SET is_verified = 1, verification_code = NULL, verification_expiry = NULL WHERE id = :id");
        $update->execute([':id' => $user['id']]);

        // Setup session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // Track last login method
        setcookie('last_login_method', 'email', time() + (30 * 24 * 60 * 60), '/');

        echo json_encode(["success" => true, "message" => "Email verified successfully."]);

    } elseif ($action === 'login') {
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (!$email || !$password) {
            throw new Exception("Email and password are required.");
        }

        $stmt = $pdo->prepare("SELECT id, name, password, role, is_verified FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            throw new Exception("Invalid email or password.");
        }

        if (!$user['is_verified']) {
            throw new Exception("Please verify your email before logging in. (Code may have expired)");
        }

        // Setup session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // Track last login method
        setcookie('last_login_method', 'email', time() + (30 * 24 * 60 * 60), '/');

        echo json_encode(["success" => true, "message" => "Login successful."]);

    } elseif ($action === 'forgot_password') {
        $email = trim($input['email'] ?? '');
        if (!$email) throw new Exception("Email is required.");

        $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            $code = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiry = date('Y-m-d H:i:s', strtotime('+1 minute'));

            $update = $pdo->prepare("UPDATE users SET reset_token = :code, token_expiry = :expiry WHERE id = :id");
            $update->execute([
                ':code' => $code,
                ':expiry' => $expiry,
                ':id' => $user['id']
            ]);

            require_once __DIR__ . '/../src/NotificationService.php';
            NotificationService::sendResetEmail($email, $user['name'], $code);
        }

        // Always return success to prevent email enumeration attacks
        echo json_encode(["success" => true, "message" => "If your email exists, a reset code has been sent."]);

    } elseif ($action === 'reset_password') {
        $email = trim($input['email'] ?? '');
        $code = trim($input['code'] ?? '');
        $newPassword = $input['password'] ?? '';

        if (!$email || !$code || !$newPassword) {
            throw new Exception("Email, code, and new password are required.");
        }

        $phpNow = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = :email AND reset_token = :code AND token_expiry > :now");
        $stmt->execute([':email' => $email, ':code' => $code, ':now' => $phpNow]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception("Invalid or expired reset code.");
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $update = $pdo->prepare("UPDATE users SET password = :password, reset_token = NULL, token_expiry = NULL WHERE id = :id");
        $update->execute([':password' => $hashedPassword, ':id' => $user['id']]);

        // Send confirmation email
        require_once __DIR__ . '/../src/NotificationService.php';
        NotificationService::sendResetConfirmationEmail($email, $user['name']);

        echo json_encode(["success" => true, "message" => "Password reset successfully. You can now login."]);

    } elseif ($action === 'resend_code') {
        $email = trim($input['email'] ?? '');
        if (!$email) throw new Exception("Email is required.");

        $stmt = $pdo->prepare("SELECT name, is_verified FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception("Account not found.");
        }

        if ($user['is_verified']) {
            throw new Exception("Account is already verified.");
        }

        // Generate new code
        $verificationCode = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = date('Y-m-d H:i:s', strtotime('+1 minute'));

        $update = $pdo->prepare("UPDATE users SET verification_code = :code, verification_expiry = :expiry WHERE email = :email");
        $update->execute([
            ':code' => $verificationCode,
            ':expiry' => $expiry,
            ':email' => $email
        ]);

        require_once __DIR__ . '/../src/NotificationService.php';
        NotificationService::sendVerificationEmail($email, $user['name'], $verificationCode);

        echo json_encode(["success" => true, "message" => "New verification code sent to your email."]);

    } else {
        throw new Exception("Invalid action.");
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(["error" => $e->getMessage()]);
}
