# 03 - API Documentation

## Principles
*   REST API strictly.
*   No GraphQL.
*   JSON responses only.
*   Proper HTTP Status Codes (200 OK, 400 Bad Request, 401 Unauthorized).
*   Never expose internal API keys or secrets in responses.

## Key Endpoints (Planned)

### Products
*   `POST /api/scrape.php` - Triggers Firecrawl, saves to `products` and `price_history`. Requires `user_id` session.
*   `GET /api/products.php` - Returns user's saved products (`SELECT * FROM products WHERE user_id = ?`).

### Tracking
*   `GET /api/tracking.php` - Retrieves price history for a specific `product_id`. Verified against `user_id` session.
*   `POST /api/alerts.php` - Creates a target price alert for a product.

### Auth
*   `POST /api/auth.php` - Handles login/register payloads.
*   `POST /api/subscribe.php` - Manages SaaS tier upgrades.
