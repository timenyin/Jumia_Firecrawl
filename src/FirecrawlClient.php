<?php
require_once __DIR__ . '/../config/database.php'; // This already loads the .env via its internal loadEnv
class FirecrawlClient {
    private $baseUrl = 'https://api.firecrawl.dev/v2';
    private $apiKey;

    public function __construct($apiKey = null)
    {
        $this->apiKey = $apiKey ?: getenv('FIRECRAWL_API_KEY');
        if (!$this->apiKey) {
            throw new Exception("Firecrawl API key is required");
        }
    }

    private function request($method, $endpoint, $data = null)
    {
        $ch = curl_init($this->baseUrl . $endpoint);

        $headers = [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ];

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            throw new Exception("cURL Error: " . curl_error($ch));
        }
        
        curl_close($ch);

        $decoded = json_decode($response, true);
        if ($httpCode >= 400) {
            $errorMsg = isset($decoded['error']) ? $decoded['error'] : 'Unknown API error';
            throw new Exception("Firecrawl API Error ($httpCode): $errorMsg");
        }

        return $decoded;
    }

    public function scrape($url, $options = [])
    {
        $data = array_merge(['url' => $url], $options);
        return $this->request('POST', '/scrape', $data);
    }
}
