<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized. Please log in."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed. Use GET."]);
    exit;
}

$product_id = $_GET['product_id'] ?? null;

if (!$product_id) {
    http_response_code(400);
    echo json_encode(["error" => "Product ID is required."]);
    exit;
}

try {
    // Verify product belongs to user
    $stmtVerify = $pdo->prepare("SELECT id FROM products WHERE id = :id AND user_id = :user_id");
    $stmtVerify->execute([':id' => $product_id, ':user_id' => $_SESSION['user_id']]);
    if (!$stmtVerify->fetch()) {
        http_response_code(403);
        echo json_encode(["error" => "Forbidden. You do not own this product record."]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM price_history WHERE product_id = :product_id ORDER BY recorded_at ASC");
    $stmt->execute([':product_id' => $product_id]);
    $history = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "data" => $history
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
