<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/FirecrawlClient.php';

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
    
    // In v2, if extract provides an object, parse it. Sometimes it's a string that needs decoding if returned as raw JSON.
    if (is_string($extractedData)) {
        // Remove markdown block if AI returned it despite the prompt
        $extractedData = preg_replace('/```json\n?(.*?)\n?```/s', '$1', $extractedData);
        $extractedData = trim($extractedData);
        $items = json_decode($extractedData, true);
    } else {
        $items = $extractedData;
    }

    if (!is_array($items)) {
        // Try getting it from markdown field if extract format wasn't correctly populated
        throw new Exception("Failed to extract valid JSON array. Raw response: " . json_encode($extractedData));
    }

    // Usually extract response is an array if the schema was provided, or array of items. 
    // If it's an object containing an array, we might need to handle it.
    if (isset($items['products']) && is_array($items['products'])) {
        $items = $items['products'];
    } elseif (isset($items[0]) === false && !empty($items)) {
        // It might be an associative array containing the items array.
        $keys = array_keys($items);
        if (is_array($items[$keys[0]])) {
            $items = $items[$keys[0]];
        } else {
            $items = [$items];
        }
    }

    $saved = 0;
    $errors = [];

    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, url, image, source_url) VALUES (:name, :description, :price, :url, :image, :source_url)");

    foreach ($items as $item) {
        if (isset($item['name']) && isset($item['price'])) {
            try {
                $stmt->execute([
                    ':name' => $item['name'],
                    ':description' => $item['description'] ?? null,
                    ':price' => $item['price'],
                    ':url' => $item['url'] ?? null,
                    ':image' => $item['image'] ?? null,
                    ':source_url' => $url
                ]);
                $saved++;
            } catch (PDOException $e) {
                $errors[] = "Failed to save '{$item['name']}': " . $e->getMessage();
            }
        }
    }

    echo json_encode([
        "success" => true,
        "message" => "Successfully scraped and stored $saved items.",
        "data" => $items,
        "errors" => $errors
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
