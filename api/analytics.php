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

try {
    // Total Products
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM products WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $totalProducts = $stmt->fetch()['total'];

    // Active Alerts
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM alerts WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $totalAlerts = $stmt->fetch()['total'];

    // Scrapes Today
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM scrape_logs WHERE user_id = :user_id AND DATE(created_at) = CURDATE()");
    $stmt->execute([':user_id' => $user_id]);
    $scrapesToday = $stmt->fetch()['total'];

    // Top Source
    $stmt = $pdo->prepare("SELECT source, COUNT(*) as count FROM products WHERE user_id = :user_id GROUP BY source ORDER BY count DESC LIMIT 1");
    $stmt->execute([':user_id' => $user_id]);
    $topSourceData = $stmt->fetch();
    $topSource = $topSourceData['source'] ?? 'None';

    echo json_encode([
        "success" => true,
        "data" => [
            "total_products" => (int)$totalProducts,
            "active_alerts" => (int)$totalAlerts,
            "scrapes_today" => (int)$scrapesToday,
            "top_source" => $topSource
        ]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
