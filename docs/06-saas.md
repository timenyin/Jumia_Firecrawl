# 06 - SaaS Model

## Monetization Strategy

Fireflowis monetized via recurring subscriptions. Users pay for increased feature limits and automated alerts.

## Subscription Tiers

1.  **Free:** Basic manual scraping, limited saved products, no automated alerts.
2.  **Starter:** Increased product limits, daily automated tracking, basic email alerts.
3.  **Pro:** High product limits, faster tracking frequencies, SMS alerts.
4.  **Business:** Unlimited products, priority support, API access (future).

## Implementation

- Tiers are managed in the `subscriptions` table.
- Features like `jobs/cron_scraper.php` will check a user's tier before processing their tracked products to respect limits.
