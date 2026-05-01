<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/FirecrawlClient.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized. Please log in."]);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed. Use POST."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$url = $input['url'] ?? null;

if (!$url) {
    http_response_code(400);
    echo json_encode(["error" => "URL parameter is required."]);
    exit;
}

function detectSource($url) {
    $url = strtolower($url);
    if (strpos($url, 'jumia') !== false) return 'Jumia';
    if (strpos($url, 'amazon') !== false) return 'Amazon';
    if (strpos($url, 'jiji') !== false) return 'Jiji';
    if (strpos($url, 'aliexpress') !== false) return 'AliExpress';
    if (strpos($url, 'konga') !== false) return 'Konga';
    return 'Web';
}

try {
    $client = new FirecrawlClient();
    
    $prompt = "Search for the main products displayed on the page. Return ONLY a valid JSON array. Each item must contain: name, description, price, url, image. Rules: For description, extract a short summary of the product features. Extract the ACTUAL full URL for the image (look for data-src or src attributes). Do NOT hallucinate or use example.com URLs. If you cannot find a real image URL, leave it empty. Limit: 5 items";
    
    $options = [
        'formats' => [
            [
                'type' => 'json',
                'prompt' => $prompt,
                'schema' => [
                    'type' => 'object',
                    'properties' => [
                        'products' => [
                            'type' => 'array',
                            'items' => [
                                'type' => 'object',
                                'properties' => [
                                    'name' => ['type' => 'string'],
                                    'description' => ['type' => 'string'],
                                    'price' => ['type' => 'string'],
                                    'url' => ['type' => 'string'],
                                    'image' => ['type' => 'string']
                                ]
                            ]
                        ]
                    ],
                    'required' => ['products']
                ]
            ]
        ],
        'actions' => [
            ['type' => 'scroll', 'direction' => 'down'],
            ['type' => 'wait', 'milliseconds' => 2000],
            ['type' => 'scroll', 'direction' => 'down'],
            ['type' => 'wait', 'milliseconds' => 1000]
        ]
    ];

    $response = $client->scrape($url, $options);
    
    if (!isset($response['success']) || !$response['success']) {
        throw new Exception("Scraping failed: " . json_encode($response));
    }
    
    $extractedData = $response['data']['json'] ?? $response['data']['extract'] ?? null;
    
    if (is_string($extractedData)) {
        $extractedData = preg_replace('/```json\n?(.*?)\n?```/s', '$1', $extractedData);
        $extractedData = trim($extractedData);
        $items = json_decode($extractedData, true);
    } else {
        $items = $extractedData;
    }

    if (!is_array($items)) {
        throw new Exception("Failed to extract valid JSON array. Raw response: " . json_encode($extractedData));
    }

    if (isset($items['products']) && is_array($items['products'])) {
        $items = $items['products'];
    } elseif (isset($items[0]) === false && !empty($items)) {
        $keys = array_keys($items);
        if (is_array($items[$keys[0]])) {
            $items = $items[$keys[0]];
        } else {
            $items = [$items];
        }
    }

    $saved = 0;
    $errors = [];

    $stmt = $pdo->prepare("INSERT INTO products (user_id, name, description, price, url, image, source_url, source, category, last_price) VALUES (:user_id, :name, :description, :price, :url, :image, :source_url, :source, :category, :last_price)");
    $stmtPrice = $pdo->prepare("INSERT INTO price_history (product_id, price) VALUES (:product_id, :price)");

    $category = 'General'; 
    $source = detectSource($url);

    foreach ($items as $item) {
        if (isset($item['name']) && isset($item['price'])) {
            try {
                $stmt->execute([
                    ':user_id' => $user_id,
                    ':name' => $item['name'],
                    ':description' => $item['description'] ?? null,
                    ':price' => $item['price'],
                    ':url' => $item['url'] ?? null,
                    ':image' => $item['image'] ?? null,
                    ':source_url' => $url,
                    ':source' => $source,
                    ':category' => $category,
                    ':last_price' => $item['price']
                ]);
                
                $product_id = $pdo->lastInsertId();
                
                $stmtPrice->execute([
                    ':product_id' => $product_id,
                    ':price' => $item['price']
                ]);
                
                $saved++;
            } catch (PDOException $e) {
                $errors[] = "Failed to save '{$item['name']}': " . $e->getMessage();
            }
        }
    }

    // Log the successful scrape
    $stmtLog = $pdo->prepare("INSERT INTO scrape_logs (user_id, url, status) VALUES (:user_id, :url, :status)");
    $stmtLog->execute([':user_id' => $user_id, ':url' => $url, ':status' => 'success']);

    echo json_encode([
        "success" => true,
        "message" => "Successfully scraped and stored $saved items.",
        "data" => $items,
        "errors" => $errors
    ]);

} catch (Exception $e) {
    // Log the failed scrape
    try {
        if (isset($pdo)) {
            $stmtLog = $pdo->prepare("INSERT INTO scrape_logs (user_id, url, status) VALUES (:user_id, :url, :status)");
            $stmtLog->execute([':user_id' => $user_id ?? 0, ':url' => $url ?? 'unknown', ':status' => 'failed']);
        }
    } catch (Exception $logEx) {}

    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
