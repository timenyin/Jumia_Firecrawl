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

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // List alerts
        $stmt = $pdo->prepare("SELECT a.*, p.name as product_name, p.image as product_image, p.price as current_price 
                               FROM alerts a 
                               JOIN products p ON a.product_id = p.id 
                               WHERE a.user_id = :user_id 
                               ORDER BY a.created_at DESC");
        $stmt->execute([':user_id' => $user_id]);
        $alerts = $stmt->fetchAll();
        
        echo json_encode(["success" => true, "data" => $alerts]);

    } elseif ($method === 'POST') {
        // Create alert
        $input = json_decode(file_get_contents('php://input'), true);
        $product_id = $input['product_id'] ?? null;
        $target_price = $input['target_price'] ?? null;

        if (!$product_id || !$target_price) {
            http_response_code(400);
            echo json_encode(["error" => "Product ID and Target Price are required."]);
            exit;
        }

        // Verify product ownership
        $stmtVerify = $pdo->prepare("SELECT id FROM products WHERE id = :id AND user_id = :user_id");
        $stmtVerify->execute([':id' => $product_id, ':user_id' => $user_id]);
        if (!$stmtVerify->fetch()) {
            http_response_code(403);
            echo json_encode(["error" => "Forbidden. You do not own this product."]);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO alerts (user_id, product_id, target_price) VALUES (:user_id, :product_id, :target_price)");
        $stmt->execute([
            ':user_id' => $user_id,
            ':product_id' => $product_id,
            ':target_price' => $target_price
        ]);

        echo json_encode(["success" => true, "message" => "Alert set successfully."]);

    } elseif ($method === 'DELETE') {
        // Delete alert
        $input = json_decode(file_get_contents('php://input'), true);
        $alert_id = $input['alert_id'] ?? null;

        if (!$alert_id) {
            http_response_code(400);
            echo json_encode(["error" => "Alert ID is required."]);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM alerts WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $alert_id, ':user_id' => $user_id]);

        echo json_encode(["success" => true, "message" => "Alert deleted successfully."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
